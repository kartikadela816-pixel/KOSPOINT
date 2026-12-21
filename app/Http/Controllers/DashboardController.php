<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Review;
use App\Models\Rental;
use App\Models\User;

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
// DASHBOARD ADMIN
public function admin()
{
    if (auth()->user()->admin_type === 'admin2') {
        return view(
            'admin.dashboard-admin2',
            $this->dataDashboardAdmin2()
        );
    }

    return view(
        'admin.dashboard',
        $this->dataDashboard()
    );
}

    // DATA DASHBOARD ADMIN 2
    private function dataDashboardAdmin2(): array
    {
        return [
            'totalBooking' => Booking::count(),
            'bookingMenunggu' => Booking::where('status_booking', 'menunggu')->count(),
            'totalRental' => Rental::count(),
            'sewaAktif' => Rental::where('status_sewa', 'aktif')->count(),
            'totalPembayaran' => Payment::count(),
            'pembayaranMenunggu' => Payment::where('status_pembayaran', 'menunggu')->count(),
            'totalLaporan' => Report::count(),
            'laporanMenunggu' => Report::where('status_laporan', 'menunggu')->count(),

            'bookingTerbaru' => Booking::with(['pencari:id,name', 'kamar.kos:id,nama_kos'])
                ->latest()->take(5)->get(),

            'rentalTerbaru' => Rental::with(['pencari:id,name', 'kamar.kos:id,nama_kos'])
                ->latest()->take(5)->get(),

            'pembayaranTerbaru' => Payment::with('pencari:id,name')
                ->latest()->take(5)->get(),

            'laporanTerbaru' => Report::with(['pelapor:id,name', 'kos:id,nama_kos'])
                ->latest()->take(5)->get(),

            'ulasanTerbaru' => Review::with('rental')
                ->latest()->take(5)->get(),
        ];
    }

    // DASHBOARD SUPER ADMIN
public function superAdmin()
{
    return view(
        'super_admin.dashboard',
        $this->dataDashboardSuperAdmin()
    );
}


private function dataDashboardSuperAdmin(): array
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
        'totalAdmin1' => User::where('role', 'admin')
            ->where('admin_type', 'admin1')->count(),
        'totalAdmin2' => User::where('role', 'admin')
            ->where('admin_type', 'admin2')->count(),
        'totalPemilik' => User::where('role', 'pemilik')->count(),
        'totalPencari' => User::where('role', 'pencari')->count(),
        'akunAktif' => User::where('status_akun', 'aktif')->count(),
        'akunNonaktif' => User::where('status_akun', 'nonaktif')->count(),

        // Statistik kos dan kamar
        'totalKos' => Kos::count(),
        'kosPerStatus' => $kosPerStatus,
        'totalKamar' => $kamarPerStatus->sum(),
        'kamarPerStatus' => $kamarPerStatus,

        // Statistik booking
        'totalBooking' => Booking::count(),
        'bookingMenunggu' => Booking::where('status_booking', 'menunggu')->count(),

        // Statistik penyewaan
        'totalRental' => Rental::count(),
        'sewaAktif' => Rental::where('status_sewa', 'aktif')->count(),

        // Statistik pembayaran
        'totalPembayaran' => Payment::count(),
        'pembayaranMenunggu' => Payment::where(
            'status_pembayaran', 'menunggu'
        )->count(),

        // Statistik laporan dan ulasan
        'totalLaporan' => Report::count(),
        'laporanMenunggu' => Report::where(
            'status_laporan', 'menunggu'
        )->count(),
        'totalUlasan' => Review::count(),
        'totalFavorit' => Favorite::count(),

        // Data terbaru
        'penggunaTerbaru' => User::whereIn(
            'role', ['pemilik', 'pencari']
        )->latest()->take(5)->get(),

        'adminTerbaru' => User::where('role', 'admin')
            ->latest()->take(5)->get(),

        'kosTerbaru' => Kos::with('pemilik:id,name')
            ->withCount('kamar')
            ->latest()->take(5)->get(),

        'bookingTerbaru' => Booking::with([
            'pencari:id,name',
            'kamar.kos:id,nama_kos',
        ])->latest()->take(5)->get(),

        'rentalTerbaru' => Rental::with([
            'pencari:id,name',
            'kamar.kos:id,nama_kos',
        ])->latest()->take(5)->get(),

        'pembayaranTerbaru' => Payment::with('pencari:id,name')
            ->latest()->take(5)->get(),

        'laporanTerbaru' => Report::with([
            'pelapor:id,name',
            'kos:id,nama_kos',
        ])->latest()->take(5)->get(),

        'ulasanTerbaru' => Review::with('rental')
            ->latest()->take(5)->get(),
    ];
}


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
            'penggunaPerRole' => $penggunaPerRole,
            'totalPengguna' => User::count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'totalSuperAdmin' => User::where('role', 'super_admin')->count(),
            'totalPemilik' => User::where('role', 'pemilik')->count(),
            'totalPencari' => User::where('role', 'pencari')->count(),

            'akunAktif' => User::where('status_akun', 'aktif')->count(),
            'akunNonaktif' => User::where('status_akun', 'nonaktif')->count(),

            'totalKos' => Kos::count(),
            'kosPerStatus' => $kosPerStatus,

            'totalKamar' => $kamarPerStatus->sum(),
            'kamarPerStatus' => $kamarPerStatus,

            'penggunaTerbaru' => User::whereIn('role', ['pemilik', 'pencari'])
                ->latest()->take(5)->get(),

            'adminTerbaru' => User::where('role', 'admin')
                ->latest()->take(5)->get(),

            'kosTerbaru' => Kos::with('pemilik:id,name')
                ->withCount('kamar')
                ->latest()->take(5)->get(),
        ];
    }
}
