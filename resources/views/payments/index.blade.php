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

        .container {
            max-width: 1100px;
            margin: auto;
        }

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
            min-width: 850px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #dcfce7;
            color: #166534;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .menunggu { background: #fef3c7; color: #92400e; }
        .diverifikasi { background: #dcfce7; color: #166534; }
        .ditolak { background: #fee2e2; color: #991b1b; }

        .bukti { color: #15803d; }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .kosong {
            text-align: center;
            padding: 25px;
        }

        .tambah {
            display: inline-block;
            padding: 11px 16px;
            background: #15803d;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .catatan {
            color: #991b1b;
        }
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
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Tanggal Bayar</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $payment->id_sewa }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($payment->bulan_pembayaran)->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                Rp {{ number_format($payment->total_pembayaran, 0, ',', '.') }}
                            </td>
                            <td>{{ $payment->metode_bayar }}</td>
                            <td>
                                {{ $payment->tanggal_bayar
                                    ? \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                            <td>
                                @if ($payment->bukti_pembayaran)
                                    <a class="bukti"
                                       href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                       target="_blank">
                                        Lihat Bukti
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="status {{ $payment->status_pembayaran }}">
                                    {{ ucfirst($payment->status_pembayaran) }}
                                </span>
                            </td>
                            <td class="catatan">
                                {{ $payment->catatan_pemeriksa ?? '-' }}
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
