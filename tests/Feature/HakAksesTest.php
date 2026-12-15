<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\SiapkanData;
use Tests\TestCase;

/**
 * Memastikan setiap role hanya bisa membuka halaman miliknya.
 */
class HakAksesTest extends TestCase
{
    use RefreshDatabase, SiapkanData;

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['/profil', '/pemilik/dashboard', '/admin/dashboard', '/super-admin/dashboard',
            '/admin/pengguna', '/admin/kos', '/pemilik/kos'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_setiap_role_bisa_membuka_dashboard_miliknya(): void
    {
        $this->actingAs($this->buatUser('pemilik'))->get(route('pemilik.dashboard'))->assertOk();
        $this->actingAs($this->buatUser('admin'))->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->buatUser('super_admin'))->get(route('super_admin.dashboard'))->assertOk();
    }

    public function test_pencari_tidak_bisa_masuk_area_kelola(): void
    {
        $this->actingAs($this->buatUser('pencari'));

        foreach (['pemilik.dashboard', 'admin.dashboard', 'super_admin.dashboard',
            'pemilik.kos.index', 'admin.kos.index', 'admin.pengguna.index'] as $nama) {
            $this->get(route($nama))->assertForbidden();
        }
    }

    public function test_pemilik_tidak_bisa_masuk_area_admin(): void
    {
        $this->actingAs($this->buatUser('pemilik'));

        foreach (['admin.dashboard', 'super_admin.dashboard', 'admin.kos.index', 'admin.pengguna.index'] as $nama) {
            $this->get(route($nama))->assertForbidden();
        }
    }

    public function test_admin_tidak_bisa_masuk_area_pemilik_dan_super_admin(): void
    {
        $this->actingAs($this->buatUser('admin'));

        foreach (['pemilik.dashboard', 'pemilik.kos.index', 'super_admin.dashboard'] as $nama) {
            $this->get(route($nama))->assertForbidden();
        }
    }

    public function test_super_admin_bisa_kelola_pengguna_dan_kos_tetapi_bukan_area_pemilik(): void
    {
        $this->actingAs($this->buatUser('super_admin'));

        $this->get(route('admin.pengguna.index'))->assertOk();
        $this->get(route('admin.kos.index'))->assertOk();
        $this->get(route('pemilik.kos.index'))->assertForbidden();
    }

    public function test_akun_nonaktif_yang_masih_login_tidak_bisa_membuka_halaman_login_area(): void
    {
        // Admin menonaktifkan akun saat pengguna masih login.
        $pemilik = $this->buatUser('pemilik', ['status_akun' => 'nonaktif']);
        $this->actingAs($pemilik);

        $this->get(route('pemilik.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_membuka_profil(): void
    {
        $pencari = $this->buatUser('pencari', ['status_akun' => 'nonaktif']);

        $this->actingAs($pencari)->get(route('profil.edit'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_navbar_menampilkan_tautan_dashboard_sesuai_role(): void
    {
        $this->actingAs($this->buatUser('super_admin'))->get(route('beranda'))
            ->assertSee(route('super_admin.dashboard'), false);

        $this->actingAs($this->buatUser('admin'))->get(route('beranda'))
            ->assertSee(route('admin.dashboard'), false);

        $this->actingAs($this->buatUser('pemilik'))->get(route('beranda'))
            ->assertSee(route('pemilik.dashboard'), false);
    }

    public function test_login_diarahkan_ke_dashboard_sesuai_role(): void
    {
        $tujuan = [
            'super_admin' => route('super_admin.dashboard'),
            'admin' => route('admin.dashboard'),
            'pemilik' => route('pemilik.dashboard'),
            'pencari' => route('beranda'),
        ];

        foreach ($tujuan as $role => $url) {
            $user = $this->buatUser($role);

            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect($url);

            $this->post(route('logout'));
        }
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = $this->buatUser('pemilik', ['status_akun' => 'nonaktif']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_pemilik_hanya_menampilkan_data_miliknya(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $this->buatKos($pemilik, ['nama_kos' => 'Kos Saya Sendiri']);
        $this->buatKos($this->buatUser('pemilik'), ['nama_kos' => 'Kos Milik Orang Lain']);

        $this->actingAs($pemilik)->get(route('pemilik.dashboard'))
            ->assertOk()
            ->assertSee('Kos Saya Sendiri')
            ->assertDontSee('Kos Milik Orang Lain');
    }

    public function test_semua_halaman_kelola_bisa_dibuka_oleh_role_yang_berhak(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $kamar = $this->buatKamar($kos);
        $target = $this->buatUser('pencari');

        // Pemilik: kos dan kamar miliknya.
        $this->actingAs($pemilik);
        foreach ([
            route('pemilik.kos.index'), route('pemilik.kos.create'),
            route('pemilik.kos.show', $kos->id), route('pemilik.kos.edit', $kos->id),
            route('pemilik.kos.kamar.create', $kos->id), route('pemilik.kamar.edit', $kamar->id),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Admin dan super admin: semua kos, kamar, dan pengguna.
        foreach (['admin', 'super_admin'] as $role) {
            $this->actingAs($this->buatUser($role));
            foreach ([
                route('admin.kos.index'), route('admin.kos.create'),
                route('admin.kos.show', $kos->id), route('admin.kos.edit', $kos->id),
                route('admin.kos.kamar.create', $kos->id), route('admin.kamar.edit', $kamar->id),
                route('admin.pengguna.index'), route('admin.pengguna.create'),
                route('admin.pengguna.edit', $target->id),
            ] as $url) {
                $this->get($url)->assertOk();
            }
        }
    }

    public function test_label_role_super_admin_tampil_rapi_di_daftar_pengguna(): void
    {
        $this->actingAs($this->buatUser('super_admin'))->get(route('admin.pengguna.index'))
            ->assertSee('>super admin</span>', false)
            ->assertDontSee('>super_admin</span>', false);
    }
}
