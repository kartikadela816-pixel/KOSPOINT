@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-halaman py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Riwayat Pembayaran
                </h1>
                <p class="text-slate-500 mt-1">
                    Lihat status pembayaran kos yang sudah kamu kirim.
                </p>
            </div>

            <a href="{{ route('payments.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-green-700 px-5 py-3 text-white font-semibold hover:bg-green-800">
                + Tambah Pembayaran
            </a>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-green-50 text-green-900">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">ID Sewa</th>
                        <th class="px-5 py-4">Jumlah Bayar</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Tanggal Bayar</th>
                        <th class="px-5 py-4">Bukti</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-green-50/50">
                            <td class="px-5 py-4">{{ $loop->iteration }}</td>

                            <td class="px-5 py-4">
                                {{ $payment->id_sewa }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $payment->metode_pembayaran }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $payment->tanggal_bayar ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($payment->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                       target="_blank"
                                       class="font-medium text-green-700 hover:underline">
                                        Lihat Bukti
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($payment->status_pembayaran == 'berhasil')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">
                                        Berhasil
                                    </span>
                                @elseif ($payment->status_pembayaran == 'ditolak')
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-yellow-700">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="font-semibold text-slate-700">
                                    Belum Ada Pembayaran
                                </div>
                                <p class="mt-2 text-slate-500">
                                    Kamu belum memiliki riwayat pembayaran.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
