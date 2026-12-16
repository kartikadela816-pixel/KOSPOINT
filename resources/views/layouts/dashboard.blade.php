
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-halaman font-sans text-slate-800 antialiased">

    @php
        $pengguna = auth()->user();
        $adalahAdmin = $pengguna->isAdminOrSuperAdmin();

       $routeDashboard = match ($pengguna->role) {
        'super_admin' => 'super_admin.dashboard',
        'admin' => 'admin.dashboard',
        'pemilik' => 'pemilik.dashboard',
        'pencari' => 'pencari.dashboard',
        default => 'beranda',
    };
    @endphp

    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR DESKTOP --}}
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white p-5 lg:fixed lg:inset-y-0 lg:flex lg:flex-col">
            @include('partials.menu-dasbor')
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="min-w-0 flex-1 lg:ml-64">

            {{-- HEADER MOBILE --}}
            <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
                <div>
                    @include('partials.logo')
                </div>

                <span class="text-sm font-semibold text-slate-600">
                    {{ $pengguna->name }}
                </span>
            </header>

            {{-- MENU MOBILE --}}
            <nav class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-4 py-3 lg:hidden">

                <a href="{{ route($routeDashboard) }}"
                   class="shrink-0 rounded-lg bg-brand-100 px-3 py-2 text-sm font-semibold text-brand-800">
                    Ringkasan
                </a>

        @if ($pengguna->role === 'pencari')
            <a href="{{ route('cari-kos') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Cari Kos
            </a>

            <a href="{{ route('favorit.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Favorit
            </a>

            <a href="{{ route('booking.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Booking
            </a>

            <a href="{{ route('rental.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Aktivitas
            </a>

            <a href="{{ route('notifications.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Notifikasi
            </a>
        @elseif ($adalahAdmin)
            <a href="{{ route('admin.pengguna.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Pengguna
            </a>

            <a href="{{ route('admin.kos.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Kos & Kamar
            </a>
        @else
            <a href="{{ route('pemilik.kos.index') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Kos Saya
            </a>
        @endif

                <a href="{{ route('profil.edit') }}"
                   class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                    Profil
                </a>

          @if (auth()->user()->role === 'pencari')
    <a href="{{ route('pencari.dashboard') }}"
       class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
        Dashboard
            </a>
        @else
            <a href="{{ route('beranda') }}"
            class="shrink-0 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-brand-50">
                Beranda
            </a>
        @endif

                <form action="{{ route('logout') }}" method="POST"
                      class="shrink-0" data-konfirmasi-logout>
                    @csrf
                    <button type="submit"
                            class="rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </nav>

            {{-- ISI HALAMAN --}}
            <main class="mx-auto w-full max-w-7xl p-4 md:p-6 lg:p-8">
                @include('partials.flash')
                @yield('content')
            </main>

        </div>
    </div>

    {{-- MODAL KONFIRMASI LOGOUT --}}
    <div id="modal-konfirmasi-logout"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judul-modal-logout">

        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     class="h-7 w-7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9" />
                </svg>
            </div>

            <h2 id="judul-modal-logout"
                class="mt-4 text-center text-lg font-bold text-slate-900">
                Keluar dari KOSPOINT?
            </h2>

            <p class="mt-2 text-center text-sm leading-relaxed text-slate-500">
                Apakah kamu yakin ingin mengakhiri sesi dan keluar dari akunmu?
            </p>

            <div class="mt-6 flex gap-3">
                <button type="button"
                        id="batal-logout"
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>

                <button type="button"
                        id="konfirmasi-logout"
                        class="flex-1 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/kospoint.js') }}"></script>
</body>

{{-- Modal Konfirmasi Hapus KOSPOINT --}}
<div id="modal-konfirmasi-hapus"
     class="hidden fixed inset-0 z-[9999] items-center justify-center bg-slate-900/50 p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="mb-4 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-red-600">
                <span class="text-xl">!</span>
            </div>
            <h2 class="text-lg font-bold text-slate-800">Konfirmasi Hapus</h2>
        </div>

        <p id="pesan-konfirmasi-hapus" class="mb-6 text-sm text-slate-600">
            Apakah kamu yakin ingin menghapus data ini?
        </p>

        <div class="flex justify-end gap-3">
            <button type="button" onclick="tutupKonfirmasiHapus()"
                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </button>

            <button type="button" onclick="lanjutkanHapus()"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let formYangAkanDihapus = null;

    function confirmHapusKospoint(event, pesan) {
        event.preventDefault();

        formYangAkanDihapus = event.currentTarget;

        document.getElementById('pesan-konfirmasi-hapus').textContent =
            pesan || 'Apakah kamu yakin ingin menghapus data ini?';

        const modal = document.getElementById('modal-konfirmasi-hapus');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        return false;
    }

    function tutupKonfirmasiHapus() {
        const modal = document.getElementById('modal-konfirmasi-hapus');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        formYangAkanDihapus = null;
    }

    function lanjutkanHapus() {
        if (formYangAkanDihapus) {
            formYangAkanDihapus.submit();
        }
    }
</script>

</html>
