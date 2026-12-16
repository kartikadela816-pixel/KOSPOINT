
@php
    $pengguna = auth()->user();

    $adalahSuperAdmin = $pengguna->role === 'super_admin';
    $adalahAdmin = $pengguna->role === 'admin';
    $adalahPencari = $pengguna->role === 'pencari';

    $namaPeran = match ($pengguna->role) {
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
        'pemilik' => 'Pemilik Kos',
        default => 'Pencari Kos',
    };

    $lencana = match ($pengguna->role) {
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
        'pencari' => 'Pencari',
        default => 'Mitra',
    };

    $huruf = mb_strtoupper(mb_substr($pengguna->name, 0, 1));

    // Ikon menu
    $ikonRingkasan = 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z';
    $ikonPengguna = 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 19a6 6 0 0 1 12 0M16 11a3 3 0 1 0 0-6M17 14a5 5 0 0 1 4 5';
    $ikonKos = 'M3 21h18M6 21V10l6-5 6 5v11M10 21v-5h4v5';
    $ikonKamar = 'M3 21V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v16M3 14h18M7 10h3M14 10h3';
    $ikonProfil = 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0';

    $ikonCari = 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM21 21l-4.35-4.35';
    $ikonFavorit = 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z';
    $ikonBooking = 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z';
    $ikonAktivitas = 'M3 12a9 9 0 1 0 3-6.7M3 4v5h5M12 7v5l3 2';
    $ikonNotifikasi = 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4';

    // MENU SUPER ADMIN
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
                'label' => 'Profil',
                'route' => 'profil.edit',
                'patterns' => ['profil.*'],
                'icon' => $ikonProfil,
            ],
        ];

    // MENU ADMIN
    } elseif ($adalahAdmin) {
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

    
    // MENU PENCARI KOS
    } elseif ($adalahPencari) {
        $menu = [
            [
                'label' => 'Dashboard',
                'route' => 'pencari.dashboard',
                'patterns' => ['pencari.dashboard'],
                'icon' => $ikonRingkasan,
            ],
            [
                'label' => 'Booking Saya',
                'route' => 'booking.index',
                'patterns' => ['booking.*'],
                'icon' => $ikonBooking,
            ],
            [
                'label' => 'Aktivitas Sewa',
                'route' => 'rental.index',
                'patterns' => ['rental.*'],
                'icon' => $ikonAktivitas,
            ],
            [
                'label' => 'Pembayaran',
                'route' => 'payments.index',
                'patterns' => ['payments.*'],
                'icon' => $ikonKos,
            ],
            [
                'label' => 'Notifikasi',
                'route' => 'notifications.index',
                'patterns' => ['notifications.*'],
                'icon' => $ikonNotifikasi,
            ],
            [
                'label' => 'Ulasan dan Laporan',
                'route' => 'pencari.ulasan-laporan',
                'patterns' => ['pencari.ulasan-laporan'],
                'icon' => $ikonAktivitas,
            ],
            [
                'label' => 'Profil',
                'route' => 'profil.edit',
                'patterns' => ['profil.*'],
                'icon' => $ikonProfil,
            ],
        ];


    // MENU PEMILIK KOS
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

            {{-- MENU UTAMA --}}
            <p class="px-3 pb-1 pt-5 text-[10px] font-bold tracking-widest text-slate-400">
                {{ $adalahPencari ? 'JELAJAHI KOS' : 'PENGELOLAAN DATA' }}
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
