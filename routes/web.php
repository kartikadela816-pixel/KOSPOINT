<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Models\Kos;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\FavoriteController;

// QUERY BERANDA DAN PENCARIAN
$buatQueryKos = function (Request $request) {
    return Kos::query()
        ->where('status_kos', 'aktif')
        ->with('pemilik:id,name')
        ->withCount([
            'kamar',
            'kamar as kamar_tersedia_count' => fn ($q) =>
                $q->where('status_kamar', 'tersedia'),
        ])
        ->withMin('kamar as harga_mulai', 'harga_per_bulan')
        ->when($request->filled('q'), function ($query) use ($request) {
            $kata = $request->query('q');

            $query->where(function ($w) use ($kata) {
                $w->where('nama_kos', 'like', "%{$kata}%")
                    ->orWhere('alamat', 'like', "%{$kata}%");
            });
        })
        ->when(
            $request->filled('min_price'),
            fn ($query) => $query->whereHas('kamar', function ($kamar) use ($request) {
                $kamar->where('status_kamar', 'tersedia')
                    ->where('harga_per_bulan', '>=', (int) $request->min_price);
            })
        )
        ->when(
            $request->filled('max_price'),
            fn ($query) => $query->whereHas('kamar', function ($kamar) use ($request) {
                $kamar->where('status_kamar', 'tersedia')
                    ->where('harga_per_bulan', '<=', (int) $request->max_price);
            })
        );
};

// BERANDA
Route::get('/', function (Request $request) use ($buatQueryKos) {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pemilik' => redirect()->route('pemilik.dashboard'),
            'super_admin' => redirect()->route('super_admin.dashboard'),
            'pencari' => view('beranda', [
                'kos' => $buatQueryKos($request)->latest()->take(6)->get(),
                'halamanCari' => false,
            ]),
            default => abort(403),
        };
    }

    $kos = $buatQueryKos($request)->latest()->take(6)->get();

    return view('beranda', [
        'kos' => $kos,
        'halamanCari' => false,
    ]);
})->name('beranda');

// PENCARIAN KOS
Route::get('/cari-kos', function (Request $request) use ($buatQueryKos) {
    $kos = $buatQueryKos($request)
        ->latest()
        ->paginate(12)
        ->withQueryString();

    return view('cari-kos', compact('kos'));
})->name('cari-kos');

// Halaman Peta Kos
Route::get('/peta-kos', function () {
    $kos = Kos::query()
        ->where('status_kos', 'aktif')
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->select([
            'id',
            'nama_kos',
            'jenis_kos',
            'alamat',
            'latitude',
            'longitude',
        ])
        ->withMin('kamar as harga_mulai', 'harga_per_bulan')
        ->get();

    return view('peta-kos', compact('kos'));
})->name('peta-kos');

// Detail kos untuk pencari
Route::get('/detail-kos/{kos}', [KosController::class, 'detail'])
    ->name('detail-kos');

// Tentang
Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

// AUTENTIKASI
Route::get('/akun-nonaktif', function () {
    return view('auth.akun-nonaktif');
})->name('akun.nonaktif');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// AREA PENGGUNA LOGIN
Route::middleware('auth')->group(function () {
    
    // Fitur Favorit - Pencari
    Route::middleware('role:pencari')->group(function () {
        Route::get('/favorit', [FavoriteController::class, 'index'])
            ->name('favorit.index');

        Route::post('/favorit/{kos}', [FavoriteController::class, 'store'])
            ->name('favorit.store');

        Route::delete('/favorit/{favorite}', [FavoriteController::class, 'destroy'])
            ->name('favorit.destroy');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // PROFIL SEMUA ROLE
    Route::middleware('role:pencari,pemilik,admin,super_admin')->group(function () {
        Route::get('/profil', [ProfilController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfilController::class, 'password'])
            ->name('profil.password');
    });

    // DASHBOARD PENCARI
    Route::get('/pencari/dashboard', function () {
        return redirect()->route('beranda');
    })->middleware('role:pencari')
        ->name('pencari.dashboard');

    // DASHBOARD PEMILIK
    Route::get('/pemilik/dashboard', [DashboardController::class, 'pemilik'])
        ->middleware('role:pemilik')
        ->name('pemilik.dashboard');

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    // DASHBOARD SUPER ADMIN
    Route::get('/super-admin/dashboard', [DashboardController::class, 'superAdmin'])
        ->middleware('role:super_admin')
        ->name('super_admin.dashboard');

    // KELOLA PENGGUNA: ADMIN DAN SUPER ADMIN
    Route::middleware('role:admin,super_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('pengguna', PenggunaController::class)
                ->except(['show']);
        });

    // KELOLA KOS DAN KAMAR: ADMIN DAN SUPER ADMIN
    Route::middleware('role:admin,super_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('kamar', [KamarController::class, 'index'])
                ->name('kamar.index');

            Route::resource('kos', KosController::class);

            Route::get('kos/{kos}/kamar/create', [KamarController::class, 'create'])
                ->name('kos.kamar.create');

            Route::post('kos/{kos}/kamar', [KamarController::class, 'store'])
                ->name('kos.kamar.store');

            Route::get('kamar/{kamar}/edit', [KamarController::class, 'edit'])
                ->name('kamar.edit');

            Route::put('kamar/{kamar}', [KamarController::class, 'update'])
                ->name('kamar.update');

            Route::delete('kamar/{kamar}', [KamarController::class, 'destroy'])
                ->name('kamar.destroy');
        });

    // KELOLA KOS DAN KAMAR: PEMILIK
    Route::middleware('role:pemilik')
        ->prefix('pemilik')
        ->name('pemilik.')
        ->group(function () {
            Route::get('kamar', [KamarController::class, 'index'])
                ->name('kamar.index');

            Route::resource('kos', KosController::class);

            Route::get('kos/{kos}/kamar/create', [KamarController::class, 'create'])
                ->name('kos.kamar.create');

            Route::post('kos/{kos}/kamar', [KamarController::class, 'store'])
                ->name('kos.kamar.store');

            Route::get('kamar/{kamar}/edit', [KamarController::class, 'edit'])
                ->name('kamar.edit');

            Route::put('kamar/{kamar}', [KamarController::class, 'update'])
                ->name('kamar.update');

            Route::delete('kamar/{kamar}', [KamarController::class, 'destroy'])
                ->name('kamar.destroy');
        });

    // BOOKING - PENCARI
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    Route::post('/kamar/{kamar}/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::patch('/booking/{booking}/batal', [BookingController::class, 'batal'])
        ->name('booking.batal');

    // BOOKING MASUK - PEMILIK
    Route::get('/pemilik/booking', [BookingController::class, 'masuk'])
        ->name('pemilik.booking.index');

    Route::patch('/pemilik/booking/{booking}/terima', [BookingController::class, 'terima'])
        ->name('pemilik.booking.terima');

    Route::patch('/pemilik/booking/{booking}/tolak', [BookingController::class, 'tolak'])
        ->name('pemilik.booking.tolak');

    // SEWA
    Route::get('/sewa', [RentalController::class, 'index'])
        ->name('rental.index');

    Route::get('/sewa/{rental}', [RentalController::class, 'show'])
        ->name('rental.show');

    // PERPANJANGAN SEWA
    Route::post('/sewa/{rental}/perpanjangan', [
        RentalController::class,
        'ajukanPerpanjangan',
    ])->name('rental.perpanjangan.ajukan');

    Route::patch('/sewa/{rental}/perpanjangan/terima', [
        RentalController::class,
        'terimaPerpanjangan',
    ])->name('rental.perpanjangan.terima');

    Route::patch('/sewa/{rental}/perpanjangan/tolak', [
        RentalController::class,
        'tolakPerpanjangan',
    ])->name('rental.perpanjangan.tolak');
});
