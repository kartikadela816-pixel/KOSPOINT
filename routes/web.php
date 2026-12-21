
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
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;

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

    return view('beranda', [
        'kos' => $buatQueryKos($request)->latest()->take(6)->get(),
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

// PETA KOS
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

// DETAIL KOS
Route::get('/detail-kos/{kos}', [KosController::class, 'detail'])
    ->name('detail-kos');

// TENTANG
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

    // LUPA PASSWORD
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    // RESET PASSWORD
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// AREA PENGGUNA LOGIN
Route::middleware('auth')->group(function () {

    // NOTIFIKASI
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

    Route::patch('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // FAVORIT PENCARI
    Route::middleware('role:pencari')->group(function () {
        Route::get('/favorit', [FavoriteController::class, 'index'])
            ->name('favorit.index');

        Route::post('/favorit/{kos}', [FavoriteController::class, 'store'])
            ->name('favorit.store');

        Route::delete('/favorit/{favorite}', [FavoriteController::class, 'destroy'])
            ->name('favorit.destroy');
    });

    // PROFIL SEMUA ROLE
    Route::middleware('role:pencari,pemilik,admin,super_admin')->group(function () {
        Route::get('/profil', [ProfilController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfilController::class, 'password'])
            ->name('profil.password');
    });

    // DASHBOARD
    Route::get('/pencari/dashboard', function () {
        return redirect()->route('beranda');
    })->middleware('role:pencari')->name('pencari.dashboard');

    Route::get('/pemilik/dashboard', [DashboardController::class, 'pemilik'])
        ->middleware('role:pemilik')->name('pemilik.dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('admin.dashboard');

    Route::get('/super-admin/dashboard', [DashboardController::class, 'superAdmin'])
        ->middleware('role:super_admin')->name('super_admin.dashboard');

    // SUPER ADMIN: MONITORING DATA
    Route::middleware('role:super_admin')
        ->prefix('super-admin')->name('super_admin.')
        ->group(function () {
            Route::get('/booking', [BookingController::class, 'superAdminIndex'])
                ->name('booking.index');

            Route::get('/sewa', [RentalController::class, 'superAdminIndex'])
                ->name('rental.index');

            Route::get('/pembayaran', [PaymentController::class, 'adminIndex'])
                ->name('payments.index');

            Route::get('/laporan', [ReportController::class, 'adminIndex'])
                ->name('reports.index');

            Route::get('/ulasan', [ReviewController::class, 'adminIndex'])
                ->name('reviews.index');
        });

    // ADMIN 1 DAN SUPER ADMIN: PENGELOLAAN PENGGUNA
    Route::middleware('role:admin,super_admin')
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::resource('pengguna', PenggunaController::class)
                ->except(['show']);
        });


    // ADMIN 1: MENGELOLA KOS DAN KAMAR
    Route::middleware(['role:admin', 'admin.type:admin1'])
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::resource('kos', KosController::class)
                ->except(['index', 'show']);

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

        // ADMIN 1 DAN SUPER ADMIN: HANYA MELIHAT KOS DAN KAMAR
    Route::middleware('role:admin,super_admin')
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::get('kamar', [KamarController::class, 'index'])
                ->name('kamar.index');

            Route::resource('kos', KosController::class)
                ->only(['index', 'show']);
        });

    // PEMILIK: PENGELOLAAN KOS, KAMAR, DAN ULASAN
    Route::middleware('role:pemilik')
        ->prefix('pemilik')->name('pemilik.')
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

            Route::get('ulasan', [ReviewController::class, 'pemilikIndex'])
                ->name('reviews.index');
        });

    // BOOKING PENCARI
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    Route::post('/kamar/{kamar}/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::patch('/booking/{booking}/batal', [BookingController::class, 'batal'])
        ->name('booking.batal');

    // BOOKING MASUK PEMILIK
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
        RentalController::class, 'ajukanPerpanjangan',
    ])->name('rental.perpanjangan.ajukan');

    Route::patch('/sewa/{rental}/perpanjangan/terima', [
        RentalController::class, 'terimaPerpanjangan',
    ])->name('rental.perpanjangan.terima');

    Route::patch('/sewa/{rental}/perpanjangan/tolak', [
        RentalController::class, 'tolakPerpanjangan',
    ])->name('rental.perpanjangan.tolak');

    // FITUR PENCARI
    Route::middleware('role:pencari')->group(function () {

        // LAPORAN
        Route::get('/laporan', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::post('/laporan', [ReportController::class, 'store'])
            ->name('reports.store');

        // ULASAN
        Route::get('/ulasan', [ReviewController::class, 'index'])
            ->name('reviews.index');

        Route::post('/ulasan', [ReviewController::class, 'store'])
            ->name('reviews.store');

        // PEMBAYARAN
        Route::get('/pembayaran', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/pembayaran/tambah', [PaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/pembayaran', [PaymentController::class, 'store'])
            ->name('payments.store');
    });

    // ADMIN 2: PEMBAYARAN, LAPORAN, DAN ULASAN
    Route::middleware(['role:admin', 'admin.type:admin2'])
        ->prefix('admin')->name('admin.')
        ->group(function () {

            // PEMBAYARAN
            Route::get('/pembayaran', [PaymentController::class, 'adminIndex'])
                ->name('payments.index');

            Route::patch('/pembayaran/{id}/setujui', [PaymentController::class, 'approve'])
                ->name('payments.approve');

            Route::patch('/pembayaran/{id}/tolak', [PaymentController::class, 'reject'])
                ->name('payments.reject');

            // LAPORAN
            Route::get('/laporan', [ReportController::class, 'adminIndex'])
                ->name('reports.index');

            Route::patch('/laporan/{report}', [ReportController::class, 'update'])
                ->name('reports.update');

            // ULASAN
            Route::get('/ulasan', [ReviewController::class, 'adminIndex'])
                ->name('reviews.index');

            Route::patch('/ulasan/{review}', [ReviewController::class, 'update'])
                ->name('reviews.update');
        });
});

// TES EXPRESS
Route::get('/_tes-express', function () {
    abort_unless(
        in_array(request()->ip(), ['127.0.0.1', '::1']),
        404
    );

    try {
        $response = \Illuminate\Support\Facades\Http::baseUrl(
            rtrim(config('services.express_api.base_url'), '/')
        )
            ->timeout(15)
            ->acceptJson()
            ->asJson()
            ->post('/api/auth/login', [
                'email' => 'tes@example.com',
                'password' => 'password-salah',
            ]);

        return response()->json([
            'status' => $response->status(),
            'response' => $response->json(),
        ]);
    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        return response()->json([
            'error' => $e->getMessage(),
        ], 500);
    }
});

// TES PHP
Route::get('/_tes-php', function () {
    abort_unless(
        in_array(request()->ip(), ['127.0.0.1', '::1']),
        404
    );

    return response()->json([
        'php_version' => PHP_VERSION,
        'php_sapi' => PHP_SAPI,
        'php_binary' => PHP_BINARY,
        'php_ini' => php_ini_loaded_file(),
        'openssl_version' => defined('OPENSSL_VERSION_TEXT')
            ? OPENSSL_VERSION_TEXT
            : null,
        'openssl_cafile' => ini_get('openssl.cafile'),
        'curl_cainfo' => ini_get('curl.cainfo'),
        'curl_version' => curl_version()['version'] ?? null,
        'curl_ssl_version' => curl_version()['ssl_version'] ?? null,
    ]);
});

// TES CURL BROWSER
Route::get('/_tes-curl-browser', function () {
    abort_unless(
        in_array(request()->ip(), ['127.0.0.1', '::1']),
        404
    );

    $ch = curl_init(
        rtrim(config('services.express_api.base_url'), '/') .
        '/api/auth/login'
    );

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'email' => 'tes@example.com',
            'password' => 'password-salah',
        ]),
        CURLOPT_TIMEOUT => 15,
    ]);

    $response = curl_exec($ch);

    $result = [
        'curl_errno' => curl_errno($ch),
        'curl_error' => curl_error($ch),
        'http_status' => curl_getinfo($ch, CURLINFO_HTTP_CODE),
        'response' => $response,
    ];

    curl_close($ch);

    return response()->json($result);
});
