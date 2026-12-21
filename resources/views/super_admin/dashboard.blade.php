
@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin — KOSPOINT')

@section('content')

{{-- Header --}}
<div class="mb-7">
    <p class="text-sm font-medium text-brand-700">Dashboard Super Admin</p>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">
        Selamat datang, {{ auth()->user()->name }}
    </h1>
    <p class="mt-1 text-sm text-slate-500">
        Pantau pengguna, operasional, dan aktivitas sistem KOSPOINT.
    </p>
</div>

{{-- Statistik utama --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Total Pengguna', $totalPengguna, 'Seluruh akun terdaftar'],
        ['Total Admin', $totalAdmin, 'Admin 1 dan Admin 2'],
        ['Total Kos', $totalKos, ($kosPerStatus['aktif'] ?? 0).' kos aktif'],
        ['Total Kamar', $totalKamar, 'Seluruh kamar terdaftar'],
    ] as [$judul, $jumlah, $keterangan])
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">{{ $judul }}</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $jumlah }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $keterangan }}</p>
        </div>
    @endforeach
</div>

<section class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
    <h2 class="font-bold text-slate-900">Statistik Pengguna</h2>
    <p class="mt-1 text-sm text-slate-500">
        Distribusi akun berdasarkan peran dan status.
    </p>

    <div class="mt-5 grid grid-cols-2 gap-y-5 sm:grid-cols-4">
        @foreach ([
            ['Super Admin', $totalSuperAdmin],
            ['Admin 1', $totalAdmin1],
            ['Admin 2', $totalAdmin2],
            ['Pemilik Kos', $totalPemilik],
            ['Pencari Kos', $totalPencari],
            ['Akun Aktif', $akunAktif],
            ['Akun Nonaktif', $akunNonaktif],
        ] as [$judul, $jumlah])
            <div>
                <p class="text-sm text-slate-500">{{ $judul }}</p>
                <p class="mt-1 text-2xl font-bold text-slate-800">{{ $jumlah }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
    <h2 class="font-bold text-slate-900">Statistik Operasional</h2>
    <p class="mt-1 text-sm text-slate-500">
        Ringkasan transaksi dan aktivitas pengguna.
    </p>

    <div class="mt-5 grid grid-cols-1 gap-x-12 sm:grid-cols-2">
        @foreach ([
            ['Booking', $totalBooking],
            ['Booking Menunggu', $bookingMenunggu],
            ['Penyewaan', $totalRental],
            ['Sewa Aktif', $sewaAktif],
            ['Pembayaran', $totalPembayaran],
            ['Pembayaran Menunggu', $pembayaranMenunggu],
            ['Laporan', $totalLaporan],
            ['Laporan Menunggu', $laporanMenunggu],
            ['Ulasan', $totalUlasan],
            ['Favorit', $totalFavorit],
        ] as [$judul, $jumlah])
            <div class="flex items-center justify-between border-b border-slate-100 py-3">
                <span class="text-sm text-slate-600">{{ $judul }}</span>
                <span class="font-semibold text-slate-900">{{ $jumlah }}</span>
            </div>
        @endforeach
    </div>
</section>

{{-- Status kos dan kamar --}}
<div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-900">Status Kos</h2>
        <p class="mt-1 text-sm text-slate-500">Jumlah kos berdasarkan status.</p>

        <div class="mt-5 space-y-4">
            @foreach ([
                ['Aktif', 'aktif'],
                ['Draft', 'draft'],
                ['Nonaktif', 'nonaktif'],
            ] as [$judul, $key])
                @php
                    $jumlah = $kosPerStatus[$key] ?? 0;
                    $persentase = $totalKos > 0 ? ($jumlah / $totalKos * 100) : 0;
                @endphp

                <div>
                    <div class="mb-2 flex justify-between text-sm">
                        <span class="text-slate-600">{{ $judul }}</span>
                        <span class="font-semibold text-slate-800">{{ $jumlah }}</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-brand-600"
                             style="width: {{ $persentase }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-900">Status Kamar</h2>
        <p class="mt-1 text-sm text-slate-500">Jumlah kamar berdasarkan status.</p>

        <div class="mt-5 space-y-4">
            @foreach ([
                ['Tersedia', 'tersedia'],
                ['Dipesan', 'dipesan'],
                ['Terisi', 'terisi'],
                ['Nonaktif', 'nonaktif'],
            ] as [$judul, $key])
                @php
                    $jumlah = $kamarPerStatus[$key] ?? 0;
                    $persentase = $totalKamar > 0 ? ($jumlah / $totalKamar * 100) : 0;
                @endphp

                <div>
                    <div class="mb-2 flex justify-between text-sm">
                        <span class="text-slate-600">{{ $judul }}</span>
                        <span class="font-semibold text-slate-800">{{ $jumlah }}</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-brand-600"
                             style="width: {{ $persentase }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>

{{-- Aktivitas terbaru --}}
<section>
    <div class="mb-5">
        <h2 class="text-lg font-bold text-slate-900">Aktivitas Terbaru</h2>
        <p class="mt-1 text-sm text-slate-500">
            Informasi terbaru yang tercatat dalam sistem.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- Pengguna terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Pengguna Terbaru</h3>
                <p class="mt-1 text-xs text-slate-500">Akun pemilik dan pencari.</p>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($penggunaTerbaru as $u)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $u->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $u->email }}</p>
                        </div>
                        @include('partials.status', ['nilai' => $u->role])
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada pengguna.</p>
                @endforelse
            </div>
        </div>

        {{-- Admin terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Admin Terbaru</h3>
                <p class="mt-1 text-xs text-slate-500">Administrator yang terdaftar.</p>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($adminTerbaru as $u)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $u->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $u->email }}</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-500">
                            {{ $u->admin_type === 'admin1' ? 'Admin 1' : 'Admin 2' }}
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada admin.</p>
                @endforelse
            </div>
        </div>

        {{-- Kos terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Kos Terbaru</h3>
                <p class="mt-1 text-xs text-slate-500">Kos yang terakhir ditambahkan.</p>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($kosTerbaru as $kos)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $kos->nama_kos }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                {{ $kos->pemilik?->name ?? '-' }} · {{ $kos->kamar_count }} kamar
                            </p>
                        </div>
                        @include('partials.status', ['nilai' => $kos->status_kos])
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada kos.</p>
                @endforelse
            </div>
        </div>

        {{-- Booking terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Booking Terbaru</h3>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($bookingTerbaru as $item)
                    <div class="py-3">
                        <p class="text-sm font-semibold text-slate-800">{{ $item->pencari?->name ?? '-' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $item->kamar?->kos?->nama_kos ?? '-' }}</p>
                        <div class="mt-2">
                            @include('partials.status', ['nilai' => $item->status_booking])
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada booking.</p>
                @endforelse
            </div>
        </div>

        {{-- Penyewaan terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Penyewaan Terbaru</h3>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($rentalTerbaru as $item)
                    <div class="py-3">
                        <p class="text-sm font-semibold text-slate-800">{{ $item->pencari?->name ?? '-' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $item->kamar?->kos?->nama_kos ?? '-' }}</p>
                        <div class="mt-2">
                            @include('partials.status', ['nilai' => $item->status_sewa])
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada penyewaan.</p>
                @endforelse
            </div>
        </div>

        {{-- Pembayaran terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Pembayaran Terbaru</h3>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($pembayaranTerbaru as $item)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <p class="text-sm font-semibold text-slate-800">{{ $item->pencari?->name ?? '-' }}</p>
                        @include('partials.status', ['nilai' => $item->status_pembayaran])
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>

        {{-- Laporan terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Laporan Terbaru</h3>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($laporanTerbaru as $item)
                    <div class="py-3">
                        <p class="text-sm font-semibold text-slate-800">{{ $item->pelapor?->name ?? '-' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $item->kos?->nama_kos ?? '-' }}</p>
                        <div class="mt-2">
                            @include('partials.status', ['nilai' => $item->status_laporan])
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada laporan.</p>
                @endforelse
            </div>
        </div>

        {{-- Ulasan terbaru --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Ulasan Terbaru</h3>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($ulasanTerbaru as $item)
                    <div class="py-3">
                        <p class="text-sm font-semibold text-slate-800">Ulasan #{{ $item->id }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ \Illuminate\Support\Str::limit($item->komentar ?? '-', 100) }}
                        </p>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada ulasan.</p>
                @endforelse
            </div>
        </div>

    </div>
</section>

@endsection