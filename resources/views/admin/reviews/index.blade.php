@extends('layouts.dashboard')

@section('title', 'Kelola Ulasan')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Kelola Ulasan</h1>
        <p class="mt-1 text-sm text-slate-500">
            Pantau dan moderasi ulasan yang dikirim oleh pencari kos.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">Daftar Ulasan Pengguna</h2>
            <p class="mt-1 text-sm text-slate-500">
                Periksa rating, isi ulasan, dan tentukan apakah ulasan ditampilkan.
            </p>
        </div>

        <div class="p-5">

            @if ($reviews->isEmpty())
                <div class="rounded-xl bg-slate-50 px-4 py-10 text-center">
                    <p class="font-medium text-slate-600">Belum ada ulasan.</p>
                    <p class="mt-1 text-sm text-slate-500">
                        Ulasan dari pencari akan muncul di halaman ini.
                    </p>
                </div>
            @else
                <div class="space-y-5">

                    @foreach ($reviews as $review)
                        <div class="rounded-xl border border-slate-200 p-5">

                            <div class="flex flex-wrap items-start justify-between gap-3">

                                <div>
                                    <h3 class="font-semibold text-slate-800">
                                        {{ $review->rental->pencari->name ?? 'Pengguna tidak tersedia' }}
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        {{ $review->rental->pencari->email ?? '-' }}
                                    </p>

                                    <p class="mt-2 text-sm text-slate-600">
                                        Kos:
                                        <span class="font-medium text-slate-800">
                                            {{ $review->rental->kamar->kos->nama_kos ?? '-' }}
                                        </span>
                                    </p>

                                    <p class="text-sm text-slate-600">
                                        Sewa:
                                        <span class="font-medium text-slate-800">
                                            #{{ $review->id_sewa }}
                                        </span>
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold text-amber-500">
                                        {{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        {{ $review->rating }}/5
                                    </p>
                                </div>

                            </div>

                            <div class="mt-4 rounded-lg bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-700">
                                    Isi Ulasan
                                </p>
                                <p class="mt-2 whitespace-pre-line text-sm text-slate-600">
                                    {{ $review->ulasan ?: 'Tidak ada komentar.' }}
                                </p>
                            </div>

                            <div class="mt-4">
                                @php
                                    $statusClass = match ($review->status_ulasan) {
                                        'menunggu' => 'bg-amber-100 text-amber-700',
                                        'ditampilkan' => 'bg-emerald-100 text-emerald-700',
                                        'disembunyikan' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($review->status_ulasan ?? 'Tidak diketahui') }}
                                </span>
                            </div>

                            <form action="{{ route('admin.reviews.update', $review->id) }}"
                                  method="POST"
                                  class="mt-5 border-t border-slate-200 pt-4">

                                @csrf
                                @method('PATCH')

                                <div class="grid gap-4 md:grid-cols-2">

                                    <div>
                                        <label for="status_{{ $review->id }}"
                                               class="mb-2 block text-sm font-medium text-slate-700">
                                            Status Ulasan
                                        </label>

                                        <select id="status_{{ $review->id }}"
                                                name="status_ulasan"
                                                required
                                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                                            <option value="ditampilkan"
                                                @selected($review->status_ulasan === 'ditampilkan')>
                                                Ditampilkan
                                            </option>

                                            <option value="disembunyikan"
                                                @selected($review->status_ulasan === 'disembunyikan')>
                                                Disembunyikan
                                            </option>

                                        </select>
                                    </div>

                                    <div>
                                        <label for="catatan_{{ $review->id }}"
                                               class="mb-2 block text-sm font-medium text-slate-700">
                                            Catatan Admin
                                        </label>

                                        <textarea id="catatan_{{ $review->id }}"
                                                  name="catatan_admin"
                                                  rows="3"
                                                  maxlength="5000"
                                                  placeholder="Tambahkan catatan jika diperlukan..."
                                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">{{ old('catatan_admin', $review->catatan_admin) }}</textarea>
                                    </div>

                                </div>

                                <div class="mt-4 flex justify-end">
                                    <button type="submit"
                                            class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                        Simpan Moderasi
                                    </button>
                                </div>

                            </form>

                        </div>
                    @endforeach

                </div>
            @endif

        </div>
    </div>

</div>
@endsection
