{{-- Pencari memakai layout publik, pemilik dan admin memakai layout dasbor. --}}
@extends('layouts.dashboard')

@section('title', 'Profil — KOSPOINT')

@section('content')
@php
    $namaPeran = match ($pengguna->role) {
        'pemilik' => 'Pemilik Kos',
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
        default => 'Pencari Kos',
    };
    $pembungkus = $pengguna->isPencari() ? 'mx-auto max-w-3xl px-4 py-8' : '';
@endphp

<div class="{{ $pembungkus }}">
    @if ($pengguna->isPencari())
        @include('partials.flash')
    @endif

    <x-halaman-judul judul="Profil Saya" sub="Kelola data diri dan keamanan akun." />

    <div class="max-w-3xl space-y-4">
        <section class="kp-kartu flex items-center gap-4 p-5">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-700 text-xl font-extrabold text-white" aria-hidden="true">{{ mb_strtoupper(mb_substr($pengguna->name, 0, 1)) }}</span>
            <div class="min-w-0">
                <p class="truncate text-lg font-extrabold text-slate-900">{{ $pengguna->name }}</p>
                <p class="mt-0.5 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                    {{ $namaPeran }} @include('partials.status', ['nilai' => $pengguna->status_akun])
                </p>
            </div>
        </section>

        <form action="{{ route('profil.update') }}" method="POST" class="kp-kartu p-5">
            @csrf
            @method('PUT')
            <h2 class="mb-4 font-bold text-slate-900">Data diri</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="name" label="Nama" required :value="$pengguna->name" class="sm:col-span-2" />
                <x-field name="email" label="Email" type="email" required :value="$pengguna->email" />
                <x-field name="nomor_hp" label="Nomor HP" type="tel" :value="$pengguna->nomor_hp" />
            </div>
            <div class="mt-5 flex justify-end"><button class="kp-tombol">Simpan Profil</button></div>
        </form>


<form action="{{ route('profil.password') }}" method="POST" class="kp-kartu p-5">
    @csrf
    @method('PUT')

    <h2 class="mb-4 font-bold text-slate-900">Ganti password</h2>

    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ([
            'current_password' => [
                'label' => 'Password saat ini',
                'autocomplete' => 'current-password',
                'hint' => null,
            ],
            'password' => [
                'label' => 'Password baru',
                'autocomplete' => 'new-password',
                'hint' => 'Minimal 6 karakter.',
            ],
            'password_confirmation' => [
                'label' => 'Konfirmasi password baru',
                'autocomplete' => 'new-password',
                'hint' => null,
            ],
        ] as $field => $config)
            <div class="{{ $field === 'current_password' ? 'sm:col-span-2' : '' }}">
                <label for="{{ $field }}" class="kp-label">
                    {{ $config['label'] }} <span class="text-red-500">*</span>
                </label>

                <div class="relative">
                    <input
                        id="{{ $field }}"
                        name="{{ $field }}"
                        type="password"
                        required
                        autocomplete="{{ $config['autocomplete'] }}"
                        class="kp-input pr-12 @error($field, 'password') border-red-400 @enderror"
                    >

                    <button
                        type="button"
                        onclick="togglePassword('{{ $field }}', this)"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-brand-700"
                        aria-label="Tampilkan password"
                        title="Tampilkan password"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                @if ($config['hint'])
                    <p class="mt-1 text-xs text-slate-500">{{ $config['hint'] }}</p>
                @endif

                @error($field, 'password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>

    <div class="mt-5 flex justify-end">
        <button type="submit" class="kp-tombol">Ganti Password</button>
    </div>
</form>

@if ($pengguna->isPencari())
    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5">
        <h2 class="font-bold text-red-800">Nonaktifkan Akun</h2>

        <p class="mt-2 text-sm text-red-700">
            Akun kamu akan dinonaktifkan dan tidak bisa digunakan untuk login.
            Riwayat booking, sewa, dan pembayaran tetap tersimpan.
            Pastikan semua tanggungan sudah diselesaikan.
        </p>

        @error('nonaktifkan_akun')
            <div class="mt-3 rounded-lg bg-white p-3 text-sm text-red-700">
                {{ $message }}
            </div>
        @enderror
       
        <form
            action="{{ route('profil.nonaktifkan-akun') }}"
            method="POST"
            class="mt-4"
        >
            @csrf

            <label for="current_password_nonaktif"
                class="mb-2 block text-sm font-semibold text-slate-700">
                Masukkan password saat ini
            </label>

            <input
                type="password"
                id="current_password_nonaktif"
                name="current_password"
                required
                autocomplete="current-password"
                class="kp-input w-full"
                placeholder="Password saat ini"
            >

            @error('current_password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button
                type="button"
                id="bukaModalNonaktif"
                class="mt-4 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
            >
                Nonaktifkan Akun Saya
            </button>

            <!-- POP-UP KONFIRMASI -->
            <div
                id="modalNonaktif"
                class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 p-4"
                aria-hidden="true"
            >
                <div
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="judulModalNonaktif"
                    class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"
                >
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-3xl text-red-600">
                        !
                    </div>

                    <h2
                        id="judulModalNonaktif"
                        class="mt-4 text-center text-xl font-bold text-slate-800"
                    >
                        Nonaktifkan Akun?
                    </h2>

                    <p class="mt-3 text-center text-sm leading-6 text-slate-600">
                        Apakah kamu yakin ingin menonaktifkan akun KOSPOINT?
                        Kamu tidak dapat login kembali selama akun berstatus nonaktif.
                        Riwayat transaksi tetap tersimpan.
                    </p>

                    <div class="mt-6 flex justify-center gap-3">
                        <button
                            type="button"
                            id="tutupModalNonaktif"
                            class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                        >
                            Ya, Nonaktifkan Akun
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endif

<script>
     // Pop-up konfirmasi nonaktifkan akun
    const modalNonaktif = document.getElementById('modalNonaktif');
    const bukaModalNonaktif = document.getElementById('bukaModalNonaktif');
    const tutupModalNonaktif = document.getElementById('tutupModalNonaktif');

    bukaModalNonaktif?.addEventListener('click', function () {
        modalNonaktif.classList.remove('hidden');
        modalNonaktif.classList.add('flex');
        modalNonaktif.setAttribute('aria-hidden', 'false');
    });

    tutupModalNonaktif?.addEventListener('click', function () {
        modalNonaktif.classList.add('hidden');
        modalNonaktif.classList.remove('flex');
        modalNonaktif.setAttribute('aria-hidden', 'true');
    });
    
    // Fungsi tampil/sembunyikan password
    function togglePassword(id, button) {
        const input = document.getElementById(id);
        const tampil = input.type === 'password';

        input.type = tampil ? 'text' : 'password';
        button.setAttribute(
            'aria-label',
            tampil ? 'Sembunyikan password' : 'Tampilkan password'
        );
        button.setAttribute(
            'title',
            tampil ? 'Sembunyikan password' : 'Tampilkan password'
        );
    }
</script>

    </div>
</div>
@endsection
