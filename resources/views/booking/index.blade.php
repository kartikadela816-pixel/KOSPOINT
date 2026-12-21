
@extends('layouts.app')

@section('title', 'Booking Saya - KOSPOINT')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">

    <x-halaman-judul
        judul="Booking Saya"
        sub="Pantau status pengajuan booking kamar kos dan informasi dari pemilik."
    />

    @forelse ($bookings as $b)
        @php
            $status = [
                'menunggu' => [
                    'label' => 'Menunggu Persetujuan',
                    'warna' => 'bg-amber-50 text-amber-700 ring-amber-200',
                ],
                'diterima' => [
                    'label' => 'Diterima',
                    'warna' => 'bg-brand-50 text-brand-800 ring-brand-200',
                ],
                'ditolak' => [
                    'label' => 'Ditolak',
                    'warna' => 'bg-red-50 text-red-700 ring-red-200',
                ],
                'dibatalkan' => [
                    'label' => 'Dibatalkan',
                    'warna' => 'bg-slate-100 text-slate-600 ring-slate-200',
                ],
            ][$b->status_booking] ?? [
                'label' => ucfirst($b->status_booking),
                'warna' => 'bg-slate-100 text-slate-600 ring-slate-200',
            ];
        @endphp

        <article class="kp-kartu mb-4 p-5 sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">
                        Informasi Booking
                    </p>

                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">
                        Kamar {{ $b->kamar->nomor_kamar ?? '-' }}

                        @if ($b->kamar?->nama_kamar)
                            <span class="font-semibold text-slate-600">
                                ({{ $b->kamar->nama_kamar }})
                            </span>
                        @endif
                    </h2>

                    <div class="mt-3 grid gap-2 text-sm text-slate-600 sm:grid-cols-2">
                        <p>
                            <span class="font-semibold text-slate-800">
                                Rencana masuk:
                            </span>
                            {{ $b->tanggal_masuk_rencana->format('d M Y') }}
                        </p>

                        <p>
                            <span class="font-semibold text-slate-800">
                                Lama sewa:
                            </span>
                            {{ $b->lama_sewa_bulan }} bulan
                        </p>
                    </div>
                </div>

                <span class="inline-flex w-fit items-center rounded-full px-3 py-1.5 text-xs font-bold ring-1 {{ $status['warna'] }}">
                    {{ $status['label'] }}
                </span>
            </div>

            {{-- CATATAN BOOKING --}}
            @if ($b->catatan_pencari || $b->catatan_pemilik)
                <div class="mt-5 space-y-3 border-t border-slate-100 pt-4">

                    @if ($b->catatan_pencari)
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">
                                Catatan kamu
                            </p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ $b->catatan_pencari }}
                            </p>
                        </div>
                    @endif

                    @if ($b->catatan_pemilik)
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">
                                Tanggapan pemilik
                            </p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ $b->catatan_pemilik }}
                            </p>
                        </div>
                    @endif

                </div>
            @endif

            {{-- TOMBOL DAN INFORMASI PEMBAYARAN --}}
            <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-4">

                {{-- Batalkan booking yang masih menunggu --}}
                @if ($b->status_booking === 'menunggu')
                    <form
                        action="{{ route('booking.batal', $b) }}"
                        method="POST"
                        onsubmit="return confirm('Batalkan booking ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-xl bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100"
                        >
                            Batalkan Booking
                        </button>
                    </form>
                @endif

                {{-- Pembayaran booking yang sudah diterima --}}
                @if ($b->status_booking === 'diterima' && !$b->rental)
                    @php
                        $pembayaranBooking = \App\Models\Payment::where('id_booking', $b->id)
                            ->where('jenis_pembayaran', 'booking')
                            ->latest()
                            ->first();
                    @endphp

                    @if (!$pembayaranBooking || $pembayaranBooking->status_pembayaran === 'ditolak')
                        <a
                            href="{{ route('booking.payment.create', $b) }}"
                            class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                        >
                            Bayar Booking
                        </a>

                    @elseif ($pembayaranBooking->status_pembayaran === 'menunggu')
                        <span class="inline-flex items-center rounded-xl bg-amber-50 px-4 py-2.5 text-sm font-medium text-amber-700 ring-1 ring-amber-200">
                            Menunggu Verifikasi Pembayaran
                        </span>

                    @elseif ($pembayaranBooking->status_pembayaran === 'berhasil')
                        <span class="inline-flex items-center rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
                            Pembayaran Berhasil
                        </span>
                    @endif
                @endif

                {{-- Detail sewa jika rental sudah terbentuk --}}
                @if ($b->rental)
                    <a
                        href="{{ route('rental.show', $b->rental) }}"
                        class="kp-tombol"
                    >
                        Lihat Detail Sewa
                    </a>
                @endif

            </div>
        </article>

    @empty
        <div class="kp-kartu px-5 py-12 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-2xl text-brand-700">
                ♥
            </div>

            <h2 class="mt-4 text-lg font-bold text-slate-900">
                Belum Ada Booking
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Booking kos yang kamu ajukan akan muncul di halaman ini.
            </p>

            <a
                href="{{ route('cari-kos') }}"
                class="kp-tombol mt-5"
            >
                Cari Kos
            </a>
        </div>
    @endforelse

</div>
@endsection