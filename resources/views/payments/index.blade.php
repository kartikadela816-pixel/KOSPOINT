
@extends('layouts.dashboard')

@section('title', 'Pembayaran Saya')

@section('content')
<div class="space-y-6">

    {{-- Judul halaman --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Pembayaran Saya</h1>
        <p class="mt-1 text-sm text-gray-500">
            Pantau tagihan sewa, status pembayaran, dan riwayat transaksi kamu.
        </p>
    </div>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan pembayaran --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-xl border border-orange-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Belum Lunas</p>
            <h2 class="mt-2 text-2xl font-bold text-orange-600">
                Rp{{ number_format((float) $totalBelumLunas, 0, ',', '.') }}
            </h2>
            <p class="mt-1 text-xs text-gray-400">
                Tagihan yang belum dibayar atau ditolak
            </p>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Menunggu Verifikasi</p>
            <h2 class="mt-2 text-2xl font-bold text-blue-600">
                Rp{{ number_format((float) $totalMenunggu, 0, ',', '.') }}
            </h2>
            <p class="mt-1 text-xs text-gray-400">
                Pembayaran menunggu pemeriksaan admin
            </p>
        </div>

        <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Sudah Lunas</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">
                Rp{{ number_format((float) $totalLunas, 0, ',', '.') }}
            </h2>
            <p class="mt-1 text-xs text-gray-400">
                Total pembayaran yang sudah diverifikasi
            </p>
        </div>

    </div>

    {{-- Daftar tagihan belum lunas --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="text-lg font-bold text-gray-800">Tagihan Belum Lunas</h2>
            <p class="mt-1 text-sm text-gray-500">
                Tagihan sewa yang sudah memasuki tanggal jatuh tempo.
            </p>
        </div>

        @if (count($tagihanBelumLunas) > 0)
            <div class="divide-y divide-gray-100">

                @foreach ($tagihanBelumLunas as $tagihan)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <p class="font-semibold text-gray-800">
                                Tagihan Sewa #{{ $tagihan['id_sewa'] }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Periode:
                                {{ \Carbon\Carbon::parse($tagihan['tanggal'])->translatedFormat('d F Y') }}
                            </p>

                            <p class="mt-2 text-lg font-bold text-gray-800">
                                Rp{{ number_format((float) $tagihan['nominal'], 0, ',', '.') }}
                            </p>

                            @if ($tagihan['status'] === 'ditolak')
                                <span class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Pembayaran Ditolak
                                </span>

                                @if (!empty($tagihan['catatan']))
                                    <p class="mt-2 text-sm text-red-600">
                                        Catatan: {{ $tagihan['catatan'] }}
                                    </p>
                                @endif
                            @else
                                <span class="mt-2 inline-flex rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Belum Dibayar
                                </span>
                            @endif
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('payments.create') }}"
                               class="inline-flex items-center justify-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
                                Bayar Tagihan
                            </a>
                        </div>

                    </div>
                @endforeach

            </div>
        @else
            <div class="px-5 py-10 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-600">
                    <span class="text-2xl">✓</span>
                </div>

                <h3 class="mt-3 font-semibold text-gray-800">
                    Tidak Ada Tagihan Belum Lunas
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Saat ini tidak ada tagihan sewa yang perlu dibayar.
                </p>
            </div>
        @endif

    </div>

    {{-- Riwayat pembayaran --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="text-lg font-bold text-gray-800">Riwayat Pembayaran</h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar pembayaran yang pernah kamu kirimkan.
            </p>
        </div>

        @if ($payments->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">No</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Sewa</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Periode</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Total</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Metode</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Tanggal Bayar</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Bukti</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Catatan Admin</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @foreach ($payments as $payment)
                            <tr class="hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    #{{ $payment->id_sewa }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $payment->bulan_pembayaran
                                        ? \Carbon\Carbon::parse($payment->bulan_pembayaran)->translatedFormat('d F Y')
                                        : '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-gray-800">
                                    Rp{{ number_format((float) $payment->total_pembayaran, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $payment->metode_bayar ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $payment->tanggal_bayar
                                        ? \Carbon\Carbon::parse($payment->tanggal_bayar)->translatedFormat('d F Y H:i')
                                        : '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if ($payment->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                           target="_blank"
                                           class="font-medium text-blue-600 hover:underline">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if ($payment->status_pembayaran === 'menunggu')
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                            Menunggu
                                        </span>
                                    @elseif ($payment->status_pembayaran === 'diverifikasi')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Lunas
                                        </span>
                                    @elseif ($payment->status_pembayaran === 'ditolak')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="text-gray-500">
                                            {{ $payment->status_pembayaran }}
                                        </span>
                                    @endif
                                </td>

                                <td class="min-w-40 px-5 py-4 text-sm text-gray-600">
                                    {{ $payment->catatan_pemeriksa ?? '-' }}
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-10 text-center">
                <p class="font-semibold text-gray-700">
                    Belum Ada Riwayat Pembayaran
                </p>
                <p class="mt-1 text-sm text-gray-500">
                    Riwayat pembayaran akan muncul setelah kamu mengirimkan pembayaran.
                </p>
            </div>
        @endif

    </div>

</div>
@endsection
