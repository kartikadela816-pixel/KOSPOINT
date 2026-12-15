<?php

namespace Tests\Feature;

use App\Models\Kos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\SiapkanData;
use Tests\TestCase;

/**
 * CRUD kos dan pengaturan status kos untuk pemilik, admin, dan super admin.
 */
class KelolaKosTest extends TestCase
{
    use RefreshDatabase, SiapkanData;

    // PEMILIK

    public function test_pemilik_hanya_melihat_kos_miliknya(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $lain = $this->buatUser('pemilik');
        $this->buatKos($pemilik, ['nama_kos' => 'Kos Milik Saya']);
        $this->buatKos($lain, ['nama_kos' => 'Kos Milik Orang Lain']);

        $this->actingAs($pemilik)->get(route('pemilik.kos.index'))
            ->assertOk()
            ->assertSee('Kos Milik Saya')
            ->assertDontSee('Kos Milik Orang Lain');
    }

    public function test_pemilik_menambah_kos_dan_otomatis_menjadi_pemiliknya(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $orangLain = $this->buatUser('pemilik');

        // Pemilik mencoba memalsukan id_pemilik lewat form.
        $this->actingAs($pemilik)
            ->post(route('pemilik.kos.store'), $this->dataKos(['id_pemilik' => $orangLain->id]))
            ->assertRedirect();

        $kos = Kos::where('nama_kos', 'Kos Baru')->firstOrFail();
        $this->assertSame($pemilik->id, $kos->id_pemilik);
    }

    public function test_pemilik_tidak_bisa_melihat_mengubah_atau_menghapus_kos_pemilik_lain(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kosLain = $this->buatKos($this->buatUser('pemilik'), ['nama_kos' => 'Kos Asli']);

        $this->actingAs($pemilik);

        $this->get(route('pemilik.kos.show', $kosLain->id))->assertNotFound();
        $this->get(route('pemilik.kos.edit', $kosLain->id))->assertNotFound();
        $this->put(route('pemilik.kos.update', $kosLain->id), $this->dataKos(['nama_kos' => 'Diubah']))->assertNotFound();
        $this->delete(route('pemilik.kos.destroy', $kosLain->id))->assertNotFound();

        $this->assertDatabaseHas('kos', ['id' => $kosLain->id, 'nama_kos' => 'Kos Asli', 'deleted_at' => null]);
    }

    public function test_pemilik_mengubah_data_dan_status_kos_miliknya(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik, ['status_kos' => 'draft']);

        $this->actingAs($pemilik)
            ->put(route('pemilik.kos.update', $kos->id), $this->dataKos([
                'nama_kos' => 'Kos Sudah Diubah',
                'status_kos' => 'aktif',
            ]))
            ->assertRedirect(route('pemilik.kos.show', $kos->id));

        $this->assertDatabaseHas('kos', [
            'id' => $kos->id,
            'nama_kos' => 'Kos Sudah Diubah',
            'status_kos' => 'aktif',
            'id_pemilik' => $pemilik->id,
        ]);
    }

    public function test_pemilik_tidak_bisa_memindahkan_kos_ke_pemilik_lain_lewat_update(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $lain = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);

        $this->actingAs($pemilik)
            ->put(route('pemilik.kos.update', $kos->id), $this->dataKos(['id_pemilik' => $lain->id]));

        $this->assertSame($pemilik->id, $kos->fresh()->id_pemilik);
    }

    public function test_validasi_form_kos(): void
    {
        $this->actingAs($this->buatUser('pemilik'));

        $this->post(route('pemilik.kos.store'), [])
            ->assertSessionHasErrors(['nama_kos', 'jenis_kos', 'alamat', 'status_kos']);

        $this->post(route('pemilik.kos.store'), $this->dataKos(['jenis_kos' => 'bebas', 'status_kos' => 'rahasia']))
            ->assertSessionHasErrors(['jenis_kos', 'status_kos']);

        $this->post(route('pemilik.kos.store'), $this->dataKos(['latitude' => 999]))
            ->assertSessionHasErrors('latitude');

        $this->assertDatabaseCount('kos', 0);
    }

    public function test_kos_dengan_kamar_terisi_tidak_bisa_dihapus(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $this->buatKamar($kos, ['status_kamar' => 'terisi']);

        $this->actingAs($pemilik)->delete(route('pemilik.kos.destroy', $kos->id))
            ->assertSessionHas('galat');

        $this->assertNotSoftDeleted('kos', ['id' => $kos->id]);
    }

    public function test_kos_tanpa_kamar_terisi_bisa_dihapus(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $this->buatKamar($kos, ['status_kamar' => 'tersedia']);

        $this->actingAs($pemilik)->delete(route('pemilik.kos.destroy', $kos->id))
            ->assertRedirect(route('pemilik.kos.index'));

        $this->assertSoftDeleted('kos', ['id' => $kos->id]);
    }

    public function test_pencarian_dan_filter_status_pada_daftar_kos(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $this->buatKos($pemilik, ['nama_kos' => 'Kos Melati', 'status_kos' => 'aktif']);
        $this->buatKos($pemilik, ['nama_kos' => 'Kos Mawar', 'status_kos' => 'draft']);

        $this->actingAs($pemilik)->get(route('pemilik.kos.index', ['q' => 'Melati']))
            ->assertSee('Kos Melati')->assertDontSee('Kos Mawar');

        $this->get(route('pemilik.kos.index', ['status' => 'draft']))
            ->assertSee('Kos Mawar')->assertDontSee('Kos Melati');
    }

    // ADMIN

    public function test_admin_melihat_semua_kos(): void
    {
        $this->buatKos($this->buatUser('pemilik'), ['nama_kos' => 'Kos A']);
        $this->buatKos($this->buatUser('pemilik'), ['nama_kos' => 'Kos B']);

        $this->actingAs($this->buatUser('admin'))->get(route('admin.kos.index'))
            ->assertSee('Kos A')->assertSee('Kos B');
    }

    public function test_admin_wajib_memilih_pemilik_saat_menambah_kos(): void
    {
        $admin = $this->buatUser('admin');
        $pencari = $this->buatUser('pencari');

        $this->actingAs($admin)->post(route('admin.kos.store'), $this->dataKos())
            ->assertSessionHasErrors('id_pemilik');

        // Pengguna yang bukan pemilik tidak boleh dipilih.
        $this->post(route('admin.kos.store'), $this->dataKos(['id_pemilik' => $pencari->id]))
            ->assertSessionHasErrors('id_pemilik');

        $this->assertDatabaseCount('kos', 0);
    }

    public function test_admin_menambah_dan_mengubah_kos_untuk_pemilik(): void
    {
        $admin = $this->buatUser('admin');
        $pemilik = $this->buatUser('pemilik');

        $this->actingAs($admin)->post(route('admin.kos.store'), $this->dataKos(['id_pemilik' => $pemilik->id]))
            ->assertRedirect();

        $kos = Kos::where('nama_kos', 'Kos Baru')->firstOrFail();
        $this->assertSame($pemilik->id, $kos->id_pemilik);

        $this->put(route('admin.kos.update', $kos->id), $this->dataKos([
            'id_pemilik' => $pemilik->id,
            'status_kos' => 'nonaktif',
        ]))->assertRedirect();

        $this->assertSame('nonaktif', $kos->fresh()->status_kos);
    }

    // SUPER ADMIN

    public function test_super_admin_menambah_kos_untuk_pemilik_yang_dipilih(): void
    {
        $superAdmin = $this->buatUser('super_admin');
        $pemilik = $this->buatUser('pemilik');

        $this->actingAs($superAdmin)->post(route('admin.kos.store'), $this->dataKos(['id_pemilik' => $pemilik->id]))
            ->assertRedirect();

        $kos = Kos::where('nama_kos', 'Kos Baru')->firstOrFail();
        $this->assertSame($pemilik->id, $kos->id_pemilik, 'Kos harus menjadi milik pemilik yang dipilih, bukan milik super admin.');
    }

    public function test_super_admin_wajib_memilih_pemilik_dan_form_menampilkan_daftar_pemilik(): void
    {
        $superAdmin = $this->buatUser('super_admin');
        $pemilik = $this->buatUser('pemilik', ['name' => 'Bu Sari Pemilik']);

        $this->actingAs($superAdmin)->get(route('admin.kos.create'))
            ->assertOk()->assertSee('Bu Sari Pemilik');

        $this->post(route('admin.kos.store'), $this->dataKos())
            ->assertSessionHasErrors('id_pemilik');
    }

    public function test_super_admin_bisa_memindahkan_kos_ke_pemilik_lain(): void
    {
        $superAdmin = $this->buatUser('super_admin');
        $lama = $this->buatUser('pemilik');
        $baru = $this->buatUser('pemilik');
        $kos = $this->buatKos($lama);

        $this->actingAs($superAdmin)->put(route('admin.kos.update', $kos->id), $this->dataKos(['id_pemilik' => $baru->id]))
            ->assertRedirect();

        $this->assertSame($baru->id, $kos->fresh()->id_pemilik);
    }

    public function test_super_admin_bisa_menghapus_kos_pemilik(): void
    {
        $kos = $this->buatKos($this->buatUser('pemilik'));

        $this->actingAs($this->buatUser('super_admin'))->delete(route('admin.kos.destroy', $kos->id))
            ->assertRedirect(route('admin.kos.index'));

        $this->assertSoftDeleted('kos', ['id' => $kos->id]);
    }
}
