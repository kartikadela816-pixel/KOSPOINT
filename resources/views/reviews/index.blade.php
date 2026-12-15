<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Saya - KosPoint</title>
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
            border-radius: 6px;
        }

        textarea { min-height: 100px; resize: vertical; }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover { background: #166534; }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }

        .review {
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 0;
        }

        .review:last-child { border-bottom: none; }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 13px;
        }

        .empty { color: #6b7280; }
        .back { color: #166534; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ url('/dashboard') }}" class="back">← Kembali ke Dashboard</a>

    <h2>Ulasan Saya</h2>
    <p>Berikan penilaian dan ulasan terhadap kos yang pernah Anda sewa.</p>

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
        <h3>Berikan Ulasan</h3>

        @php
            $rentalsBelumDiulas = $rentals->filter(function ($rental) {
                return $rental->reviews->isEmpty();
            });
        @endphp

        @if($rentalsBelumDiulas->isNotEmpty())
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf

                <label for="id_sewa">Pilih Sewa</label>
                <select name="id_sewa" id="id_sewa" required>
                    <option value="">-- Pilih sewa --</option>
                    @foreach($rentalsBelumDiulas as $rental)
                        <option value="{{ $rental->id }}"
                            {{ old('id_sewa') == $rental->id ? 'selected' : '' }}>
                            {{ $rental->kamar->kos->nama_kos ?? 'Kos' }}
                            - Kamar {{ $rental->kamar->nomor_kamar ?? '-' }}
                        </option>
                    @endforeach
                </select>

                <label for="rating">Rating</label>
                <select name="rating" id="rating" required>
                    <option value="">-- Pilih rating --</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                            {{ $i }} / 5
                        </option>
                    @endfor
                </select>

                <label for="ulasan">Ulasan</label>
                <textarea name="ulasan" id="ulasan"
                    placeholder="Ceritakan pengalaman Anda selama menyewa kos...">{{ old('ulasan') }}</textarea>

                <button type="submit">Kirim Ulasan</button>
            </form>
        @else
            <p class="empty">Tidak ada sewa yang tersedia untuk diberi ulasan. Anda sudah mengulas semua sewa atau belum memiliki sewa aktif/selesai.</p>
        @endif
    </div>

    <div class="card">
        <h3>Riwayat Ulasan</h3>

        @forelse($reviews as $review)
            <div class="review">
                <strong>{{ $review->rental->kamar->kos->nama_kos ?? 'Kos' }}</strong>

                <p>Rating: {{ $review->rating }} / 5</p>

                <p>{{ $review->ulasan ?: 'Tidak ada komentar.' }}</p>

                <span class="status">
                    {{ ucfirst($review->status_ulasan) }}
                </span>

                @if($review->catatan_admin)
                    <p>Catatan admin: {{ $review->catatan_admin }}</p>
                @endif
            </div>
        @empty
            <p class="empty">Anda belum memiliki ulasan.</p>
        @endforelse
    </div>
</div>
</body>
</html>
