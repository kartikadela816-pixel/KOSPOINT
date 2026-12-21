@extends('booking.layout')

@section('title', 'Pembayaran Booking - KosPoint')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('booking.index') }}"
           class="text-emerald-700 hover:text-emerald-900 text-sm font-medium">
            &larr; Kembali ke Booking Saya
        </a>

        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mt-3">
            Pembayaran Booking
        </h1>
        <p class="text-gray-600 mt-1">
            Selesaikan pembayaran untuk mengaktifkan sewa kamar Anda.
        </p>
    </div>

    <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-6">
        <p class="font-semibold">Informasi Pembayaran Awal</p>
        <p class="text-sm mt-1">
            Pembayaran terdiri dari uang jaminan dan biaya sewa bulan pertama.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="bg-emerald-600 text-white px-6 py-4">
            <h2 class="font-bold text-lg">Detail Booking</h2>
            <p class="text-emerald-100 text-sm">Booking #{{ $booking->id }}</p>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <p class="text-sm text-gray-500">Nomor Kamar</p>
                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $booking->kamar->nomor_kamar ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Mulai Sewa</p>
                    <p class="font-semibold text-gray-800 mt-1">
                        {{ \Carbon\Carbon::parse($booking->tanggal_masuk_rencana)->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Lama Sewa</p>
                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $booking->lama_sewa_bulan }} bulan
                    </p>
                </div>
            </div>

            <hr class="my-6">

            <h3 class="font-bold text-gray-800 mb-4">Rincian Pembayaran</h3>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Uang jaminan</span>
                    <span class="font-medium text-gray-800">
                        Rp {{ number_format($booking->kamar->uang_jaminan, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Sewa bulan pertama</span>
                    <span class="font-medium text-gray-800">
                        Rp {{ number_format($booking->kamar->harga_per_bulan, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-300 mt-5 pt-5 flex justify-between items-center gap-4">
                <span class="font-bold text-gray-800">Total Pembayaran</span>
                <span class="text-xl md:text-2xl font-bold text-emerald-700">
                    Rp {{ number_format($nominal, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-lg text-gray-800 mb-1">
            Metode Pembayaran
        </h2>
        <p class="text-sm text-gray-500 mb-5">
            Pilih metode pembayaran yang tersedia.
        </p>

        <form action="{{ route('booking.payment.store', $booking) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <label for="metode_bayar"
                   class="block text-sm font-semibold text-gray-700 mb-2">
                Pilih Metode
            </label>

            <select name="metode_bayar"
                    id="metode_bayar"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="Transfer Bank"
                    {{ old('metode_bayar') === 'Transfer Bank' ? 'selected' : '' }}>
                    Transfer Bank
                </option>
                <option value="QRIS"
                    {{ old('metode_bayar') === 'QRIS' ? 'selected' : '' }}>
                    QRIS Sandbox (Simulasi)
                </option>
            </select>

            <div id="transfer-section" class="mt-5">
                <label for="bukti_pembayaran"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Upload Bukti Transfer
                </label>

                <input type="file"
                       name="bukti_pembayaran"
                       id="bukti_pembayaran"
                       accept="image/jpeg,image/png,image/jpg"
                       class="w-full rounded-lg border border-gray-300 p-3 text-sm">

                <p class="text-xs text-gray-500 mt-2">
                    Format JPG atau PNG, maksimal 2 MB.
                </p>
            </div>

            <div id="sandbox-info"
                 class="hidden mt-5 bg-amber-50 border border-amber-200 rounded-xl p-4">
                <p class="font-semibold text-amber-800">
                    QRIS Sandbox - Mode Simulasi
                </p>
                <p class="text-sm text-amber-700 mt-1">
                    Ini hanya transaksi simulasi, bukan QRIS sungguhan.
                    Tidak ada uang nyata yang dikirim.
                </p>
            </div>

            <button type="submit"
                    class="w-full mt-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-5 rounded-lg transition">
                Kirim Pembayaran
            </button>
        </form>
    </div>

</div>

<script>
    const metodeSelect = document.getElementById('metode_bayar');
    const transferSection = document.getElementById('transfer-section');
    const buktiInput = document.getElementById('bukti_pembayaran');
    const sandboxInfo = document.getElementById('sandbox-info');

    function updateMetode() {
        const isTransfer = metodeSelect.value === 'Transfer Bank';
        const isQris = metodeSelect.value === 'QRIS';

        transferSection.style.display = isTransfer ? 'block' : 'none';
        buktiInput.required = isTransfer;
        buktiInput.disabled = !isTransfer;
        sandboxInfo.classList.toggle('hidden', !isQris);
    }

    metodeSelect.addEventListener('change', updateMetode);
    updateMetode();
</script>
@endsection
