@extends('layouts.app')

@section('title', 'Peta Kos - KOSPOINT')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    <div class="mb-6">
        <p class="text-sm font-semibold text-green-700">Jelajahi lokasi kos</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-800">Peta Kos KOSPOINT</h1>
        <p class="mt-2 text-slate-600">
            Temukan lokasi kos dan lihat informasi lengkapnya melalui peta.
        </p>
    </div>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">
            Menampilkan {{ $kos->count() }} kos yang memiliki koordinat.
        </p>
        <a href="{{ route('cari-kos') }}"
           class="rounded-xl bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">
            Cari Kos
        </a>
    </div>

    <div id="peta-kos"
         class="h-[550px] w-full overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
    </div>

    @if ($kos->isEmpty())
        <div class="mt-4 rounded-xl bg-yellow-50 p-4 text-sm text-yellow-800">
            Belum ada kos yang memiliki koordinat lokasi.
        </div>
    @endif
</div>

@push('styles')
<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
       @php
        $dataPeta = $kos->map(function ($item) {
        return [
            'id' => $item->id,
            'nama' => $item->nama_kos,
            'jenis' => $item->jenis_kos,
            'alamat' => $item->alamat,
            'latitude' => (float) $item->latitude,
            'longitude' => (float) $item->longitude,
            'harga' => $item->harga_mulai,
            'detail' => route('detail-kos', $item->id),
        ];
    })->values();
    @endphp

    const dataKos = {{ Illuminate\Support\Js::from($dataPeta) }};

        const peta = L.map('peta-kos').setView([-8.2192320, 114.3693390], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(peta);

        const batasLokasi = [];

        dataKos.forEach(function (kos) {
            const penanda = L.marker([
                kos.latitude,
                kos.longitude
            ]).addTo(peta);

            const harga = kos.harga
                ? 'Rp ' + Number(kos.harga).toLocaleString('id-ID') + ' / bulan'
                : 'Harga belum tersedia';

            const isiPopup = `
                <div style="min-width:190px">
                    <strong>${escapeHtml(kos.nama)}</strong>
                    <p style="margin:5px 0">${escapeHtml(kos.alamat)}</p>
                    <p style="margin:5px 0">${escapeHtml(kos.jenis)}</p>
                    <p style="margin:5px 0;font-weight:bold">${harga}</p>
                    <a href="${kos.detail}"
                       style="display:inline-block;margin-top:8px;color:#15803d;font-weight:bold">
                        Lihat Detail Kos
                    </a>
                </div>
            `;

            penanda.bindPopup(isiPopup);
            batasLokasi.push([kos.latitude, kos.longitude]);
        });

        if (batasLokasi.length > 1) {
            peta.fitBounds(batasLokasi, { padding: [40, 40] });
        } else if (batasLokasi.length === 1) {
            peta.setView(batasLokasi[0], 16);
        }

        function escapeHtml(teks) {
            return String(teks).replace(/[&<>"']/g, function (karakter) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[karakter];
            });
        }
    });
</script>
@endpush
@endsection