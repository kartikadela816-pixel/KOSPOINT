@extends('layouts.dashboard')

@section('title', 'Kelola Pembayaran - KOSPOINT')

@section('content')
<div class="space-y-5">

    <x-halaman-judul
        judul="Kelola Pembayaran"
        sub="Periksa bukti pembayaran dan lakukan verifikasi pembayaran pencari."
    />

    <section class="kp-kartu overflow-hidden">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-bold text-slate-900">Daftar Pembayaran</h2>
            <p class="mt-1 text-sm text-slate-500">
                Seluruh transaksi pembayaran sewa KOSPOINT.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Pencari</th>
                        <th class="px-4 py-3">ID Sewa</th>
                        <th class="px-4 py-3">Periode Tagihan</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Bukti</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Catatan</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr class="align-top hover:bg-slate-50/70">
                            <td class="px-4 py-4">{{ $loop->iteration }}</td>

                            <td class="px-4 py-4 font-medium text-slate-900">
                                {{ $payment->pencari->name ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                #{{ $payment->id_sewa }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                {{ \Carbon\Carbon::parse($payment->bulan_pembayaran)->translatedFormat('d M Y') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-slate-900">
                                Rp {{ number_format($payment->total_pembayaran, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $payment->metode_bayar }}
                            </td>

                            <td class="px-4 py-4">
                                @if ($payment->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="font-semibold text-brand-700 hover:text-brand-900">
                                        Lihat Bukti
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @include('partials.status', ['nilai' => $payment->status_pembayaran])
                            </td>

                            <td class="px-4 py-4 text-slate-600">
                                {{ $payment->catatan_pemeriksa ?? '-' }}
                            </td>

                           <td class="min-w-[190px] px-4 py-4">
    @if (auth()->user()->role === 'admin' && auth()->user()->admin_type === 'admin2')
        @if ($payment->status_pembayaran === 'menunggu')
            <div class="flex flex-col gap-2">
                <form action="{{ route('admin.payments.approve', $payment->id) }}"
                      method="POST"
                      onsubmit="return confirm('Setujui pembayaran ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full rounded-lg bg-brand-700 px-3 py-2 text-xs font-semibold text-white hover:bg-brand-800">
                        Setujui
                    </button>
                </form>

                <form action="{{ route('admin.payments.reject', $payment->id) }}"
                      method="POST"
                      onsubmit="return confirm('Tolak pembayaran ini?')">
                    @csrf
                    @method('PATCH')

                    <input type="text"
                        name="catatan_pemeriksa"
                        maxlength="1000"
                        placeholder="Alasan penolakan"
                        class="mb-2 w-full rounded-lg border border-slate-200 px-2.5 py-2 text-xs focus:border-brand-500 focus:outline-none">

                    <button type="submit"
                        class="w-full rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                        Tolak
                    </button>
                </form>
            </div>
        @else
            <span class="text-xs text-slate-400">Sudah diproses</span>
        @endif
    @else
        <span class="text-xs text-slate-400">Hanya pemantauan</span>
    @endif
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center text-slate-500">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
