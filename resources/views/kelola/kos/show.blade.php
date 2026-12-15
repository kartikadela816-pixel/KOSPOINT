
@extends('layouts.dashboard')

@section('title', $kos->nama_kos.' — KOSPOINT')

@section('content')
@php
    $perStatus = $kos->kamar->countBy('status_kamar');

    $warnaDenah = [
        'tersedia' => 'bg-brand-100 text-brand-900',
        'terisi' => 'bg-brand-700 text-white',
        'dipesan' => 'bg-amber-100 text-amber-900',
        'nonaktif' => 'bg-slate-200 text-slate-600',
    ];
@endphp

<x-halaman-judul :judul="$kos->nama_kos" :kembali="route($prefix.'.kos.index')" teksKembali="Daftar kos">
    <a href="{{ route($prefix.'.kos.edit', $kos->id) }}" class="kp-tombol-sekunder">
        Edit Kos
    </a>
    <a href="{{ route($prefix.'.kos.kamar.create', $kos->id) }}" class="kp-tombol">
        + Tambah Kamar
    </a>
</x-halaman-judul>


{{-- INFORMASI KOS --}}
<section class="kp-kartu p-5">
    <div class="flex flex-wrap items-center gap-2">
        @include('partials.status', ['nilai' => $kos->status_kos])
        <span class="kp-lencana capitalize">Kos {{ $kos->jenis_kos }}</span>
    </div>

    <div class="mt-5">
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">
            Alamat Kos
        </p>
        <p class="text-sm font-medium leading-6 text-slate-700">
            {{ $kos->alamat }}
        </p>

        @if ($kos->latitude && $kos->longitude)
            <a href="https://www.google.com/maps?q={{ $kos->latitude }},{{ $kos->longitude }}"
               target="_blank" rel="noopener"
               class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800">
                📍 Buka lokasi di Google Maps
            </a>
        @endif
    </div>

    @if ($kos->deskripsi)
        <div class="mt-5 border-t border-slate-100 pt-4">
            <h2 class="text-sm font-bold text-slate-900">Deskripsi Kos</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $kos->deskripsi }}</p>
        </div>
    @endif

    @if ($kos->aturan_kos)
        <div class="mt-5 border-t border-slate-100 pt-4">
            <h2 class="text-sm font-bold text-slate-900">Aturan Kos</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $kos->aturan_kos }}</p>
        </div>
    @endif
</section>

{{-- KONTAK DAN RINGKASAN --}}
<div class="mt-4 grid items-stretch gap-4 lg:grid-cols-2">

    {{-- KONTAK --}}
    <section class="kp-kartu p-5">
        <h2 class="font-bold text-slate-900">Informasi Kontak</h2>

        <div class="mt-4 space-y-4">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-lg">
                    💬
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-slate-500">WhatsApp</p>
                    @if ($kos->nomor_whatsapp)
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $kos->nomor_whatsapp }}
                        </p>
                    @else
                        <p class="mt-1 text-sm text-slate-400">Belum tersedia</p>
                    @endif
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface text-lg">
                    ☎️
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-slate-500">Telepon</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ $kos->nomor_telepon ?: 'Belum tersedia' }}
                    </p>
                </div>
            </div>

            @if ($prefix === 'admin')
                <div class="border-t border-slate-100 pt-3">
                    <p class="text-xs text-slate-500">Pemilik Kos</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ $kos->pemilik?->name ?? '-' }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- RINGKASAN KAMAR --}}
    <section class="kp-kartu p-5">
        <h2 class="font-bold text-slate-900">Ringkasan Kamar</h2>
        <p class="mt-1 text-xs text-slate-500">Jumlah kamar berdasarkan status</p>

        <div class="mt-4 grid grid-cols-2 gap-3">
            @foreach ([
                'tersedia' => ['Tersedia', 'bg-brand-100 text-brand-900'],
                'terisi' => ['Terisi', 'bg-brand-700 text-white'],
                'dipesan' => ['Dipesan', 'bg-amber-100 text-amber-900'],
                'nonaktif' => ['Nonaktif', 'bg-slate-200 text-slate-600'],
            ] as $kunci => [$teks, $warna])
                <div class="rounded-xl p-3 {{ $warna }}">
                    <p class="text-2xl font-extrabold">
                        {{ $perStatus[$kunci] ?? 0 }}
                    </p>
                    <p class="mt-1 text-xs font-semibold">{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>


{{-- DAFTAR KAMAR --}}
<div class="mt-8">
    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">Daftar Kamar</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $kos->kamar->count() }} kamar terdaftar
            </p>
        </div>
    </div>

    @if ($kos->kamar->isEmpty())
        <div class="kp-kartu border-dashed px-6 py-12 text-center">
            <p class="font-semibold text-slate-800">Belum ada kamar.</p>
            <p class="mt-1 text-sm text-slate-500">
                Tambahkan kamar untuk mulai mengelola kos Anda.
            </p>
            <a href="{{ route($prefix.'.kos.kamar.create', $kos->id) }}"
               class="kp-tombol mt-4 inline-flex">
                + Tambah Kamar
            </a>
        </div>
    @else
        {{-- TABEL DESKTOP --}}
        <div class="kp-kartu hidden overflow-hidden md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface text-xs font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Kamar</th>
                            <th class="px-5 py-4">Harga / Bulan</th>
                            <th class="px-5 py-4">Jaminan</th>
                            <th class="px-5 py-4">Kamar Mandi</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($kos->kamar as $kamar)
                            <tr class="transition hover:bg-surface/60">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-900">
                                        {{ $kamar->nomor_kamar }}
                                    </p>
                                    @if ($kamar->nama_kamar)
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $kamar->nama_kamar }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-bold text-brand-800">
                                    Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    Rp {{ number_format($kamar->uang_jaminan, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 capitalize text-slate-600">
                                    {{ $kamar->jenis_kamar_mandi }}
                                </td>

                                <td class="px-5 py-4">
                                    @include('partials.status', ['nilai' => $kamar->status_kamar])
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end">
                                        @include('partials.aksi-baris', [
                                            'ubah' => route($prefix.'.kamar.edit', $kamar->id),
                                            'hapus' => route($prefix.'.kamar.destroy', $kamar->id),
                                            'konfirmasi' => 'Hapus kamar '.$kamar->nomor_kamar.'?',
                                        ])
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KARTU MOBILE --}}
        <div class="space-y-3 md:hidden">
            @foreach ($kos->kamar as $kamar)
                <article class="kp-kartu p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-slate-900">
                                Kamar {{ $kamar->nomor_kamar }}
                            </p>
                            @if ($kamar->nama_kamar)
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $kamar->nama_kamar }}
                                </p>
                            @endif
                        </div>

                        @include('partials.status', ['nilai' => $kamar->status_kamar])
                    </div>

                    <p class="mt-3 text-lg font-extrabold text-brand-800">
                        Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                        <span class="text-xs font-medium text-slate-500">/ bulan</span>
                    </p>

                    <div class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-xs">
                        <div>
                            <p class="text-slate-400">Kamar mandi</p>
                            <p class="mt-1 font-semibold capitalize text-slate-700">
                                {{ $kamar->jenis_kamar_mandi }}
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-400">Jaminan</p>
                            <p class="mt-1 font-semibold text-slate-700">
                                Rp {{ number_format($kamar->uang_jaminan, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 border-t border-slate-100 pt-3">
                        @include('partials.aksi-baris', [
                            'ubah' => route($prefix.'.kamar.edit', $kamar->id),
                            'hapus' => route($prefix.'.kamar.destroy', $kamar->id),
                            'konfirmasi' => 'Hapus kamar '.$kamar->nomor_kamar.'?',
                        ])
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
