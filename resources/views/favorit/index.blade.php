@extends(auth()->check() && auth()->user()->role === 'pencari' ? 'layouts.dashboard' : 'layouts.app')

@section('title', 'Favorit Saya - KOSPOINT')

@section('content')
<section class="min-h-screen bg-slate-50 py-10">
    <div class="mx-auto max-w-6xl px-4">

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-900">
                Favorit Saya
            </h1>
            <p class="mt-2 text-slate-600">
                Daftar kos yang sudah kamu simpan.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($favorites->isEmpty())
            <div class="rounded-2xl bg-white p-10 text-center shadow-sm">
                <div class="text-5xl text-green-600">♡</div>

                <h2 class="mt-4 text-xl font-bold text-slate-900">
                    Belum Ada Kos Favorit
                </h2>

                <p class="mt-2 text-slate-500">
                    Kamu belum menyimpan kos apa pun.
                    Yuk, cari kos dan simpan yang kamu sukai!
                </p>

                <a href="{{ route('cari-kos') }}"
                   class="kp-tombol mt-6 inline-block px-6 py-3">
                    Cari Kos Sekarang
                </a>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($favorites as $favorite)
                    @if ($favorite->kos)
                        <article class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm">

                            @if ($favorite->kos->fotoKos->isNotEmpty())
                                <img
                                    src="{{ asset($favorite->kos->fotoKos->first()->url_foto) }}"
                                    alt="Foto {{ $favorite->kos->nama_kos }}"
                                    class="h-52 w-full object-cover"
                                >
                            @else
                                <div class="flex h-52 items-center justify-center bg-green-50 text-green-700">
                                    Foto kos belum tersedia.
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-5">
                                <span class="text-xs font-semibold uppercase text-green-700">
                                    {{ $favorite->kos->jenis_kos }}
                                </span>

                                <h2 class="mt-2 text-xl font-bold text-slate-900">
                                    {{ $favorite->kos->nama_kos }}
                                </h2>

                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $favorite->kos->alamat }}
                                </p>

                                <p class="mt-4 font-bold text-green-700">
                                    @if ($favorite->kos->kamar->isNotEmpty())
                                        Rp {{ number_format($favorite->kos->kamar->min('harga_per_bulan'), 0, ',', '.') }}
                                        <span class="text-xs font-normal text-slate-500">/ bulan</span>
                                    @else
                                        Harga belum tersedia
                                    @endif
                                </p>

                                <div class="mt-auto flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                                    <a href="{{ route('detail-kos', $favorite->kos->id) }}"
                                       class="kp-tombol rounded-xl px-4 py-2 text-sm">
                                        Lihat Detail
                                    </a>

                                    <form action="{{ route('favorit.destroy', $favorite->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus kos ini dari favorit?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-xl bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        @endif

    </div>
</section>
@endsection