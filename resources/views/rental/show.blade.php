
@extends('layouts.app')

@section('title', 'Detail Sewa - KOSPOINT')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">

    <a href="{{ route('rental.index') }}"
       class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 transition hover:text-brand-900">
        &larr; Kembali ke Daftar Sewa
    </a>

    <x-halaman-judul
        judul="Detail Sewa"
        sub="Informasi lengkap masa sewa dan riwayat pengajuan perpanjangan."
    />

    <section class="kp-kartu p-5 sm:p-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900">Informasi Penyewaan</h2>
            <span class="kp-lencana">{{ ucfirst($rental->status_sewa) }}</span>
        </div>

        <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <dt class="text-sm text-slate-500">Nomor Kamar</dt>
                <dd class="mt-1 font-semibold">{{ $rental->kamar->nomor_kamar ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Nama Penyewa</dt>
                <dd class="mt-1 font-semibold">{{ $rental->pencari->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Harga per Bulan</dt>
                <dd class="mt-1 font-semibold">Rp {{ number_format($rental->harga_per_bulan, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Tanggal Mulai</dt>
                <dd class="mt-1 font-semibold">{{ $rental->tanggal_mulai?->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Tanggal Selesai</dt>
                <dd class="mt-1 font-semibold">{{ $rental->tanggal_selesai?->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Uang Jaminan</dt>
                <dd class="mt-1 font-semibold">Rp {{ number_format($rental->uang_jaminan, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </section>

    <section class="kp-kartu mt-6 p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-slate-900">Riwayat Perpanjangan Masa Sewa</h2>
            <p class="mt-1 text-sm text-slate-500">Daftar pengajuan perpanjangan yang pernah dilakukan.</p>
        </div>

        @forelse ($rental->extensions as $extension)
            @php
                $warnaExtension = [
                    'diajukan' => 'bg-amber-50 text-amber-800 ring-amber-200',
                    'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
                    'disetujui' => 'bg-blue-50 text-blue-800 ring-blue-200',
                    'selesai' => 'bg-brand-50 text-brand-800 ring-brand-200',
                ][$extension->status_perpanjangan] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
            @endphp

            <article class="mb-4 rounded-xl border border-slate-200 bg-white p-4 last:mb-0 sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-900">Pengajuan #{{ $extension->id }}</p>
                        <p class="mt-1 text-xs text-slate-500">Riwayat perpanjangan sewa</p>
                    </div>
                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold ring-1 {{ $warnaExtension }}">
                        {{ ucfirst($extension->status_perpanjangan) }}
                    </span>
                </div>

                <div class="mt-5 grid gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal selesai sebelumnya</p>
                        <p class="mt-1 font-semibold">{{ $extension->tanggal_selesai_sebelumnya?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal selesai yang diminta</p>
                        <p class="mt-1 font-semibold">{{ $extension->tanggal_selesai_diminta?->format('d M Y') ?? '-' }}</p>
                    </div>
                </div>

                @if ($extension->catatan_pencari)
                    <div class="mt-4">
                        <p class="text-sm font-semibold text-slate-700">Catatan Penyewa</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-600">{{ $extension->catatan_pencari }}</p>
                    </div>
                @endif

                @if ($extension->catatan_pemilik)
                    <div class="mt-4">
                        <p class="text-sm font-semibold text-slate-700">Catatan Pemilik</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-600">{{ $extension->catatan_pemilik }}</p>
                    </div>
                @endif

                @if ($extension->tanggal_ditanggapi)
                    <p class="mt-4 text-xs text-slate-500">
                        Ditanggapi pada: {{ $extension->tanggal_ditanggapi->format('d M Y, H:i') }}
                    </p>
                @endif

                @if ($extension->status_perpanjangan === 'disetujui')
                    <div class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
                        Pengajuan telah disetujui. Silakan lanjutkan pembayaran perpanjangan.
                    </div>
                @elseif ($extension->status_perpanjangan === 'selesai')
                    <div class="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                        Perpanjangan selesai dan pembayaran telah dikonfirmasi.
                    </div>
                @elseif ($extension->status_perpanjangan === 'ditolak')
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        Pengajuan perpanjangan ini ditolak oleh pemilik kos.
                    </div>
                @endif

                @if (auth()->user()->isPemilik() && $extension->status_perpanjangan === 'diajukan')
                    <div class="mt-5 border-t border-slate-200 pt-5">
                        <p class="mb-3 font-semibold text-slate-800">Tanggapi Pengajuan</p>
                        <div class="flex flex-wrap gap-3">
                            <form action="{{ route('rental.perpanjangan.terima', $rental->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menyetujui perpanjangan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="kp-tombol">Setujui Perpanjangan</button>
                            </form>

                            <form action="{{ route('rental.perpanjangan.tolak', $rental->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menolak perpanjangan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-xl bg-red-50 px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                                    Tolak Perpanjangan
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-xl bg-slate-50 px-5 py-10 text-center">
                <h3 class="font-bold text-slate-800">Belum Ada Riwayat Perpanjangan</h3>
                <p class="mt-2 text-sm text-slate-500">Pengajuan perpanjangan masa sewa akan muncul di sini.</p>
            </div>
        @endforelse
    </section>

    @php
        $extensionDisetujui = $rental->extensions
            ->where('status_perpanjangan', 'disetujui')
            ->sortByDesc('id')
            ->first();
    @endphp

    @if (auth()->user()->isPencari()
        && (int) $rental->id_pencari === (int) auth()->id()
        && $rental->status_sewa === 'aktif')

        @if ($extensionDisetujui)
            <section class="kp-kartu mt-6 p-5 sm:p-6">
                <h2 class="text-lg font-bold text-slate-900">Pembayaran Perpanjangan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Pengajuan perpanjangan telah disetujui pemilik kos. Silakan lanjutkan pembayaran.
                </p>
                <a href="{{ route('rental.extension.payment.create', [$rental->id, $extensionDisetujui->id]) }}"
                   class="mt-4 inline-block rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                    Bayar Perpanjangan
                </a>
            </section>
        @elseif (!$rental->extensions->contains(fn ($extension) =>
            in_array($extension->status_perpanjangan, ['diajukan', 'disetujui'])
        ))
            <section class="kp-kartu mt-6 p-5 sm:p-6">
                <h2 class="text-lg font-bold text-slate-900">Ajukan Perpanjangan Masa Sewa</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Pilih tanggal selesai baru yang lebih lama dari tanggal selesai saat ini.
                </p>

                <form action="{{ route('rental.perpanjangan.ajukan', $rental->id) }}"
                      method="POST" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="tanggal_selesai_diminta" class="kp-label">Tanggal Selesai yang Baru</label>
                        <input type="date" id="tanggal_selesai_diminta"
                               name="tanggal_selesai_diminta"
                               min="{{ $rental->tanggal_selesai->copy()->addDay()->format('Y-m-d') }}"
                               value="{{ old('tanggal_selesai_diminta') }}"
                               required class="kp-input">
                        @error('tanggal_selesai_diminta')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan_pencari" class="kp-label">Catatan (Opsional)</label>
                        <textarea id="catatan_pencari" name="catatan_pencari"
                                  rows="3" maxlength="2000" class="kp-input"
                                  placeholder="Tuliskan catatan untuk pemilik kos...">{{ old('catatan_pencari') }}</textarea>
                        @error('catatan_pencari')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="kp-tombol">Ajukan Perpanjangan</button>
                </form>
            </section>
        @endif
    @endif

</div>
@endsection
