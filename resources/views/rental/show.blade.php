
@extends('booking.layout')
@section('title', 'Detail Sewa')

@section('content')
<a href="{{ route('rental.index') }}" class="text-emerald-700">&larr; Kembali</a>
<h1 class="text-2xl font-bold my-4">Detail Sewa</h1>

@if(session('success'))
    <div class="bg-emerald-100 text-emerald-800 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="bg-white p-6 rounded shadow">
    <dl class="grid md:grid-cols-2 gap-4">
        <div>
            <dt class="text-gray-500 text-sm">Kamar</dt>
            <dd class="font-semibold">{{ $rental->kamar->nomor_kamar ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Penyewa</dt>
            <dd class="font-semibold">{{ $rental->pencari->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Mulai</dt>
            <dd class="font-semibold">{{ $rental->tanggal_mulai->format('d M Y') }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Selesai</dt>
            <dd class="font-semibold">{{ $rental->tanggal_selesai->format('d M Y') }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Harga per bulan</dt>
            <dd class="font-semibold">Rp {{ number_format($rental->harga_per_bulan, 0, ',', '.') }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Uang jaminan</dt>
            <dd class="font-semibold">Rp {{ number_format($rental->uang_jaminan, 0, ',', '.') }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Status sewa</dt>
            <dd class="font-semibold">{{ ucfirst($rental->status_sewa) }}</dd>
        </div>
        <div>
            <dt class="text-gray-500 text-sm">Perpanjangan</dt>
            <dd class="font-semibold">
                {{ ucfirst(str_replace('_', ' ', $rental->status_perpanjangan)) }}
            </dd>
        </div>
    </dl>
</div>

{{-- BAGIAN PERPANJANGAN UNTUK PENYEWA --}}
@if(auth()->user()->isPencari()
    && (int) $rental->id_pencari === (int) auth()->id()
    && $rental->status_sewa === 'aktif')

    <div class="bg-white p-6 rounded shadow mt-6">
        <h2 class="text-lg font-bold text-emerald-800 mb-2">
            Perpanjangan Masa Sewa
        </h2>

        @if($rental->status_perpanjangan === 'diajukan')
            <p class="text-amber-700 bg-amber-50 p-3 rounded">
                Pengajuan perpanjangan sedang menunggu persetujuan pemilik.
            </p>
            <p class="mt-3 text-sm text-gray-600">
                Tanggal selesai yang diminta:
                <strong>{{ $rental->tanggal_selesai_diminta?->format('d M Y') ?? '-' }}</strong>
            </p>
        @else
            @if($rental->status_perpanjangan === 'ditolak')
                <p class="text-red-700 bg-red-50 p-3 rounded mb-4">
                    Pengajuan sebelumnya ditolak. Kamu dapat mengajukan kembali.
                </p>
           @elseif($rental->status_perpanjangan === 'disetujui')
    <p class="text-emerald-700 bg-emerald-50 p-3 rounded mb-4">
        Perpanjangan telah disetujui pemilik. Silakan lanjutkan pembayaran.
    </p>

    @php
        $extensionDisetujui = $rental->extensions
            ->where('status_perpanjangan', 'disetujui')
            ->sortByDesc('id')
            ->first();
    @endphp

    @if($extensionDisetujui)
        <a href="{{ route('rental.extension.payment.create', [
            $rental->id,
            $extensionDisetujui->id
        ]) }}"
           class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg mb-4">
            Bayar Perpanjangan
        </a>
    @endif
@endif

@if($rental->status_perpanjangan !== 'disetujui')

            <form action="{{ route('rental.perpanjangan.ajukan', $rental->id) }}"
                  method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="tanggal_selesai_diminta"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal selesai yang baru
                    </label>
                    <input type="date"
                           id="tanggal_selesai_diminta"
                           name="tanggal_selesai_diminta"
                           min="{{ $rental->tanggal_selesai->copy()->addDay()->format('Y-m-d') }}"
                           value="{{ old('tanggal_selesai_diminta') }}"
                           required
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-500">
                </div>

                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg">
                    Ajukan Perpanjangan
                </button>
            </form>
 @endif
        @endif
    </div>
@endif

{{-- BAGIAN PERSETUJUAN UNTUK PEMILIK --}}
@if(auth()->user()->isPemilik()
    && $rental->status_sewa === 'aktif'
    && $rental->status_perpanjangan === 'diajukan')

    <div class="bg-white p-6 rounded shadow mt-6">
        <h2 class="text-lg font-bold text-emerald-800 mb-3">
            Pengajuan Perpanjangan dari Penyewa
        </h2>

        <p class="text-gray-600 mb-4">
            Penyewa meminta masa sewa diperpanjang sampai:
            <strong class="text-emerald-700">
                {{ $rental->tanggal_selesai_diminta?->format('d M Y') ?? '-' }}
            </strong>
        </p>

        <div class="flex flex-wrap gap-3">
            <form action="{{ route('rental.perpanjangan.terima', $rental->id) }}"
                  method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg">
                    Setujui
                </button>
            </form>

            <form action="{{ route('rental.perpanjangan.tolak', $rental->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menolak perpanjangan ini?')">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                    Tolak
                </button>
            </form>
        </div>
    </div>
@endif
@endsection