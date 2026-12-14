@extends('layouts.app')

@section('polos', 'ya')

@section('title', 'Akun Tidak Aktif - KOSPOINT')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top,#e6f6ec,#f8f9ff_55%)] px-4 py-10">
    <div class="kp-kartu w-full max-w-md p-6 text-center shadow-xl shadow-brand-700/5 md:p-8">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-9 w-9">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 2.7 17.5A2 2 0 0 0 4.43 20.5h15.14a2 2 0 0 0 1.73-3L13.73 3.86a2 2 0 0 0-3.46 0Z"/>
            </svg>
        </div>

        <h1 class="mt-5 text-2xl font-extrabold text-slate-900">
            Akun Tidak Aktif
        </h1>

        <p class="mt-3 text-sm leading-6 text-slate-600">
            Maaf, akun KOSPOINT Anda sedang dinonaktifkan sehingga belum bisa digunakan untuk mengakses aplikasi.
        </p>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            Jika merasa ada kekeliruan atau ingin meminta pengaktifan kembali akun, silakan hubungi Admin KOSPOINT.
        </p>

        <a href="https://wa.me/6285238974658?text={{ urlencode('Halo Admin KOSPOINT, akun saya dinonaktifkan. Saya ingin meminta bantuan untuk pemeriksaan dan pengaktifan kembali akun.') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="kp-tombol mt-6 flex w-full items-center justify-center gap-2">
            <span>Hubungi Admin via WhatsApp</span>
        </a>

        <a href="{{ route('login') }}"
           class="mt-3 flex w-full items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-800">
            Kembali ke Login
        </a>

        <p class="mt-5 text-xs text-slate-400">
            KOSPOINT - Temukan hunian, kelola kos dengan mudah.
        </p>
    </div>
</div>
@endsection
