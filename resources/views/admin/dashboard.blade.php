
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - KOSPOINT')

@section('content')
<div class="space-y-5">

    {{-- HEADER --}}
    <section class="kp-kartu flex flex-col gap-4 p-5 md:flex-row md:items-center md:justify-between md:p-6">
        <div>
            <p class="kp-lencana">Panel Admin</p>
            <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 md:text-3xl">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
            <p class="mt-1 text-slate-600">
                Pantau aktivitas pengguna, kos, kamar, booking, dan sewa di KOSPOINT.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.pengguna.create') }}" class="kp-tombol">+ Tambah Pengguna</a>
            <a href="{{ route('admin.kos.create') }}" class="kp-tombol-sekunder">+ Tambah Kos</a>
        </div>
    </section>

    {{-- STATISTIK PENGGUNA --}}
    <section>
        <h2 class="mb-3 font-bold text-slate-900">Statistik Pengguna</h2>
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Total Pengguna', $totalPengguna, 'Seluruh akun'],
                ['Pemilik Kos', $totalPemilik, 'Akun pemilik'],
                ['Pencari Kos', $totalPencari, 'Akun pencari'],
                ['Akun Nonaktif', $akunNonaktif, 'Perlu diperhatikan'],
            ] as [$judul, $jumlah, $keterangan])
                <div class="kp-kartu p-4">
                    <p class="text-sm text-slate-500">{{ $judul }}</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ number_format($jumlah, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">{{ $keterangan }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- STATISTIK KOS DAN KAMAR --}}
    <section>
        <h2 class="mb-3 font-bold text-slate-900">Statistik Kos dan Kamar</h2>
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="kp-kartu p-4">
                <p class="text-sm text-slate-500">Total Kos</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalKos }}</p>
                <p class="mt-1 text-xs text-slate-500">Semua data kos</p>
            </div>
            <div class="kp-kartu p-4">
                <p class="text-sm text-slate-500">Kos Aktif</p>
                <p class="mt-2 text-3xl font-extrabold text-emerald-700">
                    {{ $kosPerStatus['aktif'] ?? 0 }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Sudah dipublikasikan</p>
            </div>
            <div class="kp-kartu p-4">
                <p class="text-sm text-slate-500">Kos Draft</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">
                    {{ $kosPerStatus['draft'] ?? 0 }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Belum dipublikasikan</p>
            </div>
            <div class="kp-kartu p-4">
                <p class="text-sm text-slate-500">Total Kamar</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalKamar }}</p>
                <p class="mt-1 text-xs text-slate-500">Seluruh kamar terdaftar</p>
            </div>
        </div>
    </section>

    {{-- STATUS AKUN DAN KAMAR --}}
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="kp-kartu p-5">
            <h2 class="font-bold text-slate-900">Status Akun Pengguna</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <div class="mb-1 flex justify-between text-sm">
                        <span class="text-slate-600">Aktif</span>
                        <strong>{{ $akunAktif }}</strong>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-emerald-500"
                             style="width: {{ $totalPengguna > 0 ? ($akunAktif / $totalPengguna) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="mb-1 flex justify-between text-sm">
                        <span class="text-slate-600">Nonaktif</span>
                        <strong>{{ $akunNonaktif }}</strong>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-red-500"
                             style="width: {{ $totalPengguna > 0 ? ($akunNonaktif / $totalPengguna) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="kp-kartu p-5">
            <h2 class="font-bold text-slate-900">Status Kamar</h2>
            <div class="mt-4 grid grid-cols-2 gap-3">
                @foreach ([
                    ['Tersedia', 'tersedia'],
                    ['Dipesan', 'dipesan'],
                    ['Terisi', 'terisi'],
                    ['Nonaktif', 'nonaktif'],
                ] as [$label, $status])
                    <div class="rounded-xl bg-surface p-3">
                        <p class="text-sm text-slate-500">{{ $label }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">
                            {{ $kamarPerStatus[$status] ?? 0 }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- PENGGUNA TERBARU --}}
    <section class="kp-kartu p-5">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-slate-900">Pengguna Terbaru</h2>
                <p class="text-xs text-slate-500">Akun yang terakhir terdaftar</p>
            </div>
            <a href="{{ route('admin.pengguna.index') }}"
               class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                Lihat semua
            </a>
        </div>

        <div class="mt-3 divide-y divide-slate-100">
            @forelse ($penggunaTerbaru as $u)
                <div class="flex items-center justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900">{{ $u->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $u->email }}</p>
                    </div>
                    <div class="shrink-0 text-right">
                        @include('partials.status', ['nilai' => $u->role])
                        <p class="mt-1 text-xs text-slate-500">{{ $u->status_akun }}</p>
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">
                    Belum ada pengguna.
                </p>
            @endforelse
        </div>
    </section>

    {{-- KOS TERBARU --}}
    <section class="kp-kartu p-5">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-slate-900">Kos Terbaru</h2>
                <p class="text-xs text-slate-500">Data kos yang terakhir ditambahkan</p>
            </div>
            <a href="{{ route('admin.kos.index') }}"
               class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                Lihat semua
            </a>
        </div>

        <div class="mt-3 divide-y divide-slate-100">
            @forelse ($kosTerbaru as $kos)
                <div class="flex items-center justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <a href="{{ route('admin.kos.show', $kos->id) }}"
                           class="block truncate font-semibold text-slate-900 hover:text-brand-700">
                            {{ $kos->nama_kos }}
                        </a>
                        <p class="truncate text-xs text-slate-500">
                            Pemilik: {{ $kos->pemilik?->name ?? '-' }}
                            · {{ $kos->kamar_count }} kamar
                        </p>
                    </div>
                    @include('partials.status', ['nilai' => $kos->status_kos])
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">
                    Belum ada data kos.
                </p>
            @endforelse
        </div>
    </section>

    {{-- MONITORING BOOKING --}}
    <section class="kp-kartu p-5">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Monitoring Booking</h2>
                <p class="text-sm text-slate-500">Ringkasan dan aktivitas booking seluruh pengguna.</p>
            </div>
            <p class="text-2xl font-extrabold text-brand-700">{{ $totalBooking }} Booking</p>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach (['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $status => $label)
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">
                        {{ $bookingPerStatus[$status] ?? 0 }}
                    </p>
                </div>
            @endforeach
        </div>

        <h3 class="mt-5 font-bold text-slate-900">Booking Terbaru</h3>
        <div class="mt-2 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-slate-500">
                    <tr>
                        <th class="py-2 pr-3">Pencari</th>
                        <th class="py-2 pr-3">Kos / Kamar</th>
                        <th class="py-2 pr-3">Tanggal Masuk</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookingTerbaru as $booking)
                        <tr>
                            <td class="py-3 pr-3">{{ $booking->pencari?->name ?? '-' }}</td>
                            <td class="py-3 pr-3">
                                {{ $booking->kamar?->kos?->nama_kos ?? '-' }}
                                <span class="block text-xs text-slate-500">
                                    {{ $booking->kamar?->nomor_kamar ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 pr-3">
                                {{ $booking->tanggal_masuk_rencana?->format('d-m-Y') ?? '-' }}
                            </td>
                            <td class="py-3">
                                @include('partials.status', ['nilai' => $booking->status_booking])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-center text-slate-500">
                                Belum ada booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MONITORING SEWA --}}
    <section class="kp-kartu p-5">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Monitoring Sewa</h2>
                <p class="text-sm text-slate-500">Ringkasan dan aktivitas sewa seluruh pengguna.</p>
            </div>
            <p class="text-2xl font-extrabold text-brand-700">{{ $totalRental }} Sewa</p>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3">
            @foreach (['aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $status => $label)
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">
                        {{ $rentalPerStatus[$status] ?? 0 }}
                    </p>
                </div>
            @endforeach
        </div>

        <h3 class="mt-5 font-bold text-slate-900">Sewa Terbaru</h3>
        <div class="mt-2 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-slate-500">
                    <tr>
                        <th class="py-2 pr-3">Pencari</th>
                        <th class="py-2 pr-3">Kos / Kamar</th>
                        <th class="py-2 pr-3">Periode Sewa</th>
                        <th class="py-2 pr-3">Status Sewa</th>
                        <th class="py-2">Perpanjangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rentalTerbaru as $rental)
                        <tr>
                            <td class="py-3 pr-3">{{ $rental->pencari?->name ?? '-' }}</td>
                            <td class="py-3 pr-3">
                                {{ $rental->kamar?->kos?->nama_kos ?? '-' }}
                                <span class="block text-xs text-slate-500">
                                    {{ $rental->kamar?->nomor_kamar ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 pr-3 whitespace-nowrap">
                                {{ $rental->tanggal_mulai?->format('d-m-Y') ?? '-' }}
                                <span class="block text-xs text-slate-500">
                                    s.d. {{ $rental->tanggal_selesai?->format('d-m-Y') ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 pr-3">
                                @include('partials.status', ['nilai' => $rental->status_sewa])
                            </td>
                            <td class="py-3">
                                @include('partials.status', ['nilai' => $rental->status_perpanjangan ?? '-'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center text-slate-500">
                                Belum ada data sewa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
