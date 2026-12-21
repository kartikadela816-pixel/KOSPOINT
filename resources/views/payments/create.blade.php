<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembayaran - KosPoint</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            padding: 30px;
            color: #1f2937;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        h2 { color: #166534; margin-top: 0; }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }

        button {
            margin-top: 22px;
            background: #15803d;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover { background: #166534; }

        button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .info {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .sandbox-info {
            display: none;
            background: #fef3c7;
            color: #92400e;
            padding: 14px;
            border-radius: 7px;
            margin-top: 14px;
            line-height: 1.5;
        }

        .kembali {
            display: inline-block;
            margin-top: 18px;
            color: #15803d;
            text-decoration: none;
        }

        .nominal {
            background: #f9fafb;
            padding: 12px;
            border-radius: 7px;
            border: 1px solid #e5e7eb;
            font-weight: bold;
        }

        .hint {
            color: #6b7280;
            font-size: 13px;
            margin-top: 6px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Formulir Pembayaran</h2>
    <p>Silakan pilih tagihan sewa dan metode pembayaran.</p>

    @if ($rentals->isEmpty())
        <div class="info">
            Anda belum memiliki data sewa aktif.
            Silakan lakukan booking kos terlebih dahulu.
        </div>
    @elseif (collect($tagihanTersedia)->flatten(1)->isEmpty())
        <div class="info">
            Belum ada tagihan yang dapat dibayarkan.
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (collect($tagihanTersedia)->flatten(1)->isNotEmpty())
        <form action="{{ route('payments.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <label for="id_sewa">Pilih Data Sewa</label>
            <select name="id_sewa" id="id_sewa" required>
                <option value="">-- Pilih Sewa --</option>
                @foreach ($rentals as $rental)
                    @if (!empty($tagihanTersedia[$rental->id]))
                        <option value="{{ $rental->id }}"
                            {{ old('id_sewa') == $rental->id ? 'selected' : '' }}>
                            Sewa #{{ $rental->id }}
                            - Rp {{ number_format($rental->harga_per_bulan, 0, ',', '.') }}
                        </option>
                    @endif
                @endforeach
            </select>

            <label for="bulan_pembayaran">Pilih Tagihan</label>
            <select name="bulan_pembayaran" id="bulan_pembayaran" required>
                <option value="">-- Pilih Tanggal Tagihan --</option>
                @foreach ($rentals as $rental)
                    @foreach ($tagihanTersedia[$rental->id] ?? [] as $tagihan)
                        <option value="{{ $tagihan['tanggal'] }}"
                            data-sewa="{{ $rental->id }}"
                            data-nominal="{{ $tagihan['nominal'] }}"
                            {{ old('bulan_pembayaran') == $tagihan['tanggal'] ? 'selected' : '' }}>
                            Sewa #{{ $rental->id }} -
                            {{ \Carbon\Carbon::parse($tagihan['tanggal'])->translatedFormat('d F Y') }}
                        </option>
                    @endforeach
                @endforeach
            </select>

            <label>Jumlah Pembayaran</label>
            <div class="nominal" id="nominal">
                Pilih tagihan terlebih dahulu
            </div>

            <label for="metode_bayar">Metode Pembayaran</label>
            <select name="metode_bayar" id="metode_bayar" required>
                <option value="">-- Pilih Metode --</option>
                <option value="Transfer Bank" {{ old('metode_bayar') === 'Transfer Bank' ? 'selected' : '' }}>
                    Transfer Bank
                </option>
                <option value="QRIS" {{ old('metode_bayar') === 'QRIS' ? 'selected' : '' }}>
                    QRIS Sandbox (Simulasi)
                </option>
            </select>

            <div id="transfer-section">
                <label for="bukti_pembayaran">Upload Bukti Transfer</label>
                <input type="file"
                       name="bukti_pembayaran"
                       id="bukti_pembayaran"
                       accept="image/jpeg,image/png,image/jpg">
                <p class="hint">Format JPG atau PNG, maksimal 2 MB.</p>
            </div>

            <div class="sandbox-info" id="sandbox-info">
                <strong>QRIS Sandbox — Mode Simulasi</strong>
                <p>
                    Sistem akan membuat transaksi simulasi setelah formulir dikirim.
                    Ini bukan QRIS pembayaran sungguhan, tidak dapat dipindai
                    untuk mengirim uang, dan tidak melibatkan uang nyata.
                </p>
                <p>Konfirmasi simulasi akan diproses oleh server.</p>
            </div>

            <button type="submit">Buat Pembayaran</button>
        </form>
    @endif

    <a href="{{ route('payments.index') }}" class="kembali">
        Kembali ke Daftar Pembayaran
    </a>
</div>

<script>
    const sewaSelect = document.getElementById('id_sewa');
    const tagihanSelect = document.getElementById('bulan_pembayaran');
    const nominal = document.getElementById('nominal');
    const metodeSelect = document.getElementById('metode_bayar');
    const transferSection = document.getElementById('transfer-section');
    const buktiInput = document.getElementById('bukti_pembayaran');
    const sandboxInfo = document.getElementById('sandbox-info');

    function updateTagihan() {
        const idSewa = sewaSelect.value;

        Array.from(tagihanSelect.options).forEach(option => {
            if (!option.value) return;
            option.hidden = option.dataset.sewa !== idSewa;
        });

        const selected = tagihanSelect.selectedOptions[0];

        if (!selected || !selected.value || selected.dataset.sewa !== idSewa) {
            tagihanSelect.value = '';
            nominal.textContent = 'Pilih tagihan terlebih dahulu';
            return;
        }

        nominal.textContent = 'Rp ' + Number(selected.dataset.nominal)
            .toLocaleString('id-ID');
    }

    function updateMetode() {
        const isTransfer = metodeSelect.value === 'Transfer Bank';
        const isQris = metodeSelect.value === 'QRIS';

        transferSection.style.display = isTransfer ? 'block' : 'none';
        buktiInput.required = isTransfer;
        buktiInput.disabled = !isTransfer;
        sandboxInfo.style.display = isQris ? 'block' : 'none';
    }

    sewaSelect.addEventListener('change', updateTagihan);
    tagihanSelect.addEventListener('change', updateTagihan);
    metodeSelect.addEventListener('change', updateMetode);

    updateTagihan();
    updateMetode();
</script>
</body>
</html>