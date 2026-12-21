<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // ===== Pencari =====

    public function index()
    {
        $bookings = Booking::with(['kamar', 'rental'])
            ->where('id_pencari', Auth::id())
            ->latest('tanggal_booking')
            ->get();

        return view('booking.index', compact('bookings'));
    }

    public function store(Request $request, $kamar)
    {
        abort_unless(Auth::user()->isPencari(), 403);

        $data = $request->validate([
            'tanggal_masuk_rencana' => 'required|date|after_or_equal:today',
            'lama_sewa_bulan' => 'required|integer|min:1|max:36',
            'catatan_pencari' => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($data, $kamar) {
            $kamarKos = KamarKos::lockForUpdate()->findOrFail($kamar);

            if ($kamarKos->status_kamar !== 'tersedia') {
                return back()->with('error', 'Kamar ini sedang tidak tersedia.');
            }

            Booking::create($data + [
                'id_pencari' => Auth::id(),
                'id_kamar' => $kamarKos->id,
                'status_booking' => 'menunggu',
            ]);

            $kamarKos->forceFill(['status_kamar' => 'dipesan'])->save();

            return redirect()->route('booking.index')
                ->with('success', 'Booking berhasil diajukan. Tunggu konfirmasi pemilik.');
        });
    }

    public function batal(Booking $booking)
    {
        abort_unless($booking->id_pencari === Auth::id(), 403);

        if ($booking->status_booking !== 'menunggu') {
            return back()->with('error', 'Hanya booking berstatus menunggu yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status_booking' => 'dibatalkan']);

            KamarKos::whereKey($booking->id_kamar)->first()
                ?->forceFill(['status_kamar' => 'tersedia'])->save();
        });

        return back()->with('success', 'Booking dibatalkan.');
    }

// ===== Monitoring Super Admin =====

public function superAdminIndex()
{
    abort_unless(Auth::user()->role === 'super_admin', 403);

    $bookings = Booking::with(['pencari', 'kamar.kos', 'rental'])
        ->latest('tanggal_booking')
        ->get();

    return view('super-admin.booking.index', compact('bookings'));
}

    // ===== Pemilik =====

    public function masuk()
    {
        abort_unless(Auth::user()->isPemilik(), 403);

        $bookings = Booking::with(['pencari', 'kamar'])
            ->whereIn('id_kamar', $this->kamarMilikPemilik())
            ->latest('tanggal_booking')
            ->get();

        return view('booking.masuk', compact('bookings'));
    }


public function terima(Request $request, Booking $booking)
{
    $this->pastikanMilikPemilik($booking);

    $validated = $request->validate([
        'catatan_pemilik' => 'nullable|string|max:1000',
    ]);

    DB::transaction(function () use ($validated, $booking) {
        $booking = Booking::whereKey($booking->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($booking->status_booking !== 'menunggu') {
            abort(422, 'Booking ini sudah diproses.');
        }

        $booking->update([
            'status_booking' => 'diterima',
            'catatan_pemilik' => $validated['catatan_pemilik'] ?? null,
            'tanggal_ditanggapi' => now(),
        ]);

        // Rental belum dibuat.
        // Rental dibuat setelah pembayaran booking berhasil.
        // Kamar tetap berstatus dipesan.
    });

    return back()->with(
        'success',
        'Booking diterima. Pencari dapat melanjutkan pembayaran booking.'
    );
}

    public function tolak(Request $request, Booking $booking)
    {
        $this->pastikanMilikPemilik($booking);

        if ($booking->status_booking !== 'menunggu') {
            return back()->with('error', 'Booking ini sudah diproses.');
        }

        DB::transaction(function () use ($request, $booking) {
            $booking->update([
                'status_booking' => 'ditolak',
                'catatan_pemilik' => $request->input('catatan_pemilik'),
                'tanggal_ditanggapi' => now(),
            ]);

            KamarKos::whereKey($booking->id_kamar)->first()
                ?->forceFill(['status_kamar' => 'tersedia'])->save();
        });

        return back()->with('success', 'Booking ditolak.');
    }

    // ===== Helper =====

    private function kamarMilikPemilik()
    {
        $idKos = Kos::where('id_pemilik', Auth::id())->pluck('id');

        return KamarKos::whereIn('id_kos', $idKos)->pluck('id');
    }

    private function pastikanMilikPemilik(Booking $booking): void
    {
        abort_unless(Auth::user()->isPemilik(), 403);
        abort_unless($this->kamarMilikPemilik()->contains($booking->id_kamar), 403);
    }
}