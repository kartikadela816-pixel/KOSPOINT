<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran - KosPoint</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #1f2937;
            padding: 25px;
        }

        .container { max-width: 1200px; margin: auto; }
        h2 { color: #166534; }

        .table-wrapper {
            background: white;
            border-radius: 10px;
            padding: 18px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th { background: #dcfce7; color: #166534; }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .menunggu { background: #fef3c7; color: #92400e; }
        .berhasil { background: #dcfce7; color: #166534; }
        .ditolak { background: #fee2e2; color: #991b1b; }

        .bukti { color: #15803d; }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .kosong { text-align: center; padding: 25px; }

        .tambah {
            display: inline-block;
            padding: 11px 16px;
            background: #15803d;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .catatan { color: #991b1b; }
        .sandbox {
            display: block;
            margin-top: 6px;
            color: #92400e;
            font-size: 12px;
        }

        .referensi { font-size: 12px; color: #475569; }
    </style>
</head>
<body>
<div class="container">

    <h2>Riwayat Pembayaran</h2>
    <p>Berikut adalah daftar pembayaran sewa Anda.</p>

    @if (session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="pesan">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <a href="{{ route('payments.create') }}" class="tambah">
        + Tambah Pembayaran
    </a>

    <div class="table-wrapper">
        @if ($payments->isEmpty())
            <div class="kosong">
                Belum ada riwayat pembayaran.
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Sewa</th>
                        <th>Periode Tagihan</th>
                        <th>Jumlah Bayar</th>
                        <th>Metode</th>
                        <th>Tanggal Bayar</th>
                        <th>Bukti / Referensi</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
    @if ($payment->jenis_pembayaran === 'booking')
        Booking #{{ $payment->id_booking }}
        <br>
        <small>Pembayaran awal booking</small>
    @else
        Sewa #{{ $payment->id_sewa }}
    @endif
</td>
                            <td>
                                {{ $payment->bulan_pembayaran
                                    ? \Carbon\Carbon::parse($payment->bulan_pembayaran)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>
                            <td>
                                Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $payment->metode_pembayaran }}
                                @if ($payment->gateway_provider === 'fake_qris_sandbox')
                                    <span class="sandbox">SIMULASI SANDBOX</span>
                                @endif
                            </td>
                            <td>
                                {{ $payment->tanggal_bayar
                                    ? $payment->tanggal_bayar->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                            <td>
                                @if ($payment->bukti_pembayaran)
                                    <a class="bukti"
                                       href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                       target="_blank">
                                        Lihat Bukti
                                    </a>
                                @elseif ($payment->gateway_reference)
                                    <div class="referensi">
                                        <strong>{{ $payment->gateway_reference }}</strong>
                                        <br>
                                        Kedaluwarsa:
                                        {{ $payment->gateway_expires_at
                                            ? $payment->gateway_expires_at->format('d-m-Y H:i')
                                            : '-' }}
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="status {{ $payment->status_pembayaran }}">
                                    {{ ucfirst($payment->status_pembayaran) }}
                                </span>
                                @if ($payment->gateway_provider === 'fake_qris_sandbox')
                                    <span class="sandbox">
                                        Transaksi simulasi, bukan pembayaran QRIS nyata.
                                    </span>
                                @endif
                            </td>
                            <td class="catatan">
                                {{ $payment->catatan ?? '-' }}
                            </td>
                            <td>
                                @if ($payment->gateway_provider === 'fake_qris_sandbox'
                                    && $payment->status_pembayaran === 'menunggu'
                                    && $payment->gateway_status === 'pending')
                                    @if ($payment->gateway_expires_at && $payment->gateway_expires_at->isFuture())
                                        <form action="{{ route('payments.sandbox.confirm', $payment->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Konfirmasi simulasi pembayaran QRIS ini?')">
                                            @csrf
                                            <button type="submit" class="tambah">
                                                Simulasikan Pembayaran
                                            </button>
                                        </form>
                                    @else
                                        <span class="catatan">Transaksi kedaluwarsa</span>
                                    @endif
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