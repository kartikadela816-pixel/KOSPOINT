
<footer class="mt-0 bg-slate-900 text-white">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-3">

        {{-- IDENTITAS --}}
        <div>
            <div class="flex items-center gap-3">
                @include('partials.logo-mark', [
                    'ukuran' => 'h-10 w-10 rounded-xl',
                    'ikon' => 'h-6 w-6'
                ])
                <span class="text-xl font-extrabold">KOSPOINT</span>
            </div>

            <p class="mt-4 max-w-sm text-sm leading-7 text-slate-400">
                Platform informasi kos berbasis lokasi yang membantu
                pencari menemukan hunian sesuai kebutuhan dan anggaran.
            </p>
        </div>

        {{-- UNTUK PENGGUNA --}}
        <div>
            <h3 class="font-bold">Jelajahi</h3>

            <ul class="mt-4 space-y-3 text-sm text-slate-400">
                <li>
                    <a href="{{ route('cari-kos') }}" class="hover:text-white">
                        Temukan Kos
                    </a>
                </li>
                <li>
                    <a href="{{ route('register', ['role' => 'pencari']) }}" class="hover:text-white">
                        Daftar sebagai Pencari
                    </a>
                </li>
                <li>
                    <a href="{{ route('register', ['role' => 'pemilik']) }}" class="hover:text-white">
                        Daftar sebagai Pemilik
                    </a>
                </li>
            </ul>
        </div>

        {{-- BANTUAN --}}
        <div>
            <h3 class="font-bold">Bantuan dan Kontak</h3>

            <p class="mt-4 text-sm leading-7 text-slate-400">
                Punya pertanyaan atau membutuhkan bantuan?
                Tim KOSPOINT siap membantu melalui WhatsApp.
            </p>

            <a href="https://wa.me/6285238974658"
               target="_blank"
               rel="noopener noreferrer"
               class="mt-4 inline-flex rounded-lg bg-green-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-600">
                Hubungi Kami
            </a>
        </div>

    </div>

    <div class="border-t border-slate-700">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-5 text-xs text-slate-400 sm:flex-row sm:justify-between">
            <p>© {{ date('Y') }} KOSPOINT. All rights reserved.</p>
            <p>Praktis · Aman · Transparan</p>
        </div>
    </div>
</footer>
