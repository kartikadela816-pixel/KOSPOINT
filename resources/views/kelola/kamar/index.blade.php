```blade
@extends('layouts.dashboard')

@section('title', ($prefix === 'admin' ? 'Manajemen Kamar' : 'Kamar Saya').' — KOSPOINT')

@section('content')
<x-halaman-judul :judul="$prefix === 'admin' ? 'Manajemen Kamar' : 'Kamar Saya'"
                 :sub="$prefix === 'admin' ? 'Kelola seluruh kamar dari kos yang terdaftar.' : 'Kelola kamar dari kos milik Anda.'">
    <a href="{{ route($prefix.'.kos.index') }}" class="kp-tombol">Lihat Daftar Kos</a>
</x-halaman-judul>

{{-- Statistik kamar --}}
<div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
    @foreach ([
        'total' => 'Total Kamar',
        'tersedia' => 'Tersedia',
        'dipesan' => 'Dipesan',
        'terisi' => 'Terisi',
        'nonaktif' => 'Nonaktif',
    ] as $key => $label)
        <div class="kp-kartu p-4">
            <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $statistik[$key] }}</p>
        </div>
    @endforeach
</div>

{{-- Filter dan pencarian --}}
<form method="GET" class="kp-kartu mb-4 flex flex-col gap-2 p-3 sm:flex-row">
    <label for="q" class="sr-only">Cari kamar</label>
    <input id="q" type="search" name="q" value="{{ request('q') }}"
           placeholder="Cari nomor kamar, nama kamar, atau kos..."
           class="kp-input sm:flex-1">

    <label for="kos_id" class="sr-only">Pilih kos</label>
    <select id="kos_id" name="kos_id" class="kp-input sm:w-48">
        <option value="">Semua kos</option>
        @foreach ($daftarKos as $itemKos)
            <option value="{{ $itemKos->id }}" @selected((string) request('kos_id') === (string) $itemKos->id)>
                {{ $itemKos->nama_kos }}
            </option>
        @endforeach
    </select>

    <label for="status" class="sr-only">Status kamar</label>
    <select id="status" name="status" class="kp-input sm:w-40">
        <option value="">Semua status</option>
        @foreach ([
            'tersedia' => 'Tersedia',
            'dipesan' => 'Dipesan',
            'terisi' => 'Terisi',
            'nonaktif' => 'Nonaktif',
        ] as $nilai => $teks)
            <option value="{{ $nilai }}" @selected(request('status') === $nilai)>
                {{ $teks }}
            </option>
        @endforeach
    </select>

    <button class="kp-tombol">Cari</button>

    @if (request()->hasAny(['q', 'kos_id', 'status']))
        <a href="{{ route($prefix.'.kamar.index') }}" class="kp-tombol-sekunder">Reset</a>
    @endif
</form>

@if ($kamar->isEmpty())
    <div class="rounded-2xl border border-dashed border-brand-200 bg-white px-6 py-12 text-center">
        <p class="font-semibold text-slate-800">Belum ada kamar.</p>
        <p class="mt-1 text-sm text-slate-600">
            Tambahkan kamar melalui halaman detail kos.
        </p>
        <a href="{{ route($prefix.'.kos.index') }}" class="kp-tombol mt-4 inline-flex">
            Lihat Daftar Kos
        </a>
    </div>
@else
    {{-- Tabel desktop --}}
    <div class="kp-kartu hidden overflow-hidden md:block">
        <table class="w-full text-left text-sm">
            <thead class="bg-surface text-xs font-bold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kamar</th>
                    <th class="px-4 py-3">Kos</th>
                    @if ($prefix === 'admin')
                        <th class="px-4 py-3">Pemilik</th>
                    @endif
                    <th class="px-4 py-3">Harga/Bulan</th>
                    <th class="px-4 py-3">Kamar Mandi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($kamar as $item)
                    <tr class="align-middle">
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ $item->nomor_kamar }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $item->nama_kamar ?: 'Tanpa nama' }}
                            </p>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route($prefix.'.kos.show', $item->id_kos) }}"
                               class="font-medium text-slate-700 hover:text-brand-700">
                                {{ $item->kos->nama_kos }}
                            </a>
                        </td>
                        @if ($prefix === 'admin')
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->kos->pemilik?->name ?? '-' }}
                            </td>
                        @endif
                        <td class="px-4 py-3 text-slate-600">
                            Rp{{ number_format($item->harga_per_bulan, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 capitalize text-slate-600">
                            {{ $item->jenis_kamar_mandi }}
                        </td>
                        <td class="px-4 py-3">
                            @include('partials.status', ['nilai' => $item->status_kamar])
                        </td>
                        <td class="px-4 py-3">
<div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                @include('partials.aksi-baris', [
                                    'ubah' => route($prefix.'.kamar.edit', $item->id),
                                    'hapus' => route($prefix.'.kamar.destroy', $item->id),
                                    'konfirmasi' => 'Hapus kamar '.$item->nomor_kamar.'?',
                                ])
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Kartu mobile --}}
    <div class="space-y-3 md:hidden">
        @foreach ($kamar as $item)
            <article class="kp-kartu p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-900">
                            Kamar {{ $item->nomor_kamar }}
                        </p>
                        <p class="mt-0.5 text-sm text-slate-500">
                            {{ $item->nama_kamar ?: 'Tanpa nama' }}
                        </p>
                    </div>
                    @include('partials.status', ['nilai' => $item->status_kamar])
                </div>

                <a href="{{ route($prefix.'.kos.show', $item->id_kos) }}"
                   class="mt-3 block text-sm font-medium text-brand-700">
                    {{ $item->kos->nama_kos }}
                </a>

                <div class="mt-2 space-y-1 text-sm text-slate-600">
                    <p>Harga: Rp{{ number_format($item->harga_per_bulan, 0, ',', '.') }}/bulan</p>
                    <p>Kamar mandi: {{ ucfirst($item->jenis_kamar_mandi) }}</p>
                    @if ($prefix === 'admin')
                        <p>Pemilik: {{ $item->kos->pemilik?->name ?? '-' }}</p>
                    @endif
                </div>

<div class="mt-3 flex items-center justify-end gap-2">
                    @include('partials.aksi-baris', [
                        'ubah' => route($prefix.'.kamar.edit', $item->id),
                        'hapus' => route($prefix.'.kamar.destroy', $item->id),
                        'konfirmasi' => 'Hapus kamar '.$item->nomor_kamar.'?',
                    ])
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-4">{{ $kamar->links() }}</div>
@endif
@endsection
```