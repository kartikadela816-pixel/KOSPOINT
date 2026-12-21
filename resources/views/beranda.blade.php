
@extends('layouts.app')

@section('title', 'KOSPOINT — Temukan Kos')

@section('content')

@php
    $pencariLogin = auth()->check() && auth()->user()->role === 'pencari';
@endphp

{{-- HERO PENCARI --}}
@if ($pencariLogin)
    <section class="bg-gradient-to-br from-emerald-50 via-white to-green-50">
        <div class="mx-auto max-w-6xl px-4 py-10 md:py-20">
            <span class="inline-flex rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-800 md:px-4 md:py-2 md:text-sm">
                Selamat Datang di KOSPOINT
            </span>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight text-slate-900 md:mt-5 md:text-5xl">
                Halo, {{ auth()->user()->name }}!
                <span class="text-green-700">Selamat Datang Kembali.</span>
            </h1>

            <p class="mt-3 max-w-2xl leading-7 md:mt-4 text-slate-600">
                Temukan hunian yang nyaman dan sesuai kebutuhanmu.
                Yuk, mulai jelajahi pilihan kos yang tersedia.
            </p>

            <a href="{{ route('cari-kos') }}"
               class="kp-tombol mt-7 inline-flex px-5 py-2.5 md:px-7 md:py-3">
                Mulai Cari Kos →
            </a>
        </div>
    </section>

{{-- HERO PENGUNJUNG --}}
@else
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-green-50">
        <div class="mx-auto max-w-6xl px-4 py-10 md:py-24">
            <div class="grid items-center gap-10 md:grid-cols-2">

                <div>
                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-800 md:px-4 md:py-2 md:text-sm">
                        Temukan Hunian yang Tepat
                    </span>

                    <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 md:mt-5 md:text-5xl">
                        Temukan Kos Nyaman,
                        <span class="text-green-700">Tanpa Ribet.</span>
                    </h1>

                    <p class="mt-4 max-w-lg leading-7 md:mt-5 text-slate-600">
                        Cari kos sesuai lokasi, kebutuhan, dan anggaranmu.
                        Temukan informasi kos dengan lebih mudah bersama KOSPOINT.
                    </p>

<div class="mt-7">
    <a href="{{ route('cari-kos') }}"
       class="kp-tombol inline-flex px-5 py-2.5 md:px-7 md:py-3">
        Mulai Cari Kos →
    </a>
</div>

                    <div class="mt-5 flex flex-wrap gap-3 md:mt-7 md:gap-6 text-sm text-slate-600">
                        <span>✓ Informasi jelas</span>
                        <span>✓ Harga transparan</span>
                        <span>✓ Mudah digunakan</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-green-100 p-4 md:rounded-3xl md:p-10">
                    <div class="rounded-xl bg-white p-4 shadow-sm md:rounded-2xl md:p-7">
                        <div class="flex items-center gap-3">
                            @include('partials.logo-mark', [
                                'ukuran' => 'h-12 w-12 rounded-xl',
                                'ikon' => 'h-7 w-7'
                            ])

                            <div>
                                <h2 class="text-xl font-extrabold text-slate-900">
                                    KOSPOINT
                                </h2>
                                <p class="text-sm text-slate-500">
                                    Temukan kos lebih mudah
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl bg-green-50 p-4 md:mt-7 md:p-5">
                            <p class="text-sm font-semibold text-green-800">
                                Cari tempat tinggalmu
                            </p>
                            <p class="mt-2 text-xl font-bold text-slate-900 md:text-2xl">
                                Kos yang cocok dimulai dari sini.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- PENGENALAN KOSPOINT UNTUK PENGUNJUNG --}}
        <section class="bg-white py-10 md:py-20">
        <div class="mx-auto max-w-6xl px-4">

            <div class="mx-auto max-w-3xl text-center">
                <p class="text-sm font-bold uppercase tracking-wider text-green-700">
                    Tentang KOSPOINT
                </p>

                <h2 class="mt-3 text-2xl font-extrabold text-slate-900 md:text-4xl">
                    Satu Platform untuk Menemukan dan Mengelola Kos
                </h2>

                <p class="mt-4 leading-7 text-slate-600 md:mt-5 md:leading-8">
                    KOSPOINT merupakan platform informasi dan pengelolaan kos
                    yang membantu pencari menemukan hunian sesuai kebutuhan
                    serta membantu pemilik mengelola informasi properti.
                </p>
            </div>

<div class="mt-10 grid grid-cols-3 gap-5">
                <article class="kp-kartu p-4 md:p-6">
                    <div class="kp-ikon mb-3 md:mb-5">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </div>

                    <h3 class="font-bold text-slate-900">
                        Pencarian Lebih Mudah
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Temukan pilihan kos berdasarkan nama, lokasi,
                        dan rentang harga.
                    </p>
                </article>

                <article class="kp-kartu p-4 md:p-6">
                    <div class="kp-ikon mb-3 md:mb-5">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 10 9-7 9 7"></path>
                            <path d="M5 9v12h14V9"></path>
                            <path d="M9 21v-7h6v7"></path>
                        </svg>
                    </div>

                    <h3 class="font-bold text-slate-900">
                        Pengelolaan Terarah
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Membantu pemilik mengelola informasi properti
                        dan data kamar kos.
                    </p>
                </article>

                <article class="kp-kartu p-4 md:p-6">
                    <div class="kp-ikon mb-3 md:mb-5">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="m8 12 3 3 5-6"></path>
                        </svg>
                    </div>

                    <h3 class="font-bold text-slate-900">
                        Informasi Terorganisir
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Informasi lokasi, harga, dan ketersediaan kamar
                        disajikan agar mudah dipahami.
                    </p>
                </article>
            </div>

        </div>
    </section>
@endif

{{-- DAFTAR KOS --}}
<section id="daftar-kos" class="bg-slate-50 py-10 md:py-16">
    <div class="mx-auto max-w-6xl px-4">

        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-green-700">
                {{ $pencariLogin ? 'Pilihan Hunian' : 'Jelajahi Hunian' }}
            </p>

            <h2 class="mt-2 text-2xl font-extrabold text-slate-900 md:text-3xl">
                {{ $pencariLogin ? 'Pilihan Kos untukmu' : 'Kos Terbaru' }}
            </h2>

            <p class="mt-2 text-sm text-slate-600">
                {{ $pencariLogin
                    ? 'Berikut beberapa pilihan kos yang bisa kamu jelajahi.'
                    : 'Temukan kos yang sesuai dengan kebutuhanmu.' }}
            </p>
        </div>

        @if ($kos->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-green-200 bg-white p-6 md:p-10 text-center">
                <div class="text-4xl">⌂</div>

                <h3 class="mt-3 font-bold text-slate-800">
                    Belum ada data kos
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Pilihan kos akan ditampilkan di sini setelah tersedia.
                </p>
            </div>
        @else
            <div class="mt-6 grid gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                @foreach ($kos as $item)
                    <article class="kp-kartu flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">

                        {{-- AREA GAMBAR SEMENTARA --}}
                        <div class="relative flex h-36 items-center md:h-44 justify-center overflow-hidden bg-gradient-to-br from-green-100 to-emerald-50">
                            <div class="text-center">
                                <span class="text-5xl text-green-700">⌂</span>

                                <p class="mt-2 text-sm font-semibold text-green-800">
                                    KOSPOINT
                                </p>
                            </div>

                            <span class="absolute right-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold capitalize text-green-800 shadow-sm">
                                {{ $item->jenis_kos }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-4 md:p-5">
                            <h3 class="text-base font-bold text-slate-900 md:text-lg">
                                {{ $item->nama_kos }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                {{ $item->alamat }}
                            </p>

                            <div class="mt-5">
                                <p class="text-xs text-slate-500">
                                    Harga mulai dari
                                </p>

                                <p class="mt-1 text-xl font-extrabold text-green-700">
                                    {{ $item->harga_mulai !== null
                                        ? 'Rp '.number_format($item->harga_mulai, 0, ',', '.')
                                        : '-' }}

                                    <span class="text-xs font-medium text-slate-500">
                                        / bulan
                                    </span>
                                </p>
                            </div>

                            <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                                <span class="text-xs text-slate-500">
                                    {{ $item->kamar_tersedia_count }} kamar tersedia
                                </span>

                                @if ($item->nomor_whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $item->nomor_whatsapp)) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-sm font-bold text-green-700 hover:text-green-800">
                                        Hubungi Pemilik →
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- AJAKAN PEMILIK KHUSUS PENGUNJUNG --}}
@guest
    <section class="mx-auto max-w-6xl px-4 py-10 md:py-14">
        <div class="rounded-2xl bg-green-800 px-4 py-7 md:rounded-3xl md:px-12 md:py-10 text-center text-white md:px-12">
            <h2 class="text-xl font-extrabold md:text-3xl">
                Punya Properti Kos?
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-green-100">
                Daftarkan kosmu di KOSPOINT dan kelola informasi properti
                dengan lebih praktis.
            </p>

            <a href="{{ route('register', ['role' => 'pemilik']) }}"
               class="mt-5 inline-flex rounded-lg bg-white px-5 py-2.5 md:mt-6 md:rounded-xl md:px-6 md:py-3 font-bold text-green-800 hover:bg-green-50">
                Daftar sebagai Pemilik
            </a>
        </div>
    </section>
@endguest

@endsection
