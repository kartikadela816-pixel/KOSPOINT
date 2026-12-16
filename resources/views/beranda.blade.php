@extends('layouts.app')

@section('title', 'KOSPOINT - Temukan Kos')

@section('content')

@php
    $pencariLogin = auth()->check() && auth()->user()->role === 'pencari';
@endphp


{{-- HERO PENCARI --}}
@if ($pencariLogin)
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-green-800 to-emerald-700">
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-emerald-300/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-green-50">
                    <span class="h-2 w-2 rounded-full bg-green-300"></span>
                    KOSPOINT · Teman Cari Kosmu
                </span>

                <h1 class="mt-6 text-3xl font-extrabold leading-tight text-white md:text-5xl">
                    Halo, {{ auth()->user()->name }}!
                    <span class="block text-green-200">Mau cari kos di mana hari ini?</span>
                </h1>

                <p class="mt-4 max-w-xl text-sm leading-7 text-green-50/90 md:text-base">
                    Temukan hunian yang sesuai dengan kebutuhan,
                    lokasi, dan anggaranmu melalui KOSPOINT.
                </p>

                <a href="{{ route('cari-kos') }}"
                   class="mt-7 inline-flex items-center gap-3 rounded-xl bg-white px-6 py-3.5 font-bold text-emerald-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-green-50">
                    <span>⌕</span>
                    Mulai Cari Kos
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- MENU CEPAT PENCARI --}}
    <section class="relative z-10 mx-auto -mt-5 max-w-6xl px-4">
        <div class="grid grid-cols-2 gap-3 rounded-2xl border border-slate-100 bg-white p-4 shadow-lg sm:grid-cols-3 md:grid-cols-5">

            <a href="{{ route('cari-kos') }}"
               class="group rounded-xl p-4 text-center transition hover:bg-green-50">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-green-100 text-2xl transition group-hover:bg-green-200">
                    ⌕
                </div>
                <p class="mt-3 text-sm font-bold text-slate-800">Cari Kos</p>
                <p class="mt-1 text-xs text-slate-500">Temukan hunian</p>
            </a>

            <a href="{{ route('peta-kos') }}"
               class="group rounded-xl p-4 text-center transition hover:bg-green-50">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-2xl transition group-hover:bg-blue-200">
                    📍
                </div>
                <p class="mt-3 text-sm font-bold text-slate-800">Peta Kos</p>
                <p class="mt-1 text-xs text-slate-500">Cari berdasarkan lokasi</p>
            </a>

            <a href="{{ route('favorit.index') }}"
               class="group rounded-xl p-4 text-center transition hover:bg-green-50">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-2xl transition group-hover:bg-rose-200">
                    ♥
                </div>
                <p class="mt-3 text-sm font-bold text-slate-800">Favorit</p>
                <p class="mt-1 text-xs text-slate-500">Kos tersimpan</p>
            </a>

            <a href="{{ route('booking.index') }}"
               class="group rounded-xl p-4 text-center transition hover:bg-green-50">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-2xl transition group-hover:bg-amber-200">
                    📋
                </div>
                <p class="mt-3 text-sm font-bold text-slate-800">Booking</p>
                <p class="mt-1 text-xs text-slate-500">Aktivitas booking</p>
            </a>

            <a href="{{ route('notifications.index') }}"
               class="group rounded-xl p-4 text-center transition hover:bg-green-50">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-2xl transition group-hover:bg-violet-200">
                    🔔
                </div>
                <p class="mt-3 text-sm font-bold text-slate-800">Notifikasi</p>
                <p class="mt-1 text-xs text-slate-500">Informasi terbaru</p>
            </a>

        </div>
    </section>

{{-- HERO PENGUNJUNG --}}
@else
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-green-50">
        <div class="mx-auto max-w-6xl px-4 py-16 md:py-24">
            <div class="grid items-center gap-10 md:grid-cols-2">

                <div>
                    <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
                        Temukan Hunian yang Tepat
                    </span>

                    <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 md:text-5xl">
                        Temukan Kos Nyaman,
                        <span class="text-green-700">Tanpa Ribet.</span>
                    </h1>

                    <p class="mt-5 max-w-lg leading-7 text-slate-600">
                        Cari kos sesuai lokasi, kebutuhan, dan anggaranmu.
                        Temukan informasi kos dengan lebih mudah bersama KOSPOINT.
                    </p>

                    <div class="mt-7">
                        <a href="{{ route('cari-kos') }}"
                           class="kp-tombol inline-flex px-7 py-3">
                            Mulai Cari Kos &rarr;
                        </a>
                    </div>

                    <div class="mt-7 flex flex-wrap gap-6 text-sm text-slate-600">
                        <span>&#10003; Informasi jelas</span>
                        <span>&#10003; Harga transparan</span>
                        <span>&#10003; Mudah digunakan</span>
                    </div>
                </div>

                <div class="rounded-3xl bg-green-100 p-7 md:p-10">
                    <div class="rounded-2xl bg-white p-7 shadow-sm">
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

                        <div class="mt-7 rounded-xl bg-green-50 p-5">
                            <p class="text-sm font-semibold text-green-800">
                                Cari tempat tinggalmu
                            </p>
                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                Kos yang cocok dimulai dari sini.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- PENGENALAN KOSPOINT UNTUK PENGUNJUNG --}}
    <section class="bg-white py-16 md:py-20">
        <div class="mx-auto max-w-6xl px-4">

            <div class="mx-auto max-w-3xl text-center">
                <p class="text-sm font-bold uppercase tracking-wider text-green-700">
                    Tentang KOSPOINT
                </p>

                <h2 class="mt-3 text-3xl font-extrabold text-slate-900 md:text-4xl">
                    Satu Platform untuk Menemukan dan Mengelola Kos
                </h2>

                <p class="mt-5 leading-8 text-slate-600">
                    KOSPOINT merupakan platform informasi dan pengelolaan kos
                    yang membantu pencari menemukan hunian sesuai kebutuhan
                    serta membantu pemilik mengelola informasi properti.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <article class="kp-kartu p-6">
                    <div class="kp-ikon mb-5">
                        <span class="text-xl">&#8987;</span>
                    </div>

                    <h3 class="font-bold text-slate-900">
                        Pencarian Lebih Mudah
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Temukan pilihan kos berdasarkan nama, lokasi,
                        dan rentang harga.
                    </p>
                </article>

                <article class="kp-kartu p-6">
                    <div class="kp-ikon mb-5">
                        <span class="text-xl">&#9881;</span>
                    </div>

                    <h3 class="font-bold text-slate-900">
                        Pengelolaan Terarah
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Membantu pemilik mengelola informasi properti
                        dan data kamar kos.
                    </p>
                </article>

                <article class="kp-kartu p-6">
                    <div class="kp-ikon mb-5">
                        <span class="text-xl">&#10003;</span>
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
<section id="daftar-kos" class="bg-slate-50 py-14 md:py-16">
    <div class="mx-auto max-w-6xl px-4">

        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-green-700">
                {{ $pencariLogin ? 'Jelajahi Kos' : 'Jelajahi Kos' }}
            </p>

            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">
                {{ $pencariLogin ? 'Pilihan Kos untukmu' : 'Kos Terbaru' }}
            </h2>

            <p class="mt-2 text-sm text-slate-600">
                {{ $pencariLogin
                    ? 'Berikut beberapa pilihan kos yang bisa kamu jelajahi.'
                    : 'Temukan kos yang sesuai dengan kebutuhanmu.' }}
            </p>
        </div>

        @if ($kos->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-green-200 bg-white p-10 text-center">
                <div class="text-4xl">&#9881;</div>

                <h3 class="mt-3 font-bold text-slate-800">
                    Belum ada data kos
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Pilihan kos akan ditampilkan di sini setelah tersedia.
                </p>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($kos as $item)
                    <article class="kp-kartu relative flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">

                        {{-- TOMBOL PEMBUKA POPUP --}}
                        <button
                            type="button"
                            class="kos-popup-trigger absolute inset-0 z-10 cursor-pointer"
                            data-nama="{{ $item->nama_kos }}"
                            data-alamat="{{ $item->alamat }}"
                            data-jenis="{{ $item->jenis_kos }}"
                            data-harga="{{ $item->harga_mulai !== null ? 'Rp '.number_format($item->harga_mulai, 0, ',', '.') : '-' }}"
                            data-kamar="{{ $item->kamar_tersedia_count }}"
                            data-pemilik="{{ $item->pemilik->name ?? '-' }}"
                            data-detail="{{ route('detail-kos', $item->id) }}"
                            aria-label="Lihat ringkasan {{ $item->nama_kos }}">
                        </button>

                        {{-- AREA GAMBAR SEMENTARA --}}
                        <div class="relative flex h-44 items-center justify-center overflow-hidden bg-gradient-to-br from-green-100 to-emerald-50">
                            <div class="text-center">
                                <span class="text-5xl text-green-700">&#9881;</span>

                                <p class="mt-2 text-sm font-semibold text-green-800">
                                    KOSPOINT
                                </p>
                            </div>

                            <span class="absolute right-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold capitalize text-green-800 shadow-sm">
                                {{ $item->jenis_kos }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-bold text-slate-900">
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
                                       class="relative z-20 text-sm font-bold text-green-700 hover:text-green-800">
                                        Hubungi Pemilik &rarr;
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
    <section class="mx-auto max-w-6xl px-4 py-14">
        <div class="rounded-3xl bg-green-800 px-6 py-10 text-center text-white md:px-12">
            <h2 class="text-2xl font-extrabold md:text-3xl">
                Punya Properti Kos?
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-green-100">
                Daftarkan kosmu di KOSPOINT dan kelola informasi properti
                dengan lebih praktis.
            </p>

            <a href="{{ route('register', ['role' => 'pemilik']) }}"
               class="mt-6 inline-flex rounded-xl bg-white px-6 py-3 font-bold text-green-800 hover:bg-green-50">
                Daftar sebagai Pemilik
            </a>
        </div>
    </section>


{{-- POPUP RINGKASAN KOS --}}
<div id="kosPopup"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

        <div class="flex items-start justify-between gap-4">
            <div>
                <span id="popupJenis"
                      class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold capitalize text-green-800">
                </span>

                <h2 id="popupNama"
                    class="mt-3 text-xl font-bold text-slate-900">
                </h2>
            </div>

            <button type="button"
                    id="tutupPopup"
                    class="text-2xl text-slate-400 hover:text-slate-700"
                    aria-label="Tutup popup">
                &times;
            </button>
        </div>

        <p id="popupAlamat"
           class="mt-3 text-sm leading-6 text-slate-500">
        </p>

        <div class="mt-5 rounded-xl bg-green-50 p-4">
            <p class="text-xs text-slate-500">Harga mulai dari</p>
            <p id="popupHarga"
               class="mt-1 text-xl font-extrabold text-green-700">
            </p>
        </div>

        <div class="mt-4 space-y-2 text-sm text-slate-600">
            <p> <strong>Kamar tersedia:</strong> <span id="popupKamar"></span></p>
            <p> <strong>Pemilik:</strong> <span id="popupPemilik"></span></p>
        </div>

        <a id="popupDetail"
           href="#"
           class="mt-6 block rounded-xl bg-green-700 px-5 py-3 text-center font-bold text-white transition hover:bg-green-800">
            Lihat Detail Selengkapnya
        </a>

        <button type="button"
                id="batalPopup"
                class="mt-3 w-full rounded-xl border border-slate-200 px-5 py-3 font-semibold text-slate-600 hover:bg-slate-50">
            Tutup
        </button>

    </div>
</div>

{{-- JAVASCRIPT POPUP --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('kosPopup');
    const tombolKartu = document.querySelectorAll('.kos-popup-trigger');

    const tutupPopup = function () {
        popup.classList.add('hidden');
        popup.classList.remove('flex');
    };

    tombolKartu.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            document.getElementById('popupNama').textContent = tombol.dataset.nama;
            document.getElementById('popupAlamat').textContent = tombol.dataset.alamat;
            document.getElementById('popupJenis').textContent = tombol.dataset.jenis;
            document.getElementById('popupHarga').textContent = tombol.dataset.harga;
            document.getElementById('popupKamar').textContent = tombol.dataset.kamar;
            document.getElementById('popupPemilik').textContent = tombol.dataset.pemilik;
            document.getElementById('popupDetail').href = tombol.dataset.detail;

            popup.classList.remove('hidden');
            popup.classList.add('flex');
        });
    });

    document.getElementById('tutupPopup').addEventListener('click', tutupPopup);
    document.getElementById('batalPopup').addEventListener('click', tutupPopup);

    popup.addEventListener('click', function (event) {
        if (event.target === popup) {
            tutupPopup();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupPopup();
        }
    });
});
</script>
@endpush

@endguest

@endsection
