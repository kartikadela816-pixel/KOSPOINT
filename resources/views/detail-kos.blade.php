 @extends('layouts.app')

@section('title', 'Detail Kos - KOSPOINT')

@section('content')
<section class="bg-slate-50 py-10">
    <div class="mx-auto max-w-6xl px-4">

        <a href="{{ route('cari-kos') }}"
           class="font-semibold text-green-700 hover:text-green-800">
            &larr; Kembali ke pencarian
        </a>

        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">

            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="kp-lencana capitalize">
                        {{ $kos->jenis_kos }}
                    </span>

                    <h1 class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ $kos->nama_kos }}
                    </h1>

                    <p class="mt-3 text-slate-600">
                        {{ $kos->alamat }}
                    </p>
                </div>

                <div class="rounded-xl bg-green-50 p-4">
                    <p class="text-sm text-green-700">Harga mulai dari</p>
                    <p class="text-xl font-extrabold text-green-800">
                        @if ($kos->kamar->isNotEmpty())
                            Rp {{ number_format($kos->kamar->min('harga_per_bulan'), 0, ',', '.') }}
                        @else
                            Belum tersedia
                        @endif
                    </p>
                    <p class="text-xs text-slate-500">per bulan</p>
                </div>
            </div>

            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Foto Kos
                </h2>

                @if ($kos->fotoKos->isNotEmpty())
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($kos->fotoKos as $foto)
                            <img
                                src="{{ asset($foto->url_foto) }}"
                                alt="Foto {{ $kos->nama_kos }}"
                                class="h-56 w-full rounded-xl object-cover"
                            >
                        @endforeach
                    </div>
                @else
                    <div class="mt-4 flex h-48 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        Foto kos belum tersedia.
                    </div>
                @endif
            </div>
            {{-- LOKASI KOS --}}
            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Lokasi Kos
                </h2>

                <p class="mt-2 text-slate-600">
                    {{ $kos->alamat }}
                </p>

                @if ($kos->latitude && $kos->longitude)
                    <div id="peta-detail-kos"
                         class="mt-4 h-[400px] w-full overflow-hidden rounded-xl border border-slate-200">
                    </div>

                    <a href="https://www.google.com/maps?q={{ $kos->latitude }},{{ $kos->longitude }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-4 inline-flex rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                        Buka Lokasi di Google Maps
                    </a>
                @else
                    <div class="mt-4 rounded-xl bg-yellow-50 p-4 text-sm text-yellow-800">
                        Lokasi kos belum tersedia di peta.
                    </div>
                @endif
            </div>

            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Deskripsi Kos
                </h2>
                <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">
                    {{ $kos->deskripsi ?: 'Belum ada deskripsi kos.' }}
                </p>
            </div>

            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Aturan Kos
                </h2>
                <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">
                    {{ $kos->aturan_kos ?: 'Belum ada aturan kos.' }}
                </p>
            </div>

            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Daftar Kamar
                </h2>

                @if ($kos->kamar->isEmpty())
                    <p class="mt-4 text-slate-500">
                        Belum ada kamar yang ditambahkan.
                    </p>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-green-50 text-slate-700">
                                <tr>
                                    <th class="p-3">Nomor</th>
                                    <th class="p-3">Tipe</th>
                                    <th class="p-3">Harga/Bulan</th>
                                    <th class="p-3">Kamar Mandi</th>
                                    <th class="p-3">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($kos->kamar as $kamar)
                                    <tr class="border-b">
                                        <td class="p-3">
                                            {{ $kamar->nomor_kamar }}
                                        </td>
                                        <td class="p-3">
                                            {{ $kamar->nama_kamar ?: '-' }}
                                        </td>
                                        <td class="p-3 font-semibold">
                                            Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                                        </td>
                                        <td class="p-3 capitalize">
                                            {{ $kamar->jenis_kamar_mandi }}
                                        </td>
                                        <td class="p-3 capitalize">
                                            {{ $kamar->status_kamar }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="mt-8 border-t pt-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Informasi Pemilik
                </h2>

                <p class="mt-3 text-slate-600">
                    {{ $kos->pemilik?->name ?? 'Pemilik kos' }}
                </p>

                                    @auth
                        @if (auth()->user()->isPencari())
                            @if ($sudahFavorit)
                                @php
                                    $favoriteId = auth()->user()
                                        ->favorites()
                                        ->where('kos_id', $kos->id)
                                        ->value('id');
                                @endphp

                                <form action="{{ route('favorit.destroy', $favoriteId) }}"
                                      method="POST"
                                      class="mt-4">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-xl bg-red-50 px-5 py-3 font-semibold text-red-700 hover:bg-red-100">
                                        ♥ Hapus dari Favorit
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('favorit.store', $kos->id) }}"
                                      method="POST"
                                      class="mt-4">
                                    @csrf

                                    <button type="submit"
                                            class="rounded-xl bg-green-50 px-5 py-3 font-semibold text-green-700 hover:bg-green-100">
                                        ♡ Simpan ke Favorit
                                    </button>
                                </form>
                            @endif
                        @else
                            <p class="mt-4 text-sm text-slate-500">
                                Fitur favorit hanya tersedia untuk pencari kos.
                            </p>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="mt-4 inline-block rounded-xl bg-green-50 px-5 py-3 font-semibold text-green-700 hover:bg-green-100">
                            Login untuk Simpan Favorit
                        </a>
                    @endauth

                @if ($kos->nomor_whatsapp)
                    <a
                        href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $kos->nomor_whatsapp)) }}"
                        target="_blank"
                        rel="noopener"
                        class="kp-tombol mt-4 inline-block px-6 py-3"
                    >
                        Hubungi Pemilik melalui WhatsApp
                    </a>
                @endif
            </div>

        </div>
    </div>
</section>
@push('styles')
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @if ($kos->latitude && $kos->longitude)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const latitude = {{ (float) $kos->latitude }};
                const longitude = {{ (float) $kos->longitude }};

                const peta = L.map('peta-detail-kos').setView(
                    [latitude, longitude], 16
                );

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(peta);

                L.marker([latitude, longitude])
                    .addTo(peta)
                    .bindPopup(@json($kos->nama_kos))
                    .openPopup();
            });
        </script>
    @endif
@endpush
@endsection