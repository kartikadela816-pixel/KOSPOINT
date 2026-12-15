<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ulasan - KosPoint</title>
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

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .review {
            border-bottom: 1px solid #e5e7eb;
            padding: 18px 0;
        }

        .review:last-child { border-bottom: none; }

        label {
            display: block;
            font-weight: bold;
            margin: 10px 0 6px;
        }

        select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }

        textarea { min-height: 75px; }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 12px;
        }

        button:hover { background: #166534; }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }

        .back { color: #166534; text-decoration: none; }
        .empty { color: #6b7280; }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ url('/dashboard') }}" class="back">← Kembali ke Dashboard</a>

    <h2>Kelola Ulasan</h2>
    <p>Periksa dan atur ulasan yang dikirim oleh pencari kos.</p>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        @forelse($reviews as $review)
            <div class="review">
                <h3>{{ $review->rental->kamar->kos->nama_kos ?? 'Kos' }}</h3>

                <p>
                    <strong>Pencari:</strong>
                    {{ $review->rental->pencari->name ?? '-' }}
                </p>

                <p>
                    <strong>Rating:</strong>
                    {{ $review->rating }} / 5
                </p>

                <p>
                    <strong>Ulasan:</strong>
                    {{ $review->ulasan ?: 'Tidak ada komentar.' }}
                </p>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($review->status_ulasan) }}
                </p>

                <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <label for="status_{{ $review->id }}">Status Ulasan</label>
                    <select name="status_ulasan" id="status_{{ $review->id }}" required>
                        <option value="ditampilkan"
                            {{ $review->status_ulasan === 'ditampilkan' ? 'selected' : '' }}>
                            Ditampilkan
                        </option>
                        <option value="disembunyikan"
                            {{ $review->status_ulasan === 'disembunyikan' ? 'selected' : '' }}>
                            Disembunyikan
                        </option>
                    </select>

                    <label for="catatan_{{ $review->id }}">Catatan Admin</label>
                    <textarea name="catatan_admin" id="catatan_{{ $review->id }}">{{ $review->catatan_admin }}</textarea>

                    <button type="submit">Simpan Perubahan</button>
                </form>
            </div>
        @empty
            <p class="empty">Belum ada ulasan yang masuk.</p>
        @endforelse
    </div>
</div>
</body>
</html>
