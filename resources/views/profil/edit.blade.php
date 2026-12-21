
{{-- Pencari memakai layout publik, pemilik dan admin memakai layout dasbor. --}}
@extends(auth()->user()->isPencari() ? 'layouts.app' : 'layouts.dashboard')

@section('title', 'Profil Saya - KOSPOINT')

@section('content')
@php
    $namaPeran = match ($pengguna->role) {
        'pemilik' => 'Pemilik Kos',
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
        default => 'Pencari Kos',
    };

    $pembungkus = $pengguna->isPencari()
        ? 'mx-auto max-w-5xl px-4 py-8'
        : 'mx-auto max-w-5xl';
@endphp

<div class="{{ $pembungkus }}">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Profil Saya</h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola informasi pribadi dan keamanan akun KOSPOINT.
        </p>
    </div>

    {{-- IDENTITAS PENGGUNA --}}
    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:gap-5">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-brand-100 text-2xl font-bold text-brand-800">
                {{ mb_strtoupper(mb_substr($pengguna->name, 0, 1)) }}
            </div>

            <div>
                <p class="text-xl font-bold text-slate-900">
                    {{ $pengguna->name }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $pengguna->email }}
                </p>

                <div class="mt-2">
                    <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                        {{ $namaPeran }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- FORM PROFIL DAN KEAMANAN --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PRIBADI --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-900">
                    Informasi Pribadi
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi akun kamu.
                </p>
            </div>

            <form action="{{ route('profil.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Nama lengkap
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $pengguna->name) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $pengguna->email) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nomor_hp" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Nomor HP
                    </label>
                    <input
                        type="text"
                        id="nomor_hp"
                        name="nomor_hp"
                        value="{{ old('nomor_hp', $pengguna->nomor_hp) }}"
                        placeholder="Contoh: 08xxxxxxxxxx"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                    >
                    @error('nomor_hp')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-800 sm:w-auto"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- KEAMANAN AKUN --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-900">
                    Keamanan Akun
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Ubah password untuk menjaga keamanan akun.
                </p>
            </div>

            <form action="{{ route('profil.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- PASSWORD LAMA --}}
                <div>
                    <label for="password_lama" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Password lama
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password_lama"
                            name="password_lama"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                        >

                        <button
                            type="button"
                            onclick="togglePassword('password_lama', this)"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-brand-700"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('password_lama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD BARU --}}
                <div>
                    <label for="password_baru" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Password baru
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password_baru"
                            name="password_baru"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                        >

                        <button
                            type="button"
                            onclick="togglePassword('password_baru', this)"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-brand-700"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('password_baru')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_baru_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Konfirmasi password baru
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password_baru_confirmation"
                            name="password_baru_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                        >

                        <button
                            type="button"
                            onclick="togglePassword('password_baru_confirmation', this)"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-brand-700"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-800 sm:w-auto"
                    >
                        Ubah Password
                    </button>
                </div>
            </form>
        </section>

    </div>
</div>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);
        const sedangTerlihat = input.type === 'text';

        input.type = sedangTerlihat ? 'password' : 'text';

        button.setAttribute('aria-pressed', String(!sedangTerlihat));
        button.setAttribute(
            'aria-label',
            sedangTerlihat ? 'Tampilkan password' : 'Sembunyikan password'
        );

        button.innerHTML = sedangTerlihat
            ? `<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
               </svg>`
            : `<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 3 18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A11.5 11.5 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3 3.7"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.5-.3 3.6-.8"/>
               </svg>`;
    }
</script>
@endsection