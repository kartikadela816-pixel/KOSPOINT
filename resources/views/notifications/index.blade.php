
@extends('layouts.app')

@section('title', 'Notifikasi - KOSPOINT')

@section('content')
<section class="min-h-screen bg-slate-50 py-10">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-sm font-semibold uppercase tracking-wider text-green-700">
                    Pusat Informasi
                </span>
                <h1 class="mt-2 text-3xl font-extrabold text-slate-900">
                    Notifikasi
                </h1>
                <p class="mt-2 text-sm text-slate-600">
                    Lihat informasi terbaru mengenai aktivitas akun KOSPOINT.
                </p>
            </div>

            <a href="{{ url('/dashboard') }}"
               class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                Kembali ke Dashboard
            </a>
        </div>

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Ringkasan notifikasi --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <p class="font-bold text-slate-800">
                    {{ $jumlahBelumDibaca }} Notifikasi Belum Dibaca
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Pastikan kamu tidak melewatkan informasi penting.
                </p>
            </div>

            @if ($jumlahBelumDibaca > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="rounded-xl bg-green-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        {{-- Daftar notifikasi --}}
        <div class="space-y-4">
            @forelse ($notifications as $notification)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md
                    {{ !$notification->dibaca ? 'border-l-4 border-l-green-600 bg-green-50/30' : '' }}">

                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                @if (!$notification->dibaca)
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800">
                                        Belum Dibaca
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                                        Sudah Dibaca
                                    </span>
                                @endif

                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                    {{ ucfirst($notification->tipe ?? 'Informasi') }}
                                </span>
                            </div>

                            <h2 class="text-lg font-bold text-slate-900">
                                {{ $notification->judul }}
                            </h2>

                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                {{ $notification->pesan }}
                            </p>

                            <p class="mt-4 text-xs text-slate-400">
                                {{ $notification->created_at?->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>

                        @if (!$notification->dibaca)
                            <form action="{{ route('notifications.read', $notification->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="w-full rounded-xl border border-green-200 bg-green-50 px-4 py-2.5 text-sm font-semibold text-green-800 transition hover:bg-green-100 sm:w-auto">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-3xl">
                        <span aria-hidden="true">🔔</span>
                    </div>

                    <h2 class="text-lg font-bold text-slate-800">
                        Belum Ada Notifikasi
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Notifikasi aktivitas akunmu akan muncul di halaman ini.
                    </p>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
