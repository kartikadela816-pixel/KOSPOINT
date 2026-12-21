<?php

namespace App\Http\Controllers;

use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Rental::with(['kamar', 'pencari'])->latest('tanggal_mulai');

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

        $rental->load(['kamar', 'pencari', 'booking']);

        return view('rental.show', compact('rental'));
    }

    public function ajukanPerpanjangan(Request $request, Rental $rental)
    {
        abort_unless(Auth::user()->isPencari(), 403);
        abort_unless((int) $rental->id_pencari === (int) Auth::id(), 403);

        if ($rental->status_sewa !== 'aktif') {
            return back()->withErrors([
                'tanggal_selesai_diminta' => 'Sewa tidak aktif sehingga tidak dapat diperpanjang.',
            ]);
        }

        if ($rental->status_perpanjangan === 'diajukan') {
            return back()->withErrors([
                'tanggal_selesai_diminta' => 'Pengajuan perpanjangan sedang menunggu persetujuan pemilik.',
            ]);
        }

        $validated = $request->validate([
            'tanggal_selesai_diminta' => [
                'required',
                'date',
                'after:' . $rental->tanggal_selesai->toDateString(),
            ],
        ]);

        $rental->update([
            'status_perpanjangan' => 'diajukan',
            'tanggal_selesai_diminta' => $validated['tanggal_selesai_diminta'],
        ]);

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

            abort_unless(
                $data->status_sewa === 'aktif'
                && $data->status_perpanjangan === 'diajukan'
                && $data->tanggal_selesai_diminta !== null
                && $data->tanggal_selesai_diminta->gt($data->tanggal_selesai),
                422,
                'Pengajuan perpanjangan tidak valid.'
            );

            $data->update([
                'tanggal_selesai' => $data->tanggal_selesai_diminta,
                'status_perpanjangan' => 'disetujui',
            ]);
        });

        return redirect()->route('rental.show', $rental->id)
            ->with('success', 'Perpanjangan masa sewa berhasil disetujui.');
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

            abort_unless(
                $data->status_sewa === 'aktif'
                && $data->status_perpanjangan === 'diajukan',
                422,
                'Tidak ada pengajuan perpanjangan yang menunggu persetujuan.'
            );

            $data->update([
                'status_perpanjangan' => 'ditolak',
            ]);
        });

        return redirect()->route('rental.show', $rental->id)
            ->with('success', 'Pengajuan perpanjangan telah ditolak.');
    }

    private function kamarMilikPemilik()
    {
        $idKos = Kos::where('id_pemilik', Auth::id())->pluck('id');

        return KamarKos::whereIn('id_kos', $idKos)->pluck('id');
    }
}
