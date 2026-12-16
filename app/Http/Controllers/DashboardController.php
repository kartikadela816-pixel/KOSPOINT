<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\Notification;
use App\Models\Payment;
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

        $rekomendasiKos = Kos::where('status_kos', 'aktif')
            ->with([
                'fotoKos' => function ($query) {
                    $query->orderBy('urutan')->limit(1);
                },
            ])
            ->withCount([
                'kamar as kamar_tersedia_count' => function ($query) {
                    $query->where('status_kamar', 'tersedia');
                },
            ])
            ->withMin('kamar as harga_mulai', 'harga_per_bulan')
            ->latest()
            ->take(4)
            ->get();

        return view('pencari.dashboard', [
            'totalFavorit' => Favorite::where('user_id', $idPengguna)->count(),

            'totalBooking' => Booking::where('id_pencari', $idPengguna)->count(),

            'bookingMenunggu' => Booking::where('id_pencari', $idPengguna)
                ->where('status_booking', 'menunggu')
                ->count(),

            'totalSewa' => Rental::where('id_pencari', $idPengguna)->count(),

            'sewaAktif' => Rental::where('id_pencari', $idPengguna)
                ->where('status_sewa', 'aktif')
                ->count(),

            'totalPembayaran' => Payment::where('id_pencari', $idPengguna)->count(),

            'notifikasiTerbaru' => Notification::where('id_user', $idPengguna)
                ->latest()
                ->take(5)
                ->get(),

            'bookingTerbaru' => Booking::where('id_pencari', $idPengguna)
                ->with(['kos', 'kamar'])
                ->latest()
                ->take(5)
                ->get(),

            'favoritTerbaru' => Favorite::where('user_id', $idPengguna)
                ->with('kos')
                ->latest()
                ->take(4)
                ->get(),

            'rekomendasiKos' => $rekomendasiKos,
        ]);
    }


    // DASHBOARD ADMIN
    public function admin()
    {
        $data = $this->dataDashboard();

        $bookingPerStatus = Booking::selectRaw('status_booking, count(*) as total')
            ->groupBy('status_booking')
            ->pluck('total', 'status_booking');

        $rentalPerStatus = Rental::selectRaw('status_sewa, count(*) as total')
            ->groupBy('status_sewa')
            ->pluck('total', 'status_sewa');

        return view('admin.dashboard', array_merge($data, [
            'totalBooking' => Booking::count(),
            'bookingPerStatus' => $bookingPerStatus,
            'bookingTerbaru' => Booking::with(['pencari:id,name', 'kamar.kos:id,nama_kos'])
                ->latest()->take(5)->get(),

            'totalRental' => Rental::count(),
            'rentalPerStatus' => $rentalPerStatus,
            'rentalTerbaru' => Rental::with(['pencari:id,name', 'kamar.kos:id,nama_kos'])
                ->latest()->take(5)->get(),
        ]));
    }

    // DASHBOARD SUPER ADMIN
    public function superAdmin()
    {
        return view('super_admin.dashboard', $this->dataDashboard());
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
