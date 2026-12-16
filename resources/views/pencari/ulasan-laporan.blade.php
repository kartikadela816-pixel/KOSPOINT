
@extends('layouts.dashboard')

@section('title', 'Ulasan dan Laporan')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Ulasan dan Laporan</h1>
        <p class="mt-1 text-sm text-gray-500">
            Berikan penilaian terhadap kos dan sampaikan laporan jika terdapat masalah.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-100 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg bg-red-100 p-4 text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- BAGIAN ULASAN --}}
    <section id="bagian-ulasan" class="space-y-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Berikan Ulasan</h2>
            <p class="mt-1 text-sm text-gray-500">
                Berikan penilaian terhadap kos yang pernah Anda sewa.
            </p>

            @php
                $rentalsBelumDiulas = $rentals->filter(function ($rental) {
                    return $rental->reviews->isEmpty();
                });
            @endphp

            @if($rentalsBelumDiulas->isNotEmpty())
                <form action="{{ route('reviews.store') }}" method="POST" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label for="id_sewa" class="mb-1 block text-sm font-medium text-gray-700">
                            Pilih Sewa
                        </label>
                        <select name="id_sewa" id="id_sewa" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            <option value="">-- Pilih sewa --</option>
                            @foreach($rentalsBelumDiulas as $rental)
                                <option value="{{ $rental->id }}"
                                    {{ old('id_sewa') == $rental->id ? 'selected' : '' }}>
                                    {{ $rental->kamar->kos->nama_kos ?? 'Kos' }}
                                    - Kamar {{ $rental->kamar->nomor_kamar ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rating" class="mb-1 block text-sm font-medium text-gray-700">
                            Rating
                        </label>
                        <select name="rating" id="rating" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            <option value="">-- Pilih rating --</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}"
                                    {{ old('rating') == $i ? 'selected' : '' }}>
                                    {{ $i }} / 5
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label for="ulasan" class="mb-1 block text-sm font-medium text-gray-700">
                            Ulasan
                        </label>
                        <textarea name="ulasan" id="ulasan" rows="4"
                            placeholder="Ceritakan pengalaman Anda selama menyewa kos..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('ulasan') }}</textarea>
                    </div>

                    <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2 text-white hover:bg-green-800">
                        Kirim Ulasan
                    </button>
                </form>
            @else
                <p class="mt-4 rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                    Belum ada sewa yang tersedia untuk diberi ulasan.
                </p>
            @endif
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">Riwayat Ulasan</h2>

            @forelse($reviews as $review)
                <div class="border-b border-gray-100 py-4 last:border-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <strong class="text-gray-800">
                            {{ $review->rental->kamar->kos->nama_kos ?? 'Kos' }}
                        </strong>
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                            {{ ucfirst($review->status_ulasan) }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-600">
                        Rating: {{ $review->rating }} / 5
                    </p>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $review->ulasan ?: 'Tidak ada komentar.' }}
                    </p>

                    @if($review->catatan_admin)
                        <p class="mt-2 text-sm text-gray-500">
                            Catatan Admin: {{ $review->catatan_admin }}
                        </p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500">Anda belum memiliki ulasan.</p>
            @endforelse
        </div>
    </section>

    {{-- BAGIAN LAPORAN --}}
    <section id="bagian-laporan" class="space-y-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Kirim Laporan Baru</h2>
            <p class="mt-1 text-sm text-gray-500">
                Sampaikan masalah yang Anda temukan pada kos.
            </p>

            <form action="{{ route('reports.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="id_kos" class="mb-1 block text-sm font-medium text-gray-700">
                        Pilih Kos
                    </label>
                    <select name="id_kos" id="id_kos" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                        <option value="">-- Pilih Kos --</option>
                        @foreach($kos as $item)
                            <option value="{{ $item->id }}"
                                {{ old('id_kos') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kos }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jenis_laporan" class="mb-1 block text-sm font-medium text-gray-700">
                        Jenis Laporan
                    </label>
                    <select name="jenis_laporan" id="jenis_laporan" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                        <option value="">-- Pilih Jenis Laporan --</option>
                        @foreach(['Fasilitas', 'Kebersihan', 'Keamanan', 'Pelayanan', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}"
                                {{ old('jenis_laporan') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="keterangan" class="mb-1 block text-sm font-medium text-gray-700">
                        Keterangan
                    </label>
                    <textarea name="keterangan" id="keterangan" rows="4" required
                        placeholder="Jelaskan masalah yang ingin dilaporkan..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit"
                    class="rounded-lg bg-green-700 px-5 py-2 text-white hover:bg-green-800">
                    Kirim Laporan
                </button>
            </form>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">Riwayat Laporan</h2>

            @if($reports->isEmpty())
                <p class="text-sm text-gray-500">Belum ada laporan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[650px] text-left text-sm">
                        <thead class="bg-green-50 text-green-800">
                            <tr>
                                <th class="p-3">No.</th>
                                <th class="p-3">Nama Kos</th>
                                <th class="p-3">Jenis Laporan</th>
                                <th class="p-3">Keterangan</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Catatan Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                                <tr class="border-b border-gray-100">
                                    <td class="p-3">{{ $loop->iteration }}</td>
                                    <td class="p-3">{{ $report->kos->nama_kos ?? '-' }}</td>
                                    <td class="p-3">{{ $report->jenis_laporan }}</td>
                                    <td class="p-3">{{ $report->keterangan }}</td>
                                    <td class="p-3">
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                            {{ ucfirst($report->status_laporan) }}
                                        </span>
                                    </td>
                                    <td class="p-3">{{ $report->catatan_admin ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
