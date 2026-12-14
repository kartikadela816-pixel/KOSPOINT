
// Menu mobile, tombol lihat password, dan konfirmasi logout.
document.addEventListener('DOMContentLoaded', function () {
    // Menu mobile.
    var tombolMenu = document.getElementById('tombol-menu');
    var menuMobile = document.getElementById('menu-mobile');

    if (tombolMenu && menuMobile) {
        tombolMenu.addEventListener('click', function () {
            menuMobile.classList.toggle('hidden');

            var terbuka = !menuMobile.classList.contains('hidden');

            tombolMenu.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
            tombolMenu.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
        });
    }

    // Lihat dan sembunyikan password.
    document.querySelectorAll('[data-lihat-sandi]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = document.getElementById(
                tombol.getAttribute('data-lihat-sandi')
            );

            if (!input) {
                return;
            }

            var sedangTertutup = input.type === 'password';

            input.type = sedangTertutup ? 'text' : 'password';

            tombol.setAttribute(
                'aria-label',
                sedangTertutup ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'
            );
        });
    });

    // Modal konfirmasi logout.
    var modalLogout = document.getElementById('modal-konfirmasi-logout');
    var tombolBatal = document.getElementById('batal-logout');
    var tombolKonfirmasi = document.getElementById('konfirmasi-logout');
    var formLogoutAktif = null;

    if (modalLogout && tombolBatal && tombolKonfirmasi) {
        document.querySelectorAll('[data-konfirmasi-logout]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                formLogoutAktif = form;

                modalLogout.classList.remove('hidden');
                modalLogout.classList.add('flex');

                document.body.classList.add('overflow-hidden');

                tombolBatal.focus();
            });
        });

        function tutupModalLogout() {
            modalLogout.classList.add('hidden');
            modalLogout.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');

            formLogoutAktif = null;
        }

        tombolBatal.addEventListener('click', function () {
            tutupModalLogout();
        });

        tombolKonfirmasi.addEventListener('click', function () {
            if (formLogoutAktif) {
                formLogoutAktif.submit();
            }
        });

        modalLogout.addEventListener('click', function (event) {
            if (event.target === modalLogout) {
                tutupModalLogout();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (
                event.key === 'Escape' &&
                !modalLogout.classList.contains('hidden')
            ) {
                tutupModalLogout();
            }
        });
    }
});
