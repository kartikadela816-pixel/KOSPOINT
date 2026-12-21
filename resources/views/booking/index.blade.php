@extends('layouts.app')

@section('title', 'Booking Saya - KOSPOINT')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    <div class="mb-8">
        <p class="text-sm font-semibold text-brand-700">AKTIVITAS SAYA</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Booking Saya</h1>
        <p class="mt-2 text-sm text-slate-500">
            Pantau status pengajuan booking dan informasi kamar kos kamu.
        </p>
    </div>

    @forelse($bookings as $b)
        <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Kamar {{ $b->kamar->nomor_kamar ?? '-' }}

                        @if($b->kamar?->nama_kamar)
                            ({{ $b->kamar->nama_kamar }})
                        @endif
                    </h2>

                    <div class="mt-3 space-y-2 text-sm text-slate-600">
                        <p>
                            <span class="font-semibold text-slate-700">
                                Tanggal masuk:
                            </span>
                            {{ $b->tanggal_masuk_rencana->format('d M Y') }}
                        </p>

                        <p>
                            <span class="font-semibold text-slate-700">
                                Lama sewa:
                            </span>
                            {{ $b->lama_sewa_bulan }} bulan
                        </p>

                        @if($b->catatan_pencari)
                            <p>
                                <span class="font-semibold text-slate-700">
                                    Catatan kamu:
                                </span>
                                {{ $b->catatan_pencari }}
                            </p>
                        @endif

                        @if($b->catatan_pemilik)
                            <p>
                                <span class="font-semibold text-slate-700">
                                    Catatan pemilik:
                                </span>
                                {{ $b->catatan_pemilik }}
                            </p>
                        @endif
                    </div>
                </div>

                @php
                    $warna = [
                        'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        'diterima' => 'bg-brand-50 text-brand-800 ring-brand-200',
                        'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
                        'dibatalkan' => 'bg-slate-100 text-slate-600 ring-slate-200',
                    ][$b->status_booking] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
                @endphp

                <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-semibold ring-1 {{ $warna }}">
                    {{ ucfirst($b->status_booking) }}
                </span>
            </div>

            <div class="mt-5 flex flex-wrap gap-3 border-t border-slate-100 pt-4">

                {{-- Batalkan booking yang masih menunggu --}}
                @if($b->status_booking === 'menunggu')
                    <form
                        action="{{ route('booking.batal', $b) }}"
                        method="POST"
                        onsubmit="return confirm('Batalkan booking ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50"
                        >
                            Batalkan Booking
                        </button>
                    </form>
                @endif

                {{-- Pembayaran booking yang sudah diterima --}}
                @if($b->status_booking === 'diterima' && !$b->rental)
                    @php
                        $pembayaranBooking = \App\Models\Payment::where('id_booking', $b->id)
                            ->where('jenis_pembayaran', 'booking')
                            ->latest()
                            ->first();
                    @endphp

                    @if(!$pembayaranBooking || $pembayaranBooking->status_pembayaran === 'ditolak')
                        <a
                            href="{{ route('booking.payment.create', $b) }}"
                            class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
                        >
                            Bayar Booking
                        </a>

                    @elseif($pembayaranBooking->status_pembayaran === 'menunggu')
                        <span class="inline-flex items-center rounded-xl bg-amber-50 px-4 py-2 text-sm font-medium text-amber-700 ring-1 ring-amber-200">
                            Menunggu Verifikasi Pembayaran
                        </span>

                    @elseif($pembayaranBooking->status_pembayaran === 'berhasil')
                        <span class="inline-flex items-center rounded-xl bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
                            Pembayaran Berhasil
                        </span>
                    @endif
                @endif

                {{-- Detail sewa jika rental sudah terbentuk --}}
                @if($b->rental)
                    <a
                        href="{{ route('rental.show', $b->rental) }}"
                        class="rounded-xl bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800"
                    >
                        Lihat Detail Sewa
                    </a>
                @endif

            </div>
        </div>

    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <h2 class="text-lg font-bold text-slate-800">
                Belum Ada Booking
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Booking kos yang kamu ajukan akan muncul di halaman ini.
            </p>

            <a
                href="{{ route('cari-kos') }}"
                class="mt-5 inline-flex rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-800"
            >
                Cari Kos
            </a>
        </div>
    @endforelse

</div>
@endsection
