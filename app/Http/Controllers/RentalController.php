<?php

namespace App\Http\Controllers;

use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\Rental;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Rental::with(['kamar', 'pencari'])
            ->latest('tanggal_mulai');

        if ($user->isPemilik()) {
            $query->whereIn('id_kamar', $this->kamarMilikPemilik());
        } elseif ($user->isPencari()) {
            $query->where('id_pencari', $user->id);
        } else {
            abort(403);
        }

        $rentals = $query->get();

        return view('rental.index', compact('rentals'));
    }

// ===== Monitoring Super Admin =====

public function superAdminIndex()
{
    abort_unless(Auth::user()->role === 'super_admin', 403);

    $rentals = Rental::with([
        'pencari',
        'kamar.kos',
        'booking',
    ])
        ->latest('tanggal_mulai')
        ->get();

    return view('super-admin.rental.index', compact('rentals'));
}

    public function show(Rental $rental)
    {
        $user = Auth::user();

        $boleh = $user->isPemilik()
            ? $this->kamarMilikPemilik()->contains((int) $rental->id_kamar)
            : ($user->isPencari()
                && (int) $rental->id_pencari === (int) $user->id);

        abort_unless($boleh, 403);

        $rental->load([
            'kamar',
            'pencari',
            'booking',
            'extensions',
        ]);

        return view('rental.show', compact('rental'));
    }

    public function ajukanPerpanjangan(Request $request, Rental $rental)
    {
        abort_unless(Auth::user()->isPencari(), 403);
        abort_unless(
            (int) $rental->id_pencari === (int) Auth::id(),
            403
        );

        if ($rental->status_sewa !== 'aktif') {
            return back()->withErrors([
                'tanggal_selesai_diminta' =>
                    'Sewa tidak aktif sehingga tidak dapat diperpanjang.',
            ]);
        }

        $sudahAda = $rental->extensions()
            ->whereIn('status_perpanjangan', [
                'diajukan',
                'disetujui',
            ])
            ->exists();

        if ($sudahAda) {
            return back()->withErrors([
                'tanggal_selesai_diminta' =>
                    'Masih ada pengajuan perpanjangan yang belum selesai.',
            ]);
        }

        $validated = $request->validate([
            'tanggal_selesai_diminta' => [
                'required',
                'date',
                'after:' . $rental->tanggal_selesai->toDateString(),
            ],
        ]);

        DB::transaction(function () use ($rental, $validated) {
            $data = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            $tanggalSebelumnya = $data->tanggal_selesai->copy();
            $tanggalDiminta = \Carbon\Carbon::parse(
                $validated['tanggal_selesai_diminta']
            );

            $jumlahBulan = $tanggalSebelumnya->diffInMonths(
                $tanggalDiminta
            );

            if (
                $jumlahBulan < 1
                || $tanggalSebelumnya->copy()
                    ->addMonthsNoOverflow($jumlahBulan)
                    ->toDateString() !== $tanggalDiminta->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'tanggal_selesai_diminta' =>
                        'Perpanjangan harus menggunakan kelipatan satu bulan penuh.',
                ]);
            }

            $data->extensions()->create([
                'tanggal_selesai_sebelumnya' =>
                    $tanggalSebelumnya->toDateString(),
                'tanggal_selesai_diminta' =>
                    $tanggalDiminta->toDateString(),
                'status_perpanjangan' => 'diajukan',
            ]);

            // Sinkronisasi sementara dengan kolom lama untuk tampilan.
            $data->update([
                'status_perpanjangan' => 'diajukan',
                'tanggal_selesai_diminta' => $tanggalDiminta,
            ]);
        });

        $pemilik = Kos::whereIn(
            'id',
            KamarKos::whereKey($rental->id_kamar)->pluck('id_kos')
        )->value('id_pemilik');

        if ($pemilik) {
            Notification::create([
                'id_user' => $pemilik,
                'judul' => 'Pengajuan Perpanjangan Sewa',
                'pesan' => 'Penyewa mengajukan perpanjangan masa sewa.',
                'tipe' => 'sewa',
                'dibaca' => false,
            ]);
        }

        return redirect()->route('rental.show', $rental->id)
            ->with('success', 'Pengajuan perpanjangan berhasil dikirim.');
    }

    public function terimaPerpanjangan(Rental $rental)
    {
        abort_unless(Auth::user()->isPemilik(), 403);
        abort_unless(
            $this->kamarMilikPemilik()->contains((int) $rental->id_kamar),
            403
        );

        DB::transaction(function () use ($rental) {
            $data = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            $extension = $data->extensions()
                ->where('status_perpanjangan', 'diajukan')
                ->lockForUpdate()
                ->latest()
                ->first();

            abort_unless(
                $data->status_sewa === 'aktif' && $extension,
                422,
                'Tidak ada pengajuan perpanjangan yang menunggu persetujuan.'
            );

            $extension->update([
                'status_perpanjangan' => 'disetujui',
                'tanggal_ditanggapi' => now(),
            ]);

            // Tanggal selesai sewa TIDAK diubah di sini.
            // Tanggal baru diperbarui setelah pembayaran berhasil.

            $data->update([
                'status_perpanjangan' => 'disetujui',
            ]);

            Notification::create([
                'id_user' => $data->id_pencari,
                'judul' => 'Perpanjangan Sewa Disetujui',
                'pesan' => 'Pengajuan perpanjangan disetujui. Silakan lanjutkan pembayaran.',
                'tipe' => 'sewa',
                'dibaca' => false,
            ]);
        });

        return redirect()->route('rental.show', $rental->id)
            ->with('success', 'Pengajuan disetujui. Penyewa dapat melanjutkan pembayaran.');
    }

    public function tolakPerpanjangan(Rental $rental)
    {
        abort_unless(Auth::user()->isPemilik(), 403);
        abort_unless(
            $this->kamarMilikPemilik()->contains((int) $rental->id_kamar),
            403
        );

        DB::transaction(function () use ($rental) {
            $data = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            $extension = $data->extensions()
                ->where('status_perpanjangan', 'diajukan')
                ->lockForUpdate()
                ->latest()
                ->first();

            abort_unless(
                $extension,
                422,
                'Tidak ada pengajuan perpanjangan yang menunggu persetujuan.'
            );

            $extension->update([
                'status_perpanjangan' => 'ditolak',
                'tanggal_ditanggapi' => now(),
            ]);

            $data->update([
                'status_perpanjangan' => 'ditolak',
            ]);

            Notification::create([
                'id_user' => $data->id_pencari,
                'judul' => 'Perpanjangan Sewa Ditolak',
                'pesan' => 'Pengajuan perpanjangan masa sewa Anda ditolak oleh pemilik kos.',
                'tipe' => 'sewa',
                'dibaca' => false,
            ]);
        });

        return redirect()->route('rental.show', $rental->id)
            ->with('success', 'Pengajuan perpanjangan telah ditolak.');
    }

    private function kamarMilikPemilik()
    {
        $idKos = Kos::where('id_pemilik', Auth::id())
            ->pluck('id');

        return KamarKos::whereIn('id_kos', $idKos)
            ->pluck('id');
    }
}
