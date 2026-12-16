@extends('layouts.dashboard')

@section('title', 'Dashboard Pencari')

@section('content')
<div class="space-y-8">

    {{-- HEADER DASHBOARD --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">
                Dashboard Pencari
            </p>

            <h1 class="mt-1 text-2xl font-bold text-slate-900">
                Halo, {{ auth()->user()->name }}!
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Selamat datang kembali di KOSPOINT.
                Temukan kos yang sesuai dengan kebutuhanmu.
            </p>
        </div>

        <a href="{{ route('cari-kos') }}"
           class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            <span class="mr-2">⌕</span>
            Cari Kos Sekarang
        </a>
    </div>

    {{-- RINGKASAN DATA --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL FAVORIT --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Kos Favorit
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $totalFavorit ?? 0 }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Kos yang kamu simpan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-2xl text-rose-600">
                    ♥
                </div>
            </div>
        </div>

        {{-- TOTAL BOOKING --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Booking
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $totalBooking ?? 0 }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Seluruh pengajuan booking
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl text-blue-600">
                    ▣
                </div>
            </div>
        </div>

        {{-- BOOKING MENUNGGU --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Booking Menunggu
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $bookingMenunggu ?? 0 }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Menunggu konfirmasi
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-2xl text-amber-600">
                    ◷
                </div>
            </div>
        </div>

        {{-- SEWA AKTIF --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Sewa Aktif
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $sewaAktif ?? 0 }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Kos yang sedang disewa
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl text-emerald-600">
                    ✓
                </div>
            </div>
        </div>
    </div>

    {{-- AKTIVITAS DAN NOTIFIKASI --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- BOOKING TERBARU --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <div>
                    <h2 class="font-bold text-slate-900">
                        Booking Terbaru
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Riwayat pengajuan booking kos kamu.
                    </p>
                </div>

                <a href="{{ route('booking.index') }}"
                   class="text-sm font-semibold text-emerald-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($bookingTerbaru ?? [] as $booking)
                    <div class="flex items-center justify-between gap-4 p-5">
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-slate-800">
                                {{ $booking->kos->nama_kos ?? 'Kos tidak tersedia' }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $booking->kamar->nama_kamar ?? 'Kamar tidak tersedia' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $booking->created_at?->format('d M Y') }}
                            </p>
                        </div>

                        @php
                            $statusBooking = $booking->status_booking ?? 'menunggu';

                            $warnaStatus = match ($statusBooking) {
                                'disetujui' => 'bg-emerald-50 text-emerald-700',
                                'ditolak' => 'bg-rose-50 text-rose-700',
                                'dibatalkan' => 'bg-slate-100 text-slate-600',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp

                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                            {{ ucfirst(str_replace('_', ' ', $statusBooking)) }}
                        </span>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="font-semibold text-slate-700">
                            Belum ada booking.
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Booking kos yang kamu ajukan akan muncul di sini.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- NOTIFIKASI TERBARU --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <div>
                    <h2 class="font-bold text-slate-900">
                        Notifikasi Terbaru
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Informasi terbaru mengenai aktivitas akunmu.
                    </p>
                </div>

                <a href="{{ route('notifications.index') }}"
                   class="text-sm font-semibold text-emerald-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($notifikasiTerbaru ?? [] as $notifikasi)
                    <div class="flex gap-3 p-5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                            ♧
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-semibold text-slate-800">
                                    {{ $notifikasi->judul }}
                                </h3>

                                @if (!$notifikasi->sudah_dibaca)
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>
                                @endif
                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $notifikasi->pesan }}
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                {{ $notifikasi->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="font-semibold text-slate-700">
                            Belum ada notifikasi.
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Notifikasi terbaru akan muncul di sini.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- REKOMENDASI KOS --}}
    <section>
        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Rekomendasi Kos
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Beberapa pilihan kos yang bisa kamu jelajahi.
                </p>
            </div>

            <a href="{{ route('cari-kos') }}"
               class="shrink-0 text-sm font-semibold text-emerald-700 hover:underline">
                Lihat semua
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @forelse ($rekomendasiKos ?? [] as $kos)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    @php
                        $fotoUtama = $kos->fotoKos->first();
                    @endphp

                    @if ($fotoUtama)
                        <img src="{{ $fotoUtama->url_foto }}"
                             alt="{{ $kos->nama_kos }}"
                             class="h-44 w-full object-cover"
                             onerror="this.style.display='none'">
                    @else
                        <div class="flex h-44 items-center justify-center bg-slate-100 text-sm text-slate-400">
                            Foto kos belum tersedia
                        </div>
                    @endif

                    <div class="p-4">
                        <h3 class="font-bold text-slate-900">
                            {{ $kos->nama_kos }}
                        </h3>

                        <p class="mt-2 line-clamp-2 min-h-10 text-sm text-slate-500">
                            {{ $kos->alamat }}
                        </p>

                        <div class="mt-4">
                            <p class="text-xs text-slate-500">
                                Mulai dari
                            </p>

                            <p class="mt-1 font-bold text-emerald-700">
                                @if ($kos->harga_mulai)
                                    Rp{{ number_format((float) $kos->harga_mulai, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-slate-500">
                                        / bulan
                                    </span>
                                @else
                                    Harga belum tersedia
                                @endif
                            </p>
                        </div>

                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs text-slate-500">
                                {{ $kos->kamar_tersedia_count ?? 0 }} kamar tersedia
                            </span>

                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                Tersedia
                            </span>
                        </div>

                        <a href="{{ route('detail-kos', $kos->id) }}"
                           class="mt-4 block rounded-xl bg-emerald-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                    <p class="font-semibold text-slate-700">
                        Belum ada rekomendasi kos.
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Kos yang tersedia akan ditampilkan di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
