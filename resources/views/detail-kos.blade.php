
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

            {{-- INFORMASI UTAMA KOS --}}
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

            {{-- FOTO KOS --}}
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

            {{-- DESKRIPSI KOS --}}
            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Deskripsi Kos
                </h2>

                <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">
                    {{ $kos->deskripsi ?: 'Belum ada deskripsi kos.' }}
                </p>
            </div>

            {{-- ATURAN KOS --}}
            <div class="mt-8">
                <h2 class="text-xl font-bold text-slate-900">
                    Aturan Kos
                </h2>

                <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">
                    {{ $kos->aturan_kos ?: 'Belum ada aturan kos.' }}
                </p>
            </div>

            {{-- DAFTAR KAMAR DAN BOOKING --}}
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
                                    <th class="p-3">Booking</th>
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

                                        {{-- TOMBOL BOOKING --}}
                                        <td class="p-3">
                                            @if ($kamar->status_kamar === 'tersedia')
                                                @auth
                                                    @if (auth()->user()->isPencari())
                                                        <button
                                                            type="button"
                                                            onclick="document.getElementById('form-booking-{{ $kamar->id }}').classList.toggle('hidden')"
                                                            class="whitespace-nowrap rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">
                                                            Booking Sekarang
                                                        </button>
                                                    @else
                                                        <span class="text-sm text-slate-400">
                                                            Khusus pencari
                                                        </span>
                                                    @endif
                                                @else
                                                    <a href="{{ route('login') }}"
                                                       class="whitespace-nowrap rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">
                                                        Login untuk Booking
                                                    </a>
                                                @endauth
                                            @else
                                                <span class="text-sm font-semibold text-slate-400">
                                                    Tidak tersedia
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- FORM BOOKING SETIAP KAMAR --}}
                                    @if (
                                        $kamar->status_kamar === 'tersedia'
                                        && auth()->check()
                                        && auth()->user()->isPencari()
                                    )
                                        <tr id="form-booking-{{ $kamar->id }}"
                                            class="hidden bg-green-50">
                                            <td colspan="6" class="p-4">

                                                <div class="mb-4">
                                                    <h3 class="font-bold text-green-800">
                                                        Form Booking Kamar {{ $kamar->nomor_kamar }}
                                                    </h3>

                                                    <p class="mt-1 text-sm text-slate-600">
                                                        Lengkapi data berikut untuk mengajukan booking.
                                                    </p>
                                                </div>

                                                <form action="{{ route('booking.store', $kamar->id) }}"
                                                      method="POST"
                                                      class="grid gap-4 sm:grid-cols-3">
                                                    @csrf

                                                    <div>
                                                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                            Tanggal Masuk
                                                        </label>

                                                        <input
                                                            type="date"
                                                            name="tanggal_masuk_rencana"
                                                            min="{{ date('Y-m-d') }}"
                                                            value="{{ old('tanggal_masuk_rencana') }}"
                                                            required
                                                            class="w-full rounded-lg border border-slate-300 p-2">
                                                    </div>

                                                    <div>
                                                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                            Lama Sewa (Bulan)
                                                        </label>

                                                        <input
                                                            type="number"
                                                            name="lama_sewa_bulan"
                                                            min="1"
                                                            max="36"
                                                            value="{{ old('lama_sewa_bulan', 1) }}"
                                                            required
                                                            class="w-full rounded-lg border border-slate-300 p-2">
                                                    </div>

                                                    <div>
                                                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                            Catatan (Opsional)
                                                        </label>

                                                        <input
                                                            type="text"
                                                            name="catatan_pencari"
                                                            maxlength="1000"
                                                            value="{{ old('catatan_pencari') }}"
                                                            placeholder="Tulis catatan..."
                                                            class="w-full rounded-lg border border-slate-300 p-2">
                                                    </div>

                                                    <div class="sm:col-span-3">
                                                        <button
                                                            type="submit"
                                                            class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800">
                                                            Kirim Pengajuan Booking
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- INFORMASI PEMILIK --}}
            <div class="mt-8 border-t pt-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Informasi Pemilik
                </h2>

                <p class="mt-3 text-slate-600">
                    {{ $kos->pemilik?->name ?? 'Pemilik kos' }}
                </p>

                {{-- FITUR FAVORIT --}}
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
                    <a href="{{ route('cari-kos') }}"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-green-50 px-5 py-3 font-semibold text-green-700 hover:bg-green-100">
                        <span>&larr;</span>
                        Cari Kos Lain
                    </a>
                @endauth

                {{-- WHATSAPP PEMILIK --}}
                @if ($kos->nomor_whatsapp)
                    <a
                        href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $kos->nomor_whatsapp)) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="kp-tombol mt-4 inline-block px-6 py-3"
                    >
                        Hubungi Pemilik melalui WhatsApp
                    </a>
                @endif
            </div>

        </div>
    </div>
</section>
@endsection

{{-- STYLE PETA --}}
@push('styles')
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

{{-- SCRIPT PETA --}}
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
