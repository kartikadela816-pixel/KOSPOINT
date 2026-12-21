<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Concerns\SiapkanData;
use Tests\TestCase;

/**
 * Profil: lihat, ubah data diri, dan ganti password untuk semua role.
 */
class ProfilTest extends TestCase
{
    use RefreshDatabase, SiapkanData;

    public function test_semua_role_bisa_membuka_profil_dengan_nama_peran_yang_benar(): void
    {
        $peran = [
            'pencari' => 'Pencari Kos',
            'pemilik' => 'Pemilik Kos',
            'admin' => 'Admin',
            'super_admin' => 'Super Admin',
        ];

        foreach ($peran as $role => $namaPeran) {
            $respons = $this->actingAs($this->buatUser($role))
                ->get(route('profil.edit'))
                ->assertOk()
                ->assertSee($namaPeran);

            if ($role !== 'pencari') {
                $respons->assertDontSee('Pencari Kos');
            }
        }
    }

    public function test_tamu_tidak_bisa_membuka_profil(): void
    {
        $this->get(route('profil.edit'))->assertRedirect(route('login'));
        $this->put(route('profil.update'), [])->assertRedirect(route('login'));
        $this->put(route('profil.password'), [])->assertRedirect(route('login'));
    }

    public function test_pengguna_mengubah_data_diri(): void
    {
        $user = $this->buatUser('pemilik');

        $this->actingAs($user)
            ->from(route('profil.edit'))
            ->put(route('profil.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@kospoint.test',
                'nomor_hp' => '081234567890',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@kospoint.test',
            'nomor_hp' => '081234567890',
        ]);
    }

    public function test_email_boleh_tetap_sama_tetapi_tidak_boleh_dipakai_orang_lain(): void
    {
        $user = $this->buatUser('pencari', [
            'email' => 'saya@kospoint.test',
        ]);

        $this->buatUser('pencari', [
            'email' => 'dipakai@kospoint.test',
        ]);

        $this->actingAs($user);

        $this->put(route('profil.update'), [
            'name' => 'Saya',
            'email' => 'saya@kospoint.test',
        ])->assertSessionHasNoErrors();

        $this->put(route('profil.update'), [
            'name' => 'Saya',
            'email' => 'dipakai@kospoint.test',
        ])->assertSessionHasErrors('email');
    }

    public function test_validasi_data_diri(): void
    {
        $this->actingAs($this->buatUser('pencari'))
            ->put(route('profil.update'), [
                'name' => '',
                'email' => 'bukan-email',
            ])
            ->assertSessionHasErrors(['name', 'email']);
    }

    public function test_role_dan_status_tidak_bisa_diubah_lewat_profil(): void
    {
        $user = $this->buatUser('pencari');

        $this->actingAs($user)->put(route('profil.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'super_admin',
            'status_akun' => 'nonaktif',
        ]);

        $this->assertSame('pencari', $user->fresh()->role);
        $this->assertSame('aktif', $user->fresh()->status_akun);
    }

    public function test_pengguna_mengganti_password(): void
    {
        $user = $this->buatUser('pemilik', [
            'password' => 'passwordlama',
        ]);

        $this->actingAs($user)
            ->from(route('profil.edit'))
            ->put(route('profil.password'), [
                'password_lama' => 'passwordlama',
                'password_baru' => 'passwordbaru',
                'password_baru_confirmation' => 'passwordbaru',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('success');

        $user->refresh();

        $this->assertTrue(Hash::check('passwordbaru', $user->password));
        $this->assertNotSame('passwordbaru', $user->password);
    }

    public function test_ganti_password_ditolak_jika_data_salah(): void
    {
        $user = $this->buatUser('pemilik', [
            'password' => 'passwordlama',
        ]);

        $this->actingAs($user)->from(route('profil.edit'));

        $this->put(route('profil.password'), [
            'password_lama' => 'salah',
            'password_baru' => 'passwordbaru',
            'password_baru_confirmation' => 'passwordbaru',
        ])->assertSessionHasErrors('password_lama');

        $this->put(route('profil.password'), [
            'password_lama' => 'passwordlama',
            'password_baru' => 'passwordbaru',
            'password_baru_confirmation' => 'beda',
        ])->assertSessionHasErrors('password_baru');

        $this->put(route('profil.password'), [
            'password_lama' => 'passwordlama',
            'password_baru' => '123',
            'password_baru_confirmation' => '123',
        ])->assertSessionHasErrors('password_baru');

        $this->assertTrue(
            Hash::check('passwordlama', $user->fresh()->password)
        );
    }
}
