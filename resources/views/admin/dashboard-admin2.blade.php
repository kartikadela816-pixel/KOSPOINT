
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin 2 - KOSPOINT')

@section('content')
<div class="w-full space-y-5">

{{-- HEADER --}}
<section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm font-semibold text-brand-700">
            Portal Admin
        </p>

        <h1 class="mt-1 text-2xl font-bold text-slate-900">
            Selamat datang, {{ auth()->user()->name }}
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Pantau aktivitas booking, penyewaan, pembayaran, laporan, dan ulasan di KOSPOINT.
        </p>
    </div>
</section>



    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="kp-kartu p-5">
            <p class="text-sm text-gray-500">Total Booking</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ $totalBooking }}</p>
            <p class="mt-1 text-sm text-amber-600">{{ $bookingMenunggu }} menunggu</p>
        </div>

        <div class="kp-kartu p-5">
            <p class="text-sm text-gray-500">Total Penyewaan</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ $totalRental }}</p>
            <p class="mt-1 text-sm text-green-600">{{ $sewaAktif }} penyewaan aktif</p>
        </div>

        <div class="kp-kartu p-5">
            <p class="text-sm text-gray-500">Total Pembayaran</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ $totalPembayaran }}</p>
            <p class="mt-1 text-sm text-amber-600">{{ $pembayaranMenunggu }} menunggu</p>
        </div>

        <div class="kp-kartu p-5">
            <p class="text-sm text-gray-500">Total Laporan</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ $totalLaporan }}</p>
            <p class="mt-1 text-sm text-amber-600">{{ $laporanMenunggu }} belum ditangani</p>
        </div>
    </div>

    {{-- BOOKING DAN PENYEWAAN --}}
<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        <div class="kp-kartu p-5">
            <div class="mb-4">
                <h2 class="font-semibold text-gray-800">Booking Terbaru</h2>
                <p class="mt-1 text-sm text-gray-500">Aktivitas booking dari pengguna.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b text-gray-500">
                        <tr>
                            <th class="py-3 pr-4">Pencari</th>
                            <th class="py-3 pr-4">Kos</th>
                            <th class="py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($bookingTerbaru as $booking)
                            <tr>
                                <td class="py-3 pr-4">{{ $booking->pencari->name ?? '-' }}</td>
                                <td class="py-3 pr-4">{{ $booking->kamar->kos->nama_kos ?? '-' }}</td>
                                <td class="py-3">{{ $booking->created_at?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-gray-500">
                                    Belum ada booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="kp-kartu p-5">
            <div class="mb-4">
                <h2 class="font-semibold text-gray-800">Penyewaan Terbaru</h2>
                <p class="mt-1 text-sm text-gray-500">Data penyewaan kamar kos.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b text-gray-500">
                        <tr>
                            <th class="py-3 pr-4">Penyewa</th>
                            <th class="py-3 pr-4">Kos</th>
                            <th class="py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($rentalTerbaru as $rental)
                            <tr>
                                <td class="py-3 pr-4">{{ $rental->pencari->name ?? '-' }}</td>
                                <td class="py-3 pr-4">{{ $rental->kamar->kos->nama_kos ?? '-' }}</td>
                                <td class="py-3">{{ $rental->created_at?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-gray-500">
                                    Belum ada penyewaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- PEMBAYARAN --}}
    <div class="kp-kartu p-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-gray-800">Pembayaran Terbaru</h2>
                <p class="mt-1 text-sm text-gray-500">Riwayat pembayaran pengguna.</p>
            </div>
            <a href="{{ route('admin.payments.index') }}"
               class="text-sm font-medium text-green-700 hover:underline">
                Lihat semua
            </a>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-gray-500">
                    <tr>
                        <th class="py-3 pr-4">Penyewa</th>
                        <th class="py-3 pr-4">Total Pembayaran</th>
                        <th class="py-3 pr-4">Tanggal Bayar</th>
                        <th class="py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($pembayaranTerbaru as $pembayaran)
                        <tr>
                            <td class="py-3 pr-4">{{ $pembayaran->pencari->name ?? '-' }}</td>
                            <td class="py-3 pr-4">
                                Rp{{ number_format((float) $pembayaran->total_pembayaran, 0, ',', '.') }}
                            </td>
                            <td class="py-3 pr-4">
                                {{ $pembayaran->tanggal_bayar?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="py-3">
                                <span class="kp-lencana">
                                    {{ ucfirst($pembayaran->status_pembayaran) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">
                                Belum ada pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- LAPORAN DAN ULASAN --}}
<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        <div class="kp-kartu p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-gray-800">Laporan Terbaru</h2>
                    <p class="mt-1 text-sm text-gray-500">Laporan dari pengguna.</p>
                </div>
                <a href="{{ route('admin.reports.index') }}"
                   class="text-sm font-medium text-green-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse ($laporanTerbaru as $laporan)
                    <div class="border-b border-gray-100 pb-3 last:border-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-medium text-gray-800">
                                {{ $laporan->jenis_laporan }}
                            </p>
                            <span class="kp-lencana">
                                {{ ucfirst($laporan->status_laporan) }}
                            </span>
                        </div>
<p class="mt-1 text-sm text-gray-500">
    {{ $laporan->pelapor->name ?? '-' }}
    &middot;
    {{ $laporan->kos->nama_kos ?? '-' }}
</p>

                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-gray-500">
                        Belum ada laporan.
                    </p>
                @endforelse
            </div>
        </div>

        <div class="kp-kartu p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-gray-800">Ulasan Terbaru</h2>
                    <p class="mt-1 text-sm text-gray-500">Penilaian dari penyewa.</p>
                </div>
                <a href="{{ route('admin.reviews.index') }}"
                   class="text-sm font-medium text-green-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse ($ulasanTerbaru as $ulasan)
                    <div class="border-b border-gray-100 pb-3 last:border-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-medium text-gray-800">
                                Rating {{ $ulasan->rating }}/5
                            </p>
                            <span class="kp-lencana">
                                {{ ucfirst($ulasan->status_ulasan) }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ $ulasan->ulasan ?: 'Tidak ada komentar.' }}
                        </p>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-gray-500">
                        Belum ada ulasan.
                    </p>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection


