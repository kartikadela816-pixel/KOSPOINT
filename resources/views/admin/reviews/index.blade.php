<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulasan - KosPoint</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            color: #263238;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #e8f5e9;
            color: #166534;
        }

        .rating {
            color: #eab308;
        }

        .kosong {
            text-align: center;
            color: #777;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #15803d;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Daftar Ulasan Kos</h2>
    <p>Daftar penilaian dan komentar dari pencari kos.</p>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pencari</th>
                    <th>Nama Kos</th>
                    <th>Kamar</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $review->rental?->pencari?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $review->rental?->kamar?->kos?->nama_kos ?? '-' }}
                        </td>

                        <td>
                            {{ $review->rental?->kamar?->nama_kamar
                                ?? $review->rental?->kamar?->nomor_kamar
                                ?? '-' }}
                        </td>

                        <td class="rating">
                            {{ str_repeat('★', $review->rating) }}
                            ({{ $review->rating }}/5)
                        </td>

                        <td>
                            {{ $review->komentar ?? 'Tidak ada komentar' }}
                        </td>

                        <td>
                            {{ $review->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="kosong">
                            Belum ada ulasan yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="kembali">
        ← Kembali ke Dashboard
    </a>

</div>
</body>
</html>