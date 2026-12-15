
@extends('layouts.app')

@section('title', 'Tentang KOSPOINT')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-green-50">
    <div class="mx-auto max-w-6xl px-4 py-16 md:py-24">
        <div class="max-w-3xl">
            <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
                Tentang Kami
            </span>

            <h1 class="mt-5 text-4xl font-extrabold leading-tight text-slate-900 md:text-5xl">
                Mengenal <span class="text-green-700">KOSPOINT</span>
            </h1>

            <p class="mt-6 text-lg leading-8 text-slate-600">
                KOSPOINT merupakan platform informasi kos berbasis lokasi
                yang membantu pencari menemukan hunian sesuai kebutuhan
                sekaligus membantu pemilik memperkenalkan dan mengelola kos.
            </p>
        </div>
    </div>
</section>

<section class="bg-white py-16">
    <div class="mx-auto max-w-6xl px-4">
        <div class="grid gap-10 md:grid-cols-2">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-green-700">
                    Mengapa KOSPOINT?
                </p>

                <h2 class="mt-3 text-3xl font-extrabold text-slate-900">
                    Mencari dan Mengelola Kos Jadi Lebih Mudah
                </h2>

                <p class="mt-5 leading-8 text-slate-600">
                    Mencari tempat tinggal membutuhkan informasi yang jelas,
                    mulai dari lokasi, harga, jenis kos, hingga ketersediaan kamar.
                    KOSPOINT hadir untuk membantu pengguna mendapatkan informasi
                    tersebut dalam satu platform.
                </p>
            </div>

            <div class="rounded-3xl bg-green-50 p-8">
                <h3 class="text-xl font-extrabold text-slate-900">
                    Tujuan KOSPOINT
                </h3>

                <p class="mt-4 leading-7 text-slate-600">
                    Menyediakan platform yang memudahkan pencari kos memperoleh
                    informasi hunian dan membantu pemilik mengelola informasi
                    properti secara lebih terarah.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-16">
    <div class="mx-auto max-w-6xl px-4">
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-wider text-green-700">
                Layanan Kami
            </p>

            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">
                Apa yang Bisa Dilakukan di KOSPOINT?
            </h2>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <article class="kp-kartu p-6">
                <div class="kp-ikon mb-5">⌕</div>
                <h3 class="font-bold text-slate-900">Mencari Kos</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Cari pilihan kos berdasarkan nama, lokasi, dan rentang harga.
                </p>
            </article>

            <article class="kp-kartu p-6">
                <div class="kp-ikon mb-5">⌂</div>
                <h3 class="font-bold text-slate-900">Mengelola Kos</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Pemilik dapat mengelola informasi kos dan kamar melalui dashboard.
                </p>
            </article>

            <article class="kp-kartu p-6">
                <div class="kp-ikon mb-5">✓</div>
                <h3 class="font-bold text-slate-900">Informasi Terarah</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Informasi harga, lokasi, dan ketersediaan kamar disajikan
                    agar mudah dipahami.
                </p>
            </article>
        </div>
    </div>
</section>

<section class="bg-white py-16">
    <div class="mx-auto max-w-6xl px-4 text-center">
        <h2 class="text-3xl font-extrabold text-slate-900">
            Temukan Kos yang Tepat Bersama KOSPOINT
        </h2>

        <p class="mx-auto mt-4 max-w-xl leading-7 text-slate-600">
            Mulai pencarianmu dan temukan informasi hunian
            yang sesuai dengan kebutuhanmu.
        </p>

        <a href="{{ route('cari-kos') }}"
           class="kp-tombol mt-7 inline-flex px-6 py-3">
            Mulai Cari Kos
        </a>
    </div>
</section>
@endsection
