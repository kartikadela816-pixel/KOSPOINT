
@extends('layouts.dashboard')

@section('title', 'Dashboard Pemilik — KOSPOINT')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-brand-700">
                Dashboard Pemilik
            </p>

            <h1 class="mt-1 text-2xl font-bold text-slate-900">
                Selamat datang, {{ auth()->user()->name }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Pantau pengelolaan kos Anda melalui halaman ini.
            </p>
        </div>

        <a href="{{ route('pemilik.kos.index') }}"
            class="inline-flex items-center justify-center rounded-lg bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
            Kelola Kos
        </a>
    </section>

    {{-- STATISTIK --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL KOS --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Total Kos
            </p>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $totalKos }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                {{ $kosAktif }} kos aktif
            </p>
        </div>

        {{-- TOTAL KAMAR --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Total Kamar
            </p>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $totalKamar }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Seluruh kamar
            </p>
        </div>

        {{-- KAMAR TERSEDIA --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Kamar Tersedia
            </p>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $perStatus['tersedia'] ?? 0 }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Siap disewakan
            </p>
        </div>

        {{-- KAMAR TERISI --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Kamar Terisi
            </p>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $perStatus['terisi'] ?? 0 }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Sedang ditempati
            </p>
        </div>

    </section>

    {{-- DAFTAR KOS --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Kos Saya
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Daftar kos yang sedang Anda kelola.
                </p>
            </div>

            <a href="{{ route('pemilik.kos.index') }}"
                class="text-sm font-semibold text-brand-700 transition hover:text-brand-800">
                Lihat semua
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        @forelse ($kosTerbaru as $kos)
            <a href="{{ route('pemilik.kos.show', $kos->id) }}"
                class="flex flex-col gap-3 border-b border-slate-100 py-4 last:border-0 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between sm:px-3">

                <div>
                    <h3 class="font-semibold text-slate-900">
                        {{ $kos->nama_kos }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Kos {{ $kos->jenis_kos }}
                    </p>
                </div>

                <div class="flex items-center gap-5">
                    <div>
                        <p class="text-xs text-slate-500">
                            Jumlah kamar
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $kos->kamar_count }} kamar
                        </p>
                    </div>

                    @include('partials.status', ['nilai' => $kos->status_kos])

                    <i class="fa-solid fa-chevron-right text-xs text-slate-400"></i>
                </div>
            </a>
        @empty
            <div class="py-10 text-center">
                <p class="font-semibold text-slate-800">
                    Belum ada kos
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Anda belum memiliki data kos.
                </p>

                <a href="{{ route('pemilik.kos.index') }}"
                    class="mt-3 inline-block text-sm font-semibold text-brand-700 hover:underline">
                    Tambah Kos
                </a>
            </div>
        @endforelse

    </section>

    {{-- STATUS KAMAR --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-slate-900">
                Status Kamar
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Ringkasan kondisi kamar di seluruh kos Anda.
            </p>
        </div>

        @php
            $statusKamar = [
                'tersedia' => ['Tersedia', 'bg-emerald-500'],
                'terisi' => ['Terisi', 'bg-brand-700'],
                'dipesan' => ['Dipesan', 'bg-amber-500'],
                'nonaktif' => ['Nonaktif', 'bg-slate-400'],
            ];
        @endphp

        <div class="space-y-5">

            @foreach ($statusKamar as $key => $item)

                @php
                    $jumlah = (int) ($perStatus[$key] ?? 0);

                    $persentase = $totalKamar > 0
                        ? ($jumlah / $totalKamar) * 100
                        : 0;
                @endphp

                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-slate-700">
                            {{ $item[0] }}
                        </span>

                        <span class="font-semibold text-slate-900">
                            {{ $jumlah }} kamar
                        </span>
                    </div>

                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div
                            class="{{ $item[1] }} h-full rounded-full"
                            style="width: {{ $persentase }}%">
                        </div>
                    </div>
                </div>

            @endforeach

        </div>
    </section>

</div>
@endsection
