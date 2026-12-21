
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - KOSPOINT')

@section('content')
<div class="space-y-5">

{{-- HEADER --}}
<section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm font-semibold text-brand-700">
            Panel Admin
        </p>

        <h1 class="mt-1 text-2xl font-bold text-slate-900">
            Selamat datang, {{ auth()->user()->name }}
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Kelola dan pantau seluruh data KOSPOINT melalui halaman ini.
        </p>
    </div>
</section>

    {{-- RINGKASAN --}}
    <section>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

            <div class="kp-kartu p-5">
                <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">
                    {{ number_format($totalPengguna, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh akun terdaftar</p>
            </div>

            <div class="kp-kartu p-5">
                <p class="text-sm font-medium text-slate-500">Total Kos</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">
                    {{ number_format($totalKos, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh data kos</p>
            </div>

            <div class="kp-kartu p-5">
                <p class="text-sm font-medium text-slate-500">Total Kamar</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">
                    {{ number_format($totalKamar, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh kamar terdaftar</p>
            </div>

        </div>
    </section>

    {{-- PENGGUNA TERBARU --}}
    <section class="kp-kartu p-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900">Pengguna Terbaru</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Akun yang terakhir terdaftar
                </p>
            </div>

            <a href="{{ route('admin.pengguna.index') }}"
               class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                Lihat semua
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($penggunaTerbaru as $u)
                <div class="flex items-center justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">
                            {{ $u->name }}
                        </p>
                        <p class="truncate text-xs text-slate-500">
                            {{ $u->email }}
                        </p>
                    </div>

                    <div class="shrink-0 text-right">
                        @include('partials.status', ['nilai' => $u->role])
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $u->status_akun }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">
                    Belum ada pengguna.
                </p>
            @endforelse
        </div>
    </section>

    {{-- KOS TERBARU --}}
    <section class="kp-kartu p-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900">Kos Terbaru</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Data kos yang terakhir ditambahkan
                </p>
            </div>

            <a href="{{ route('admin.kos.index') }}"
               class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                Lihat semua
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($kosTerbaru as $kos)
                <div class="flex items-center justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <a href="{{ route('admin.kos.show', $kos->id) }}"
                           class="block truncate text-sm font-semibold text-slate-900 hover:text-brand-700">
                            {{ $kos->nama_kos }}
                        </a>

                        <p class="mt-1 truncate text-xs text-slate-500">
                            Pemilik: {{ $kos->pemilik?->name ?? '-' }}
                            · {{ $kos->kamar_count }} kamar
                        </p>
                    </div>

                    <div class="shrink-0">
                        @include('partials.status', ['nilai' => $kos->status_kos])
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">
                    Belum ada data kos.
                </p>
            @endforelse
        </div>
    </section>

</div>
@endsection