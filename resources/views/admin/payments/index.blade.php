<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - KosPoint</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #1f2937;
            padding: 25px;
        }

        .container { max-width: 1250px; margin: auto; }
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

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .btn {
            border: none;
            border-radius: 5px;
            padding: 9px 12px;
            color: white;
            cursor: pointer;
            margin: 3px 0;
        }

        .setujui { background: #15803d; }
        .tolak { background: #dc2626; }

        .catatan {
            width: 170px;
            padding: 8px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            margin: 5px 0;
        }

        .kosong { text-align: center; padding: 25px; }
    </style>
</head>
<body>
<div class="container">

    <h2>Kelola Pembayaran</h2>
    <p>Periksa bukti pembayaran dan lakukan verifikasi pembayaran pencari.</p>

    @if (session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">
        @if ($payments->isEmpty())
            <div class="kosong">Belum ada data pembayaran.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pencari</th>
                        <th>Sewa</th>
                        <th>Periode Tagihan</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payment->pencari->name ?? '-' }}</td>
                            <td>#{{ $payment->id_sewa }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($payment->bulan_pembayaran)->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                Rp {{ number_format($payment->total_pembayaran, 0, ',', '.') }}
                            </td>
                            <td>{{ $payment->metode_bayar }}</td>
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
                            <td>{{ $payment->catatan_pemeriksa ?? '-' }}</td>
                            <td>
                                @if ($payment->status_pembayaran === 'menunggu')
                                    <form action="{{ route('admin.payments.approve', $payment->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Setujui pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn setujui" type="submit">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.payments.reject', $payment->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input class="catatan"
                                               type="text"
                                               name="catatan_pemeriksa"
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
