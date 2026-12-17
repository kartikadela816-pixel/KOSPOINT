<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - KosPoint</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #1f2937;
            padding: 25px;
        }

        .container { max-width: 1100px; margin: auto; }
        h2 { color: #166534; }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 12px 0 6px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font: inherit;
        }

        textarea { min-height: 110px; resize: vertical; }

        button {
            margin-top: 15px;
            padding: 11px 17px;
            border: 0;
            border-radius: 7px;
            background: #15803d;
            color: white;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            padding: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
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
        .diproses { background: #dbeafe; color: #1e40af; }
        .selesai { background: #dcfce7; color: #166534; }
        .ditolak { background: #fee2e2; color: #991b1b; }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .error { color: #991b1b; }
        .kosong { text-align: center; padding: 25px; }
    </style>
</head>
<body>
<div class="container">

    <h2>Laporan Saya</h2>
    <p>Kirim laporan jika terdapat masalah pada kos yang Anda tempati.</p>

    @if (session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="pesan error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h3>Kirim Laporan Baru</h3>

        <form action="{{ route('reports.store') }}" method="POST">
            @csrf

            <label for="judul">Judul Laporan</label>
            <input type="text" name="judul" id="judul"
                value="{{ old('judul') }}"
                placeholder="Contoh: Kerusakan fasilitas kamar" required>

            <label for="isi_laporan">Isi Laporan</label>
            <textarea name="isi_laporan" id="isi_laporan"
                placeholder="Jelaskan masalah yang ingin dilaporkan..."
                required>{{ old('isi_laporan') }}</textarea>

            <button type="submit">Kirim Laporan</button>
        </form>
    </div>

    <h3>Riwayat Laporan</h3>

    <div class="table-wrapper">
        @if ($reports->isEmpty())
            <div class="kosong">Belum ada laporan.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Laporan</th>

                        <th>Isi Laporan</th>
                        <th>Status</th>
                        <th>Tanggapan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $report->judul }}</td>

                            <td>{{ $report->isi_laporan }}</td>
                            <td>
                                <span class="status {{ $report->status }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>
                            <td>{{ $report->tanggapan ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>
</body>
</html>
