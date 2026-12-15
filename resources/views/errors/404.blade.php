
@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan — KOSPOINT')

@section('content')
<div class="mx-auto flex min-h-[65vh] max-w-lg flex-col items-center justify-center px-4 py-16 text-center">

    <div class="flex h-24 w-24 items-center justify-center rounded-3xl bg-brand-100">
        <span class="text-4xl">🔎</span>
    </div>

    <p class="mt-6 text-6xl font-extrabold tracking-tight text-brand-700">
        404
    </p>

    <h1 class="mt-3 text-2xl font-extrabold text-slate-900">
        Halaman Tidak Ditemukan
    </h1>

    <p class="mt-2 leading-6 text-slate-600">
        Maaf, halaman yang Anda cari tidak tersedia atau mungkin sudah dipindahkan.
    </p>

    <a href="{{ route('beranda') }}" class="kp-tombol mt-6">
        Kembali ke Beranda
    </a>

</div>
@endsection
