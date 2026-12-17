<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Perpanjangan - KosPoint</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #1f2937;
        }
        .container {
            max-width: 650px;
            margin: auto;
            padding: 28px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }
        h2 { color: #166534; margin-top: 0; }
        .info {
            padding: 15px;
            margin: 20px 0;
            background: #f0fdf4;
            border-radius: 10px;
            line-height: 1.8;
        }
        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }
        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: 0;
            border-radius: 7px;
            background: #15803d;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #166534; }
        .back { color: #15803d; text-decoration: none; }
        .error { color: #dc2626; margin-top: 5px; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="{{ route('rental.show', $rental->id) }}">← Kembali ke detail sewa</a>

    <h2>Pembayaran Perpanjangan Sewa</h2>

    <div class="info">
        <strong>Informasi Perpanjangan</strong><br>
        Kos: {{ $rental->kamar->kos->nama_kos ?? '-' }}<br>
        Kamar: {{ $rental->kamar->nomor_kamar ?? '-' }}<br>
        Tanggal selesai sebelumnya:
        {{ \Carbon\Carbon::parse($extension->tanggal_selesai_sebelumnya)->format('d-m-Y') }}<br>
        Tanggal selesai baru:
        {{ \Carbon\Carbon::parse($extension->tanggal_selesai_diminta)->format('d-m-Y') }}<br>
        Jumlah pembayaran:
        <strong>Rp {{ number_format($jumlah, 0, ',', '.') }}</strong>
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('rental.extension.payment.store', [$rental->id, $extension->id]) }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran" required>
            <option value="">Pilih metode pembayaran</option>
            <option value="transfer">Transfer Bank</option>
            <option value="qris">QRIS (Sandbox)</option>
        </select>

        <label>Bukti Pembayaran (khusus transfer)</label>
        <input type="file" name="bukti_pembayaran" accept="image/*">

        <button type="submit">Kirim Pembayaran</button>
    </form>
</div>
</body>
</html>
