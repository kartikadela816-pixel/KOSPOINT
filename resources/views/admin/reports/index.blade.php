<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan - KosPoint</title>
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
            min-width: 1000px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th { background: #dcfce7; color: #166534; }

        select, textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-bottom: 8px;
            font: inherit;
        }

        textarea { min-height: 75px; resize: vertical; }

        button {
            padding: 9px 13px;
            border: 0;
            border-radius: 6px;
            background: #15803d;
            color: white;
            cursor: pointer;
        }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .error { color: #991b1b; }
        .kosong { text-align: center; padding: 25px; }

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

        .form-update { min-width: 200px; }
    </style>
</head>
<body>
<div class="container">

    <h2>Kelola Laporan Pengguna</h2>
    <p>Daftar laporan yang dikirim oleh pencari kos.</p>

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

    <div class="table-wrapper">
        @if ($reports->isEmpty())
            <div class="kosong">Belum ada laporan pengguna.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelapor</th>
                        <th>Kos</th>
                        <th>Jenis Laporan</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $report->pelapor->name ?? '-' }}<br>
                                {{ $report->pelapor->email ?? '' }}
                            </td>
                            <td>{{ $report->kos->nama_kos ?? '-' }}</td>
                            <td>{{ $report->jenis_laporan }}</td>
                            <td>{{ $report->keterangan }}</td>
                            <td>
                                <span class="status {{ $report->status_laporan }}">
                                    {{ ucfirst($report->status_laporan) }}
                                </span>
                            </td>
                            <td>{{ $report->catatan_admin ?? '-' }}</td>
                            <td>
                                <form class="form-update"
                                      action="{{ route('admin.reports.update', $report->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status_laporan" required>
                                        <option value="menunggu"
                                            {{ $report->status_laporan == 'menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>
                                        <option value="diproses"
                                            {{ $report->status_laporan == 'diproses' ? 'selected' : '' }}>
                                            Diproses
                                        </option>
                                        <option value="selesai"
                                            {{ $report->status_laporan == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                        <option value="ditolak"
                                            {{ $report->status_laporan == 'ditolak' ? 'selected' : '' }}>
                                            Ditolak
                                        </option>
                                    </select>

                                    <textarea name="catatan_admin"
                                        placeholder="Catatan untuk pelapor...">{{ $report->catatan_admin }}</textarea>

                                    <button type="submit">Simpan Perubahan</button>
                                </form>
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
