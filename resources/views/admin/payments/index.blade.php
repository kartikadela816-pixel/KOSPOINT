@extends('layouts.dashboard')

@section('title', 'Kelola Pembayaran')

@section('content')
@php
    $isSuperAdmin = auth()->user()->isSuperAdmin();
    $isPemilik = auth()->user()->isPemilik();
@endphp

<div class="space-y-6">

    {{-- JUDUL HALAMAN --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Kelola Pembayaran
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            @if ($isPemilik)
                Periksa pembayaran penyewa dari kos yang Anda kelola.
            @elseif ($isSuperAdmin)
                Pantau dan verifikasi seluruh pembayaran pengguna.
            @else
                Pantau seluruh pembayaran pengguna. Admin hanya memiliki akses pemantauan.
            @endif
        </p>
    </div>

    {{-- TABEL PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Daftar Pembayaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi pembayaran booking dan sewa pengguna.
            </p>
        </div>

        @if ($payments->isEmpty())
            <div class="px-5 py-12 text-center">
                <p class="font-medium text-slate-600">
                    Belum ada data pembayaran.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">

                    <thead class="bg-emerald-50 text-emerald-800">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No.</th>
                            <th class="px-4 py-3 font-semibold">Pencari</th>
                            <th class="px-4 py-3 font-semibold">Sewa / Kos</th>
                            <th class="px-4 py-3 font-semibold">Periode Tagihan</th>
                            <th class="px-4 py-3 font-semibold">Jumlah Bayar</th>
                            <th class="px-4 py-3 font-semibold">Metode</th>
                            <th class="px-4 py-3 font-semibold">Bukti / Referensi</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Catatan</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($payments as $payment)
                            <tr class="align-top hover:bg-slate-50">

                                <td class="px-4 py-4 text-slate-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 py-4 font-medium text-slate-800">
                                    {{ $payment->pencari->name ?? '-' }}
                                </td>

                                <td class="px-4 py-4 text-slate-700">
                                    @if ($payment->jenis_pembayaran === 'booking')
                                        <span class="font-semibold">
                                            Booking #{{ $payment->id_booking }}
                                        </span>
                                        <br>
                                        {{ $payment->booking->kamar->kos->nama_kos ?? '-' }}
                                        <br>
                                        <span class="text-xs text-slate-500">
                                            Pembayaran awal booking
                                        </span>
                                    @else
                                        <span class="font-semibold">
                                            Sewa #{{ $payment->id_sewa }}
                                        </span>
                                        <br>
                                        {{ $payment->rental->kamar->kos->nama_kos ?? '-' }}
                                    @endif
                                </td>

                                <td class="px-4 py-4 text-slate-600">
                                    {{ $payment->bulan_pembayaran
                                        ? $payment->bulan_pembayaran->translatedFormat('F Y')
                                        : '-' }}
                                </td>

                                <td class="px-4 py-4 font-semibold text-slate-800">
                                    Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-slate-600">
                                    {{ $payment->metode_pembayaran ?? '-' }}

                                    @if ($payment->gateway_provider === 'fake_qris_sandbox')
                                        <br>
                                        <span class="mt-1 inline-block rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800">
                                            Simulasi QRIS
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-4">
                                    @if ($payment->gateway_reference)
                                        <span class="text-xs text-slate-600">
                                            {{ $payment->gateway_reference }}
                                        </span>
                                        <br>
                                        <span class="mt-1 inline-block rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800">
                                            Bukan QRIS nyata
                                        </span>
                                    @elseif ($payment->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                           target="_blank"
                                           class="font-semibold text-emerald-700 hover:text-emerald-900 hover:underline">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4">
                                    @php
                                        $statusClass = match ($payment->status_pembayaran) {
                                            'menunggu' => 'bg-amber-100 text-amber-800',
                                            'berhasil' => 'bg-emerald-100 text-emerald-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp

                                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($payment->status_pembayaran) }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-slate-600">
                                    {{ $payment->catatan ?? '-' }}
                                </td>

                                <td class="px-4 py-4">
                                    @if ($canProcessPayments && $payment->status_pembayaran === 'menunggu')

                                        @if ($payment->gateway_provider !== 'fake_qris_sandbox')
                                            <form
                                                action="{{ route($isSuperAdmin ? 'super_admin.payments.approve' : 'pemilik.payments.approve', $payment->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Setujui pembayaran ini?')"
                                                class="mb-2">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                                    Setujui
                                                </button>
                                            </form>
                                        @endif

                                        <form
                                            action="{{ route($isSuperAdmin ? 'super_admin.payments.reject' : 'pemilik.payments.reject', $payment->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Tolak pembayaran ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <input type="text"
                                                   name="catatan"
                                                   maxlength="1000"
                                                   placeholder="Alasan penolakan"
                                                   class="mb-2 w-40 rounded-lg border border-slate-300 px-2 py-2 text-xs focus:border-emerald-500 focus:outline-none">

                                            <button type="submit"
                                                    class="w-full rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                                Tolak
                                            </button>
                                        </form>

                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
                                <span class="status {{ $payment->status_pembayaran }}">
                                    {{ ucfirst($payment->status_pembayaran) }}
                                </span>
                            </td>

                            <td>{{ $payment->catatan ?? '-' }}</td>

                            <td>
                                @if ($canProcessPayments && $payment->status_pembayaran === 'menunggu')
                                    @if ($payment->gateway_provider !== 'fake_qris_sandbox')
                                        <form
                                            action="{{ route($isSuperAdmin ? 'super_admin.payments.approve' : 'pemilik.payments.approve', $payment->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Setujui pembayaran ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn setujui" type="submit">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        action="{{ route($isSuperAdmin ? 'super_admin.payments.reject' : 'pemilik.payments.reject', $payment->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input class="catatan"
                                               type="text"
                                               name="catatan"
                                               maxlength="1000"
                                               placeholder="Alasan penolakan">
                                        <button class="btn tolak" type="submit">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
</body>
</html>
