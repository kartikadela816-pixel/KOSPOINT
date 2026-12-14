
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Models\Kos;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\KamarController;

// BERANDA DAN PENCARIAN

$buatQueryKos = function (Request $request) {
    return Kos::query()
        ->where('status_kos', 'aktif')
        ->with('pemilik:id,name')
        ->withCount([
            'kamar',
            'kamar as kamar_tersedia_count' => fn ($q) =>
                $q->where('status_kamar', 'tersedia')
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
            $request->filled('min_price') || $request->filled('max_price'),
            function ($query) use ($request) {
                $query->whereHas('kamar', function ($kamar) use ($request) {
                    if ($request->filled('min_price')) {
                        $kamar->where(
                            'harga_per_bulan',
                            '>=',
                            (int) $request->min_price
                        );
                    }

                    if ($request->filled('max_price')) {
                        $kamar->where(
                            'harga_per_bulan',
                            '<=',
                            (int) $request->max_price
                        );
                    }
                });
            }
        );
};

// Beranda
Route::get('/', function (Request $request) use ($buatQueryKos) {
    $kos = $buatQueryKos($request)
        ->latest()
        ->take(6)
        ->get();

    return view('beranda', [
        'kos' => $kos,
        'halamanCari' => false,
    ]);
})->name('beranda');

// Halaman pencarian
Route::get('/cari-kos', function (Request $request) use ($buatQueryKos) {
    $kos = $buatQueryKos($request)
        ->latest()
        ->take(30)
        ->get();

    return view('cari-kos', compact('kos'));
})->name('cari-kos');

// Tentang
Route::get('/tentang', function () {
    return redirect('/#tentang');
})->name('tentang');


// AUTENTIKASI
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

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Profil - semua role, selama akunnya masih aktif
    Route::middleware('role:pencari,pemilik,admin,super_admin')->group(function () {
        Route::get('/profil', [ProfilController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfilController::class, 'password'])
            ->name('profil.password');
    });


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


    // KELOLA PENGGUNA - ADMIN DAN SUPER ADMIN
    Route::middleware('role:admin,super_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('pengguna', PenggunaController::class)
                ->except(['show']);
        });


    // KELOLA KOS DAN KAMAR - ADMIN DAN SUPER ADMIN
    Route::middleware('role:admin,super_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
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


    // KELOLA KOS DAN KAMAR - PEMILIK
    Route::middleware('role:pemilik')
        ->prefix('pemilik')
        ->name('pemilik.')
        ->group(function () {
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
});
