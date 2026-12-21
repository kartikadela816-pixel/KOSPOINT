
@php
$pengguna = auth()->user();

if (!$pengguna) {
    abort(403, 'Pengguna belum terautentikasi.');
}

$adalahSuperAdmin = $pengguna->role === 'super_admin';
    $adalahAdmin1 = $pengguna->role === 'admin'
        && $pengguna->admin_type === 'admin1';
    $adalahAdmin2 = $pengguna->role === 'admin'
        && $pengguna->admin_type === 'admin2';

    $namaPeran = match ($pengguna->role) {
        'super_admin' => 'Super Admin',
        'admin' => match ($pengguna->admin_type) {
            'admin1' => 'Admin 1',
            'admin2' => 'Admin 2',
            default => 'Admin',
        },
        'pemilik' => 'Pemilik Kos',
        default => 'Pencari Kos',
    };

$lencana = match ($pengguna->role) {
    'super_admin' => 'Super Admin',
    'admin' => match ($pengguna->admin_type) {
        'admin1' => 'Admin 1',
        'admin2' => 'Admin 2',
        default => 'Admin',
    },
    default => 'Mitra',
};

    $huruf = mb_strtoupper(mb_substr($pengguna->name, 0, 1));

    $ikonRingkasan = 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z';
    $ikonPengguna = 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 19a6 6 0 0 1 12 0M16 11a3 3 0 1 0 0-6M17 14a5 5 0 0 1 4 5';
    $ikonKos = 'M3 21h18M6 21V10l6-5 6 5v11M10 21v-5h4v5';
    $ikonKamar = 'M3 21V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v16M3 14h18M7 10h3M14 10h3';
    $ikonProfil = 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0';

    // SUPER ADMIN
    if ($adalahSuperAdmin) {
        $menu = [
            [
                'label' => 'Ringkasan',
                'route' => 'super_admin.dashboard',
                'patterns' => ['super_admin.dashboard'],
                'icon' => $ikonRingkasan,
            ],
            [
                'label' => 'Semua Pengguna',
                'route' => 'admin.pengguna.index',
                'patterns' => ['admin.pengguna.*'],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Kelola Admin',
                'route' => 'admin.pengguna.index',
                'url' => route('admin.pengguna.index', ['role' => 'admin']),
                'patterns' => [],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Manajemen Kos',
                'route' => 'admin.kos.index',
                'patterns' => ['admin.kos.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Manajemen Kamar',
                'route' => 'admin.kamar.index',
                'patterns' => ['admin.kamar.*'],
                'icon' => $ikonKamar,
            ],
            [
                'label' => 'Booking',
                'route' => 'super_admin.booking.index',
                'patterns' => ['super_admin.booking.*'],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Penyewaan',
                'route' => 'super_admin.rental.index',
                'patterns' => ['super_admin.rental.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Pembayaran',
                'route' => 'super_admin.payments.index',
                'patterns' => ['super_admin.payments.*'],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Laporan',
                'route' => 'super_admin.reports.index',
                'patterns' => ['super_admin.reports.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Ulasan',
                'route' => 'super_admin.reviews.index',
                'patterns' => ['super_admin.reviews.*'],
                'icon' => $ikonKamar,
            ],
            [
                'label' => 'Profil',
                'route' => 'profil.edit',
                'patterns' => ['profil.*'],
                'icon' => $ikonProfil,
            ],
        ];

    // ADMIN 1
    } elseif ($adalahAdmin1) {
        $menu = [
            [
                'label' => 'Ringkasan',
                'route' => 'admin.dashboard',
                'patterns' => ['admin.dashboard'],
                'icon' => $ikonRingkasan,
            ],
            [
                'label' => 'Manajemen Pengguna',
                'route' => 'admin.pengguna.index',
                'patterns' => ['admin.pengguna.*'],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Manajemen Kos',
                'route' => 'admin.kos.index',
                'patterns' => ['admin.kos.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Manajemen Kamar',
                'route' => 'admin.kamar.index',
                'patterns' => ['admin.kamar.*'],
                'icon' => $ikonKamar,
            ],
            [
                'label' => 'Profil',
                'route' => 'profil.edit',
                'patterns' => ['profil.*'],
                'icon' => $ikonProfil,
            ],
        ];

    // ADMIN 2
    } elseif ($adalahAdmin2) {
        $menu = [
            [
                'label' => 'Ringkasan',
                'route' => 'admin.dashboard',
                'patterns' => ['admin.dashboard'],
                'icon' => $ikonRingkasan,
            ],
            [
                'label' => 'Pembayaran',
                'route' => 'admin.payments.index',
                'patterns' => ['admin.payments.*'],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Laporan',
                'route' => 'admin.reports.index',
                'patterns' => ['admin.reports.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Ulasan',
                'route' => 'admin.reviews.index',
                'patterns' => ['admin.reviews.*'],
                'icon' => $ikonKamar,
            ],
            [
                'label' => 'Notifikasi',
                'route' => 'notifications.index',
                'patterns' => ['notifications.*'],
                'icon' => $ikonPengguna,
            ],
            [
                'label' => 'Profil',
                'route' => 'profil.edit',
                'patterns' => ['profil.*'],
                'icon' => $ikonProfil,
            ],
        ];

    // PEMILIK KOS
    } else {
        $menu = [
            [
                'label' => 'Ringkasan',
                'route' => 'pemilik.dashboard',
                'patterns' => ['pemilik.dashboard'],
                'icon' => $ikonRingkasan,
            ],
            [
                'label' => 'Kos Saya',
                'route' => 'pemilik.kos.index',
                'patterns' => ['pemilik.kos.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Kamar Saya',
                'route' => 'pemilik.kamar.index',
                'patterns' => ['pemilik.kamar.*'],
                'icon' => $ikonKamar,
            ],
            [
                'label' => 'Profil',
                'route' => 'profil.edit',
                'patterns' => ['profil.*'],
                'icon' => $ikonProfil,
            ],
        ];
    }
@endphp

<div class="flex h-full flex-col justify-between gap-6">
    <div>
        <div class="hidden lg:block">
            @include('partials.logo', ['lencana' => $lencana])
        </div>

        <div class="mt-4 flex flex-col gap-1 text-sm font-semibold lg:mt-8">

            {{-- DASHBOARD --}}
            <a href="{{ route($menu[0]['route']) }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs(...$menu[0]['patterns']) ? 'bg-brand-200 text-brand-900' : 'text-slate-600 hover:bg-brand-50' }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     class="h-5 w-5 shrink-0">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="{{ $menu[0]['icon'] }}" />
                </svg>
                Dashboard
            </a>

            {{-- PENGELOLAAN DATA --}}
            <p class="px-3 pb-1 pt-5 text-[10px] font-bold tracking-widest text-slate-400">
                PENGELOLAAN DATA
            </p>

            @foreach (array_slice($menu, 1, count($menu) - 2) as $item)
                @php
                    $aktif = request()->routeIs(...$item['patterns']);

                    if ($item['label'] === 'Kelola Admin') {
                        $aktif = request()->routeIs('admin.pengguna.index')
                            && request()->query('role') === 'admin';
                    }

                    if ($item['label'] === 'Semua Pengguna') {
                        $aktif = request()->routeIs('admin.pengguna.*')
                            && request()->query('role') !== 'admin';
                    }
                @endphp

                <a href="{{ $item['url'] ?? route($item['route']) }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ $aktif ? 'bg-brand-200 text-brand-900' : 'text-slate-600 hover:bg-brand-50' }}"
                   @if ($aktif) aria-current="page" @endif>

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         class="h-5 w-5 shrink-0">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="{{ $item['icon'] }}" />
                    </svg>

                    {{ $item['label'] === 'Manajemen Pengguna' ? 'Pengguna' : ($item['label'] === 'Manajemen Kos' ? 'Data Kos' : ($item['label'] === 'Manajemen Kamar' ? 'Data Kamar' : $item['label'])) }}
                </a>
            @endforeach

            {{-- AKUN --}}
            <p class="px-3 pb-1 pt-5 text-[10px] font-bold tracking-widest text-slate-400">
                AKUN
            </p>

            @php
                $profilAktif = request()->routeIs('profil.*');
            @endphp

            <a href="{{ route('profil.edit') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ $profilAktif ? 'bg-brand-200 text-brand-900' : 'text-slate-600 hover:bg-brand-50' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     class="h-5 w-5 shrink-0">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="{{ $ikonProfil }}" />
                </svg>

                Profil Saya
            </a>

        </div>
    </div>

    {{-- INFORMASI PENGGUNA DAN LOGOUT --}}
    <div class="flex items-center gap-2 rounded-2xl bg-surface p-3">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-700 text-sm font-bold text-white"
              aria-hidden="true">
            {{ $huruf }}
        </span>

        <div class="min-w-0 flex-1 leading-tight">
            <p class="truncate text-sm font-bold text-slate-900">
                {{ $pengguna->name }}
            </p>

            <p class="truncate text-xs text-slate-500">
                {{ $namaPeran }}
            </p>
        </div>

        <form action="{{ route('logout') }}"
              method="POST"
              data-konfirmasi-logout>
            @csrf

            <button type="submit"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-500 hover:bg-red-50 hover:text-red-600"
                    aria-label="Keluar"
                    title="Keluar">

                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     class="h-5 w-5"
                     aria-hidden="true">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9" />
                </svg>
            </button>
        </form>
    </div>
</div>

