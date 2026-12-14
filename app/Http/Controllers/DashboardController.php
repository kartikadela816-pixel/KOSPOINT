<?php

namespace App\Http\Controllers;

use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\User;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Favorite;
use App\Models\Notification;

class DashboardController extends Controller
{
    // DASHBOARD PEMILIK
    public function pemilik()
    {
        $idPemilik = auth()->id();

        $kamarQuery = fn () => KamarKos::whereHas(
            'kos',
            fn ($q) => $q->where('id_pemilik', $idPemilik)
        );

        $perStatus = $kamarQuery()
            ->selectRaw('status_kamar, count(*) as total')
            ->groupBy('status_kamar')
            ->pluck('total', 'status_kamar');

        $totalKamar = $perStatus->sum();
        $terisi = (int) ($perStatus['terisi'] ?? 0);

        $omzet = (float) $kamarQuery()
            ->where('status_kamar', 'terisi')
            ->sum('harga_per_bulan');

        $potensi = (float) $kamarQuery()
            ->where('status_kamar', 'tersedia')
            ->sum('harga_per_bulan');

        return view('pemilik.dashboard', [
            'omzet' => $omzet,
            'potensi' => $potensi,
            'totalKos' => Kos::where('id_pemilik', $idPemilik)->count(),
            'kosAktif' => Kos::where('id_pemilik', $idPemilik)
                ->where('status_kos', 'aktif')->count(),
            'totalKamar' => $totalKamar,
            'perStatus' => $perStatus,
            'okupansi' => $totalKamar > 0
                ? round($terisi / $totalKamar * 100) : 0,
            'kosTerbaru' => Kos::where('id_pemilik', $idPemilik)
                ->withCount('kamar')->latest()->take(5)->get(),
            'denah' => $kamarQuery()
                ->with('kos:id,nama_kos')
                ->orderBy('id_kos')
                ->orderBy('nomor_kamar')
                ->take(24)
                ->get(),
        ]);
    }

    // DASHBOARD PENCARI
    public function pencari()
    {
        $idPengguna = auth()->id();

        return view('pencari.dashboard', [
            'totalFavorit' => Favorite::where('id_user', $idPengguna)->count(),

            'totalBooking' => Booking::where('id_pencari', $idPengguna)->count(),

            'bookingMenunggu' => Booking::where('id_pencari', $idPengguna)
                ->where('status_booking', 'menunggu')
                ->count(),

            'totalSewa' => Rental::where('id_penyewa', $idPengguna)->count(),

            'sewaAktif' => Rental::where('id_penyewa', $idPengguna)
                ->where('status_sewa', 'aktif')
                ->count(),

            'totalPembayaran' => Payment::whereHas('rental', function ($query) use ($idPengguna) {
                $query->where('id_penyewa', $idPengguna);
            })->count(),

            'notifikasiTerbaru' => Notification::where('id_user', $idPengguna)
                ->latest()
                ->take(5)
                ->get(),

            'bookingTerbaru' => Booking::where('id_pencari', $idPengguna)
                ->with(['kos', 'kamar'])
                ->latest()
                ->take(5)
                ->get(),

            'favoritTerbaru' => Favorite::where('id_user', $idPengguna)
                ->with('kos')
                ->latest()
                ->take(4)
                ->get(),

            'rekomendasiKos' => Kos::where('status_kos', 'aktif')
                ->with('pemilik:id,name')
                ->withCount([
                    'kamar as kamar_tersedia_count' => fn ($query) =>
                        $query->where('status_kamar', 'tersedia')
                ])
                ->withMin('kamar as harga_mulai', 'harga_per_bulan')
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }

    // DASHBOARD ADMIN
    public function admin()
    {
        return view('admin.dashboard', $this->dataDashboard());
    }

    // DASHBOARD SUPER ADMIN
    public function superAdmin()
    {
        return view('super_admin.dashboard', $this->dataDashboard());
    }

    // DATA DASHBOARD ADMIN DAN SUPER ADMIN

// DATA DASHBOARD ADMIN DAN SUPER ADMIN
private function dataDashboard(): array
{
    $penggunaPerRole = User::query()
        ->selectRaw('role, COUNT(*) as total')
        ->groupBy('role')
        ->pluck('total', 'role');

    $kosPerStatus = Kos::query()
        ->selectRaw('status_kos, COUNT(*) as total')
        ->groupBy('status_kos')
        ->pluck('total', 'status_kos');

    $kamarPerStatus = KamarKos::query()
        ->whereHas('kos')
        ->selectRaw('status_kamar, COUNT(*) as total')
        ->groupBy('status_kamar')
        ->pluck('total', 'status_kamar');

    return [
        // Statistik pengguna
        'penggunaPerRole' => $penggunaPerRole,
        'totalPengguna' => User::count(),
        'totalAdmin' => User::where('role', 'admin')->count(),
        'totalSuperAdmin' => User::where('role', 'super_admin')->count(),
        'totalPemilik' => User::where('role', 'pemilik')->count(),
        'totalPencari' => User::where('role', 'pencari')->count(),

        // Status akun
        'akunAktif' => User::where('status_akun', 'aktif')->count(),
        'akunNonaktif' => User::where('status_akun', 'nonaktif')->count(),

        // Statistik kos
        'totalKos' => Kos::count(),
        'kosPerStatus' => $kosPerStatus,

        // Statistik kamar
        'totalKamar' => $kamarPerStatus->sum(),
        'kamarPerStatus' => $kamarPerStatus,

        // Data terbaru
'penggunaTerbaru' => User::whereIn('role', ['pemilik', 'pencari'])
    ->latest()
    ->take(5)
    ->get(),

        'adminTerbaru' => User::where('role', 'admin')
            ->latest()
            ->take(5)
            ->get(),

        'kosTerbaru' => Kos::with('pemilik:id,name')
            ->withCount('kamar')
            ->latest()
            ->take(5)
            ->get(),
    ];
}

}
