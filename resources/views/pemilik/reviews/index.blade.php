<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Kos - KosPoint</title>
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
            margin-bottom: 18px;
        }

        .review {
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 0;
        }

        .review:last-child { border-bottom: none; }
        .rating { color: #b45309; font-weight: bold; }
        .empty { color: #6b7280; }
        .back { color: #166534; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ url('/dashboard') }}" class="back">← Kembali ke Dashboard</a>

    <h2>Ulasan Kos Saya</h2>
    <p>Daftar ulasan yang telah ditampilkan untuk kos milik Anda.</p>

    <div class="card">
        @forelse($reviews as $review)
            <div class="review">
                <h3>{{ $review->rental->kamar->kos->nama_kos ?? 'Kos' }}</h3>

                <p>
                    <strong>Pencari:</strong>
                    {{ $review->rental->pencari->name ?? '-' }}
                </p>

                <p class="rating">
                    Rating: {{ $review->rating }} / 5
                </p>

                <p>
                    {{ $review->ulasan ?: 'Tidak ada komentar.' }}
                </p>

                <small>
                    Tanggal ulasan:
                    {{ $review->created_at->format('d-m-Y') }}
                </small>
            </div>
        @empty
            <p class="empty">Belum ada ulasan yang ditampilkan untuk kos Anda.</p>
        @endforelse
    </div>
</div>
</body>
</html>
