
@extends('layouts.app')

@section('title', 'Daftar Sewa — KOSPOINT')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">

    <x-halaman-judul
        judul="{{ auth()->user()->isPemilik() ? 'Daftar Penyewa' : 'Sewa Saya' }}"
        sub="{{ auth()->user()->isPemilik() ? 'Pantau data penyewa dan masa sewa kamar kos milikmu.' : 'Lihat informasi dan status masa sewa kos yang kamu tempati.' }}"
    />

    @forelse ($rentals as $r)
        @php
            $warnaStatus = [
                'aktif' => 'bg-brand-50 text-brand-800 ring-brand-200',
                'selesai' => 'bg-slate-100 text-slate-600 ring-slate-200',
                'dibatalkan' => 'bg-red-50 text-red-700 ring-red-200',
            ][$r->status_sewa] ?? 'bg-amber-50 text-amber-700 ring-amber-200';
        @endphp

        <a href="{{ route('rental.show', $r) }}"
           class="kp-kartu mb-4 block p-5 transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">
                        Informasi Sewa
                    </p>

                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">
                        Kamar {{ $r->kamar->nomor_kamar ?? '-' }}
                    </h2>

                    @if (auth()->user()->isPemilik())
                        <p class="mt-2 text-sm text-slate-600">
                            <span class="font-semibold text-slate-800">Penyewa:</span>
                            {{ $r->pencari->name ?? '-' }}
                        </p>
                    @endif

                    <p class="mt-2 text-sm text-slate-600">
                        <span class="font-semibold text-slate-800">Masa sewa:</span>
                        {{ $r->tanggal_mulai->format('d M Y') }}
                        &ndash;
                        {{ $r->tanggal_selesai->format('d M Y') }}
                    </p>
                </div>

                <div class="flex items-center justify-between gap-3 sm:flex-col sm:items-end">
                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold ring-1 {{ $warnaStatus }}">
                        {{ ucfirst($r->status_sewa) }}
                    </span>

                    <span class="text-sm font-semibold text-brand-700">
                        Lihat Detail &rarr;
                    </span>
                </div>
            </div>
        </a>
    @empty
        <div class="kp-kartu px-5 py-12 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-2xl text-brand-700">
                <span aria-hidden="true">&#128221;</span>
            </div>

            <h2 class="mt-4 text-lg font-bold text-slate-900">
                Belum Ada Data Sewa
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                @if (auth()->user()->isPemilik())
                    Data penyewa aktif akan muncul setelah pembayaran berhasil dikonfirmasi.
                @else
                    Data sewa kamu akan muncul setelah proses booking dan pembayaran berhasil.
                @endif
            </p>

            @if (auth()->user()->isPencari())
                <a href="{{ route('cari-kos') }}" class="kp-tombol mt-5">
                    Cari Kos
                </a>
            @endif
        </div>
    @endforelse

</div>
@endsection