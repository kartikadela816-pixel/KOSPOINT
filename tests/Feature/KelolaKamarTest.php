<?php

namespace Tests\Feature;

use App\Models\KamarKos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\SiapkanData;
use Tests\TestCase;

/**
 * CRUD kamar, harga, dan status kamar.
 */
class KelolaKamarTest extends TestCase
{
    use RefreshDatabase, SiapkanData;

    public function test_pemilik_menambah_kamar_ke_kos_miliknya(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);

        $this->actingAs($pemilik)->get(route('pemilik.kos.kamar.create', $kos->id))->assertOk();

        $this->post(route('pemilik.kos.kamar.store', $kos->id), $this->dataKamar())
            ->assertRedirect(route('pemilik.kos.show', $kos->id));

        $this->assertDatabaseHas('kamar_kos', [
            'id_kos' => $kos->id,
            'nomor_kamar' => '201',
            'harga_per_bulan' => 1500000,
            'status_kamar' => 'tersedia',
        ]);
    }

    public function test_pemilik_tidak_bisa_menambah_kamar_ke_kos_pemilik_lain(): void
    {
        $kosLain = $this->buatKos($this->buatUser('pemilik'));

        $this->actingAs($this->buatUser('pemilik'));

        $this->get(route('pemilik.kos.kamar.create', $kosLain->id))->assertNotFound();
        $this->post(route('pemilik.kos.kamar.store', $kosLain->id), $this->dataKamar())->assertNotFound();

        $this->assertDatabaseCount('kamar_kos', 0);
    }

    public function test_pemilik_tidak_bisa_mengubah_atau_menghapus_kamar_pemilik_lain(): void
    {
        $kamarLain = $this->buatKamar($this->buatKos($this->buatUser('pemilik')), ['harga_per_bulan' => 900000]);

        $this->actingAs($this->buatUser('pemilik'));

        $this->get(route('pemilik.kamar.edit', $kamarLain->id))->assertNotFound();
        $this->put(route('pemilik.kamar.update', $kamarLain->id), $this->dataKamar(['harga_per_bulan' => 1]))->assertNotFound();
        $this->delete(route('pemilik.kamar.destroy', $kamarLain->id))->assertNotFound();

        $this->assertDatabaseHas('kamar_kos', ['id' => $kamarLain->id, 'harga_per_bulan' => 900000]);
    }

    public function test_pemilik_mengubah_harga_dan_status_kamar(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $kamar = $this->buatKamar($kos);

        $this->actingAs($pemilik)->put(route('pemilik.kamar.update', $kamar->id), $this->dataKamar([
            'nomor_kamar' => '101',
            'harga_per_bulan' => 1750000,
            'status_kamar' => 'terisi',
        ]))->assertRedirect(route('pemilik.kos.show', $kos->id));

        $this->assertDatabaseHas('kamar_kos', [
            'id' => $kamar->id,
            'harga_per_bulan' => 1750000,
            'status_kamar' => 'terisi',
        ]);
    }

    public function test_nomor_kamar_tidak_boleh_sama_dalam_satu_kos_tetapi_boleh_di_kos_lain(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kosA = $this->buatKos($pemilik);
        $kosB = $this->buatKos($pemilik, ['nama_kos' => 'Kos B']);
        $this->buatKamar($kosA, ['nomor_kamar' => '101']);

        $this->actingAs($pemilik);

        $this->post(route('pemilik.kos.kamar.store', $kosA->id), $this->dataKamar(['nomor_kamar' => '101']))
            ->assertSessionHasErrors('nomor_kamar');

        $this->post(route('pemilik.kos.kamar.store', $kosB->id), $this->dataKamar(['nomor_kamar' => '101']))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, KamarKos::where('nomor_kamar', '101')->count());
    }

    public function test_mengubah_kamar_boleh_memakai_nomor_kamarnya_sendiri(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kamar = $this->buatKamar($this->buatKos($pemilik), ['nomor_kamar' => '101']);

        $this->actingAs($pemilik)->put(route('pemilik.kamar.update', $kamar->id), $this->dataKamar(['nomor_kamar' => '101']))
            ->assertSessionHasNoErrors();
    }

    public function test_validasi_form_kamar(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $url = route('pemilik.kos.kamar.store', $kos->id);

        $this->actingAs($pemilik);

        $this->post($url, [])->assertSessionHasErrors(['nomor_kamar', 'harga_per_bulan', 'jenis_kamar_mandi', 'status_kamar']);
        $this->post($url, $this->dataKamar(['harga_per_bulan' => 'murah']))->assertSessionHasErrors('harga_per_bulan');
        $this->post($url, $this->dataKamar(['harga_per_bulan' => -5]))->assertSessionHasErrors('harga_per_bulan');
        $this->post($url, $this->dataKamar(['harga_per_bulan' => 0]))->assertSessionHasErrors('harga_per_bulan');
        $this->post($url, $this->dataKamar(['uang_jaminan' => -1]))->assertSessionHasErrors('uang_jaminan');
        $this->post($url, $this->dataKamar(['status_kamar' => 'rusak']))->assertSessionHasErrors('status_kamar');
        $this->post($url, $this->dataKamar(['jenis_kamar_mandi' => 'atap']))->assertSessionHasErrors('jenis_kamar_mandi');

        $this->assertDatabaseCount('kamar_kos', 0);
    }

    public function test_uang_jaminan_kosong_disimpan_sebagai_nol(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);

        $this->actingAs($pemilik)->post(route('pemilik.kos.kamar.store', $kos->id), $this->dataKamar(['uang_jaminan' => '']));

        $this->assertDatabaseHas('kamar_kos', ['nomor_kamar' => '201', 'uang_jaminan' => 0]);
    }

    public function test_kamar_terisi_atau_dipesan_tidak_bisa_dihapus(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $terisi = $this->buatKamar($kos, ['nomor_kamar' => '1', 'status_kamar' => 'terisi']);
        $dipesan = $this->buatKamar($kos, ['nomor_kamar' => '2', 'status_kamar' => 'dipesan']);

        $this->actingAs($pemilik);

        $this->delete(route('pemilik.kamar.destroy', $terisi->id))->assertSessionHas('galat');
        $this->delete(route('pemilik.kamar.destroy', $dipesan->id))->assertSessionHas('galat');

        $this->assertDatabaseCount('kamar_kos', 2);
    }

    public function test_kamar_tersedia_bisa_dihapus(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $kamar = $this->buatKamar($kos);

        $this->actingAs($pemilik)->delete(route('pemilik.kamar.destroy', $kamar->id))
            ->assertRedirect(route('pemilik.kos.show', $kos->id));

        $this->assertDatabaseMissing('kamar_kos', ['id' => $kamar->id]);
    }

    public function test_admin_dan_super_admin_bisa_kelola_kamar_semua_kos(): void
    {
        $kos = $this->buatKos($this->buatUser('pemilik'));

        foreach (['admin', 'super_admin'] as $role) {
            $this->actingAs($this->buatUser($role));

            $this->post(route('admin.kos.kamar.store', $kos->id), $this->dataKamar(['nomor_kamar' => 'K-'.$role]))
                ->assertRedirect(route('admin.kos.show', $kos->id));

            $kamar = KamarKos::where('nomor_kamar', 'K-'.$role)->firstOrFail();

            $this->put(route('admin.kamar.update', $kamar->id), $this->dataKamar(['nomor_kamar' => 'K-'.$role, 'harga_per_bulan' => 2000000]))
                ->assertRedirect();

            $this->assertSame(2000000, (int) $kamar->fresh()->harga_per_bulan);

            $this->delete(route('admin.kamar.destroy', $kamar->id))->assertRedirect();
            $this->assertDatabaseMissing('kamar_kos', ['id' => $kamar->id]);
        }
    }

    public function test_halaman_detail_kos_menampilkan_kamar_dan_harganya(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $kos = $this->buatKos($pemilik);
        $this->buatKamar($kos, ['nomor_kamar' => '777', 'harga_per_bulan' => 1650000]);

        $this->actingAs($pemilik)->get(route('pemilik.kos.show', $kos->id))
            ->assertOk()->assertSee('777')->assertSee('1.650.000');
    }
}
