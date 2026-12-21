
@extends('layouts.dashboard')

@section('title', $kelolaAdmin ? 'Kelola Admin - KOSPOINT' : 'Semua Pengguna - KOSPOINT')

@section('content')
@php
    $filterRole = $kelolaAdmin
        ? ['admin' => 'Admin']
        : [
            'pemilik' => 'Pemilik Kos',
            'pencari' => 'Pencari Kos',
        ];
@endphp

<x-halaman-judul
    :judul="$kelolaAdmin ? 'Kelola Admin' : 'Semua Pengguna'"
    :sub="$kelolaAdmin
        ? 'Kelola akun administrator yang bertugas mengelola KOSPOINT.'
: 'Kelola akun pemilik kos dan pencari kos. Akun yang masih memiliki data terkait sebaiknya dinonaktifkan, bukan dihapus permanen.'"
>
    <a href="{{ route('admin.pengguna.create', $kelolaAdmin ? ['role' => 'admin'] : []) }}"
       class="kp-tombol">
        + {{ $kelolaAdmin ? 'Tambah Admin' : 'Tambah Pengguna' }}
    </a>
</x-halaman-judul>

{{-- Pencarian dan filter --}}
<form method="GET" class="kp-kartu mb-4 flex flex-col gap-2 p-3 sm:flex-row">
    <label for="q" class="sr-only">Cari pengguna</label>
    <input
        id="q"
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nama atau email..."
        class="kp-input sm:flex-1"
    >

    <label for="role" class="sr-only">Filter role</label>
    <select id="role" name="role" class="kp-input sm:w-44">
        <option value="">Semua role</option>

        @foreach ($filterRole as $nilai => $teks)
            <option value="{{ $nilai }}" @selected(request('role') === $nilai)>
                {{ $teks }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="kp-tombol">Cari</button>

    @if (request()->hasAny(['q', 'role']))
        <a href="{{ route('admin.pengguna.index', $kelolaAdmin ? ['role' => 'admin'] : []) }}"
           class="kp-tombol-sekunder">
            Reset
        </a>
    @endif
</form>

@if ($pengguna->isEmpty())
    <div class="rounded-2xl border border-dashed border-brand-200 bg-white px-6 py-12 text-center">
        <p class="font-semibold text-slate-800">Pengguna tidak ditemukan.</p>
        <p class="mt-1 text-sm text-slate-500">Coba gunakan kata kunci atau filter lain.</p>
    </div>
@else
    {{-- Tabel desktop --}}
    <div class="kp-kartu hidden overflow-hidden md:block">
        <table class="w-full text-left text-sm">
            <thead class="bg-surface text-xs font-bold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Nomor HP</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @foreach ($pengguna as $u)
                    <tr class="align-middle">
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                        </td>

                        <td class="px-4 py-3 text-slate-600">
                            {{ $u->nomor_hp ?: '-' }}
                        </td>

                        <td class="px-4 py-3">
                            @include('partials.status', ['nilai' => $u->role])
                        </td>

                        <td class="px-4 py-3">
                            @include('partials.status', ['nilai' => $u->status_akun])
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                @include('partials.aksi-baris', [
                                    'ubah' => route('admin.pengguna.edit', array_merge([$u->id], $kelolaAdmin ? ['role' => 'admin'] : [])),
                                    'hapus' => route('admin.pengguna.destroy', array_merge([$u->id], $kelolaAdmin ? ['role' => 'admin'] : [])),
'konfirmasi' => 'Hapus permanen akun '.$u->name.'? Data yang masih memiliki relasi tidak dapat dihapus. Jika akun masih memiliki data kos atau transaksi, nonaktifkan akun melalui menu Edit.',
                                ])
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tampilan mobile --}}
    <div class="space-y-3 md:hidden">
        @foreach ($pengguna as $u)
            <article class="kp-kartu p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900">{{ $u->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $u->email }}</p>
                    </div>

                    @include('partials.status', ['nilai' => $u->role])
                </div>

                <p class="mt-2 flex items-center gap-2 text-sm text-slate-600">
                    {{ $u->nomor_hp ?: '-' }}
                    <span>·</span>
                    @include('partials.status', ['nilai' => $u->status_akun])
                </p>

                <div class="mt-3">
                    @include('partials.aksi-baris', [
                        'ubah' => route('admin.pengguna.edit', array_merge([$u->id], $kelolaAdmin ? ['role' => 'admin'] : [])),
                        'hapus' => route('admin.pengguna.destroy', array_merge([$u->id], $kelolaAdmin ? ['role' => 'admin'] : [])),
                        'konfirmasi' => 'Hapus pengguna '.$u->name.'?',
                    ])
                </div>
            </article>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $pengguna->links() }}
    </div>
@endif
@endsection
