@extends('layouts.app')

@section('title', 'Booking Masuk - KOSPOINT')

@section('content')
<section class="bg-halaman min-h-screen py-10">
    <div class="mx-auto max-w-6xl px-4">

        {{-- Header halaman --}}
        <div class="mb-8">
            <span class="text-sm font-semibold uppercase tracking-wider text-green-700">
                Area Pemilik Kos
            </span>

            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">
                Booking Masuk
            </h1>

            <p class="mt-2 text-slate-600">
                Kelola permintaan booking kamar dari calon penyewa.
            </p>
        </div>

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Daftar booking --}}
        @forelse ($bookings as $b)
            @php
                $warnaStatus = match ($b->status_booking) {
                    'menunggu' => 'bg-amber-100 text-amber-800',
                    'diterima' => 'bg-green-100 text-green-800',
                    'ditolak' => 'bg-red-100 text-red-800',
                    'dibatalkan' => 'bg-slate-100 text-slate-700',
                    default => 'bg-slate-100 text-slate-700',
                };
            @endphp

            <div class="mb-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- Identitas booking --}}
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 p-6">
                    <div>
                        <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Calon penyewa
                        </p>

                        <h2 class="text-xl font-bold text-slate-900">
                            {{ $b->pencari->name ?? 'Pencari Kos' }}
                        </h2>

                        <p class="mt-2 text-sm text-slate-600">
                            <span class="font-semibold">Kamar:</span>
                            {{ $b->kamar->nomor_kamar ?? '-' }}
                        </p>
                    </div>

                    <span class="inline-flex rounded-full px-4 py-2 text-xs font-bold {{ $warnaStatus }}">
                        {{ ucfirst($b->status_booking) }}
                    </span>
                </div>

                <div class="p-6">

                    {{-- Informasi booking --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Rencana tanggal masuk
                            </p>

                            <p class="mt-2 font-bold text-slate-800">
                                {{ $b->tanggal_masuk_rencana?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Lama sewa
                            </p>

                            <p class="mt-2 font-bold text-slate-800">
                                {{ $b->lama_sewa_bulan }} bulan
                            </p>
                        </div>
                    </div>

                    {{-- Catatan pencari --}}
                    @if ($b->catatan_pencari)
                        <div class="mt-5">
                            <p class="text-sm font-semibold text-slate-700">
                                Catatan calon penyewa
                            </p>

                            <div class="mt-2 rounded-xl border border-slate-200 bg-white p-4 text-sm leading-relaxed text-slate-600">
                                {{ $b->catatan_pencari }}
                            </div>
                        </div>
                    @endif

                    {{-- Catatan pemilik --}}
                    @if ($b->catatan_pemilik)
                        <div class="mt-4">
                            <p class="text-sm font-semibold text-slate-700">
                                Catatan pemilik
                            </p>

                            <div class="mt-2 rounded-xl border border-slate-200 bg-white p-4 text-sm leading-relaxed text-slate-600">
                                {{ $b->catatan_pemilik }}
                            </div>
                        </div>
                    @endif

                    {{-- Form tanggapan --}}
                    @if ($b->status_booking === 'menunggu')
                        <div class="mt-6 border-t border-slate-200 pt-6">
                            <h3 class="mb-4 font-bold text-slate-800">
                                Tanggapi pengajuan booking
                            </h3>

                            <div class="grid gap-4 md:grid-cols-2">

                                {{-- Terima booking --}}
                                <form action="{{ route('pemilik.booking.terima', $b) }}"
                                      method="POST"
                                      class="rounded-xl border border-green-200 bg-green-50 p-5">
                                    @csrf
                                    @method('PATCH')

                                    <label class="mb-2 block text-sm font-semibold text-green-900">
                                        Catatan persetujuan
                                        <span class="font-normal text-green-700">(opsional)</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="catatan_pemilik"
                                        maxlength="1000"
                                        placeholder="Tulis catatan untuk calon penyewa..."
                                        class="w-full rounded-lg border border-green-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                                    >

                                    <button
                                        type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin menerima booking ini?')"
                                        class="mt-4 w-full rounded-lg bg-green-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-green-800"
                                    >
                                        Terima Booking
                                    </button>
                                </form>

                                {{-- Tolak booking --}}
                                <form action="{{ route('pemilik.booking.tolak', $b) }}"
                                      method="POST"
                                      class="rounded-xl border border-red-200 bg-red-50 p-5">
                                    @csrf
                                    @method('PATCH')

                                    <label class="mb-2 block text-sm font-semibold text-red-900">
                                        Alasan penolakan
                                        <span class="font-normal text-red-700">(opsional)</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="catatan_pemilik"
                                        maxlength="1000"
                                        placeholder="Tulis alasan penolakan..."
                                        class="w-full rounded-lg border border-red-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                                    >

                                    <button
                                        type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin menolak booking ini?')"
                                        class="mt-4 w-full rounded-lg bg-red-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-red-700"
                                    >
                                        Tolak Booking
                                    </button>
                                </form>

                            </div>
                        </div>
                    @endif

                </div>
            </div>

        @empty
            {{-- Tampilan ketika belum ada booking --}}
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-green-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                    </svg>
                </div>

                <h2 class="mt-4 text-lg font-bold text-slate-800">
                    Belum Ada Booking Masuk
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                    Pengajuan booking dari calon penyewa akan muncul di halaman ini.
                </p>
            </div>
        @endforelse

    </div>
</section>
@endsection