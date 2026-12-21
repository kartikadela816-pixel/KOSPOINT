<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Concerns\SiapkanData;
use Tests\TestCase;

/**
 * CRUD pengguna, role, dan status akun untuk admin dan super admin.
 */
class KelolaPenggunaTest extends TestCase
{
    use RefreshDatabase, SiapkanData;

    private function dataPengguna(array $ganti = []): array
    {
        return $ganti + [
            'name' => 'Pengguna Baru',
            'email' => 'baru@kospoint.test',
            'nomor_hp' => '081200000099',
            'role' => 'pencari',
            'status_akun' => 'aktif',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ];
    }

    public function test_admin_hanya_melihat_pemilik_dan_pencari(): void
    {
        $this->buatUser('pemilik', ['name' => 'Si Pemilik']);
        $this->buatUser('pencari', ['name' => 'Si Pencari']);
        $this->buatUser('super_admin', ['name' => 'Si Super']);
        $this->buatUser('admin', ['name' => 'Admin Lain']);

        $this->actingAs($this->buatUser('admin', ['name' => 'Admin Login']))
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Si Pemilik')
            ->assertSee('Si Pencari')
            ->assertDontSee('Si Super')
            ->assertDontSee('Admin Lain');
    }

    public function test_super_admin_melihat_semua_role(): void
    {
        $this->buatUser('pemilik', ['name' => 'Si Pemilik']);
        $this->buatUser('admin', ['name' => 'Admin Lain']);

        $this->actingAs($this->buatUser('super_admin'))
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Si Pemilik')
            ->assertDontSee('Admin Lain');

        $this->get(route('admin.pengguna.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('Admin Lain');
    }

    public function test_pencarian_dan_filter_role(): void
    {
        $this->buatUser('pemilik', ['name' => 'Budi Pemilik']);
        $this->buatUser('pencari', ['name' => 'Nadia Pencari']);

        $this->actingAs($this->buatUser('admin'));

        $this->get(route('admin.pengguna.index', ['q' => 'Budi']))
            ->assertSee('Budi Pemilik')
            ->assertDontSee('Nadia Pencari');

        $this->get(route('admin.pengguna.index', ['role' => 'pencari']))
            ->assertSee('Nadia Pencari')
            ->assertDontSee('Budi Pemilik');
    }

    public function test_admin_menambah_pemilik_dan_pencari_dengan_password_ter_hash(): void
    {
        $this->actingAs($this->buatUser('admin'));

        $this->post(
            route('admin.pengguna.store'),
            $this->dataPengguna(['role' => 'pemilik'])
        )->assertRedirect(route('admin.pengguna.index'));

        $user = User::where('email', 'baru@kospoint.test')->firstOrFail();

        $this->assertSame('pemilik', $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_admin_tidak_bisa_membuat_admin_atau_super_admin(): void
    {
        $this->actingAs($this->buatUser('admin'));

        $this->post(
            route('admin.pengguna.store'),
            $this->dataPengguna(['role' => 'admin'])
        )->assertSessionHasErrors('role');

        $this->post(
            route('admin.pengguna.store'),
            $this->dataPengguna(['role' => 'super_admin'])
        )->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', [
            'email' => 'baru@kospoint.test',
        ]);
    }

    public function test_super_admin_bisa_membuat_admin_tetapi_tidak_super_admin_baru(): void
    {
        $this->actingAs($this->buatUser('super_admin'));

        $this->post(
            route('admin.pengguna.store', ['role' => 'admin']),
            $this->dataPengguna(['role' => 'super_admin'])
        )->assertSessionHasErrors('role');

        $this->post(
            route('admin.pengguna.store', ['role' => 'admin']),
            $this->dataPengguna([
                'role' => 'admin',
                'admin_type' => 'admin1',
            ])
        )->assertRedirect(
            route('admin.pengguna.index', ['role' => 'admin'])
        );

        $this->assertDatabaseHas('users', [
            'email' => 'baru@kospoint.test',
            'role' => 'admin',
            'admin_type' => 'admin1',
        ]);
    }

    public function test_validasi_form_pengguna(): void
    {
        $this->buatUser('pencari', ['email' => 'dipakai@kospoint.test']);
        $this->actingAs($this->buatUser('admin'));

        $this->post(route('admin.pengguna.store'), [])
            ->assertSessionHasErrors([
                'name',
                'email',
                'role',
                'status_akun',
                'password',
            ]);

        $this->post(
            route('admin.pengguna.store'),
            $this->dataPengguna(['email' => 'dipakai@kospoint.test'])
        )->assertSessionHasErrors('email');

        $this->post(
            route('admin.pengguna.store'),
            $this->dataPengguna(['password_confirmation' => 'beda'])
        )->assertSessionHasErrors('password');

        $this->post(
            route('admin.pengguna.store'),
            $this->dataPengguna(['status_akun' => 'dibekukan'])
        )->assertSessionHasErrors('status_akun');
    }

    public function test_admin_mengubah_role_dan_status_akun(): void
    {
        $user = $this->buatUser('pencari');

        $this->actingAs($this->buatUser('admin'))
            ->put(route('admin.pengguna.update', $user->id), [
                'name' => 'Nama Diubah',
                'email' => $user->email,
                'role' => 'pemilik',
                'status_akun' => 'nonaktif',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Diubah',
            'role' => 'pemilik',
            'status_akun' => 'nonaktif',
        ]);
    }

    public function test_password_dikosongkan_saat_edit_tidak_mengubah_password(): void
    {
        $user = $this->buatUser('pencari', [
            'password' => 'passwordlama',
        ]);

        $this->actingAs($this->buatUser('admin'))
            ->put(route('admin.pengguna.update', $user->id), [
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'pencari',
                'status_akun' => 'aktif',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(
            Hash::check('passwordlama', $user->fresh()->password)
        );
    }

    public function test_admin_tidak_bisa_mengubah_role_menjadi_admin(): void
    {
        $user = $this->buatUser('pencari');

        $this->actingAs($this->buatUser('admin'))
            ->put(route('admin.pengguna.update', $user->id), [
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'admin',
                'status_akun' => 'aktif',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('pencari', $user->fresh()->role);
    }

    public function test_admin_tidak_bisa_mengubah_atau_menghapus_admin_dan_super_admin(): void
    {
        $this->actingAs($this->buatUser('admin'));

        foreach (['admin', 'super_admin'] as $role) {
            $target = $this->buatUser($role);

            $this->get(route('admin.pengguna.edit', $target->id))
                ->assertForbidden();

            $this->put(
                route('admin.pengguna.update', $target->id),
                [
                    'name' => 'X',
                    'email' => 'x@x.test',
                    'role' => 'pencari',
                    'status_akun' => 'aktif',
                ]
            )->assertForbidden();

            $this->delete(route('admin.pengguna.destroy', $target->id))
                ->assertForbidden();

            $this->assertDatabaseHas('users', [
                'id' => $target->id,
                'role' => $role,
            ]);
        }
    }

    public function test_super_admin_tidak_bisa_mengubah_atau_menghapus_super_admin(): void
    {
        $this->actingAs($this->buatUser('super_admin'));
        $target = $this->buatUser('super_admin');

        $this->get(route('admin.pengguna.edit', $target->id))
            ->assertForbidden();

        $this->delete(route('admin.pengguna.destroy', $target->id))
            ->assertForbidden();
    }

    public function test_super_admin_bisa_mengubah_dan_menghapus_admin(): void
    {
        $this->actingAs($this->buatUser('super_admin'));
        $admin = $this->buatUser('admin');

        $this->put(route('admin.pengguna.update', [
            'pengguna' => $admin->id,
            'role' => 'admin',
        ]), [
            'name' => 'Admin Diubah',
            'email' => $admin->email,
            'role' => 'admin',
            'admin_type' => 'admin1',
            'status_akun' => 'nonaktif',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Admin Diubah',
            'status_akun' => 'nonaktif',
        ]);

        $this->delete(route('admin.pengguna.destroy', [
            'pengguna' => $admin->id,
            'role' => 'admin',
        ]))->assertRedirect();

        $this->assertDatabaseMissing('users', [
            'id' => $admin->id,
        ]);
    }

    public function test_pengguna_biasa_tidak_bisa_kelola_pengguna(): void
    {
        $target = $this->buatUser('pencari');

        foreach (['pemilik', 'pencari'] as $role) {
            $this->actingAs($this->buatUser($role));

            $this->get(route('admin.pengguna.index'))
                ->assertForbidden();

            $this->post(
                route('admin.pengguna.store'),
                $this->dataPengguna()
            )->assertForbidden();

            $this->put(
                route('admin.pengguna.update', $target->id),
                $this->dataPengguna()
            )->assertForbidden();

            $this->delete(route('admin.pengguna.destroy', $target->id))
                ->assertForbidden();
        }

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
        ]);
    }

    public function test_pengguna_yang_masih_punya_kos_tidak_bisa_dihapus(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $this->buatKos($pemilik);

        $this->actingAs($this->buatUser('admin'))
            ->delete(route('admin.pengguna.destroy', $pemilik->id))
            ->assertSessionHas('galat');

        $this->assertDatabaseHas('users', [
            'id' => $pemilik->id,
        ]);
    }

    public function test_pengguna_tanpa_data_terkait_bisa_dihapus(): void
    {
        $pencari = $this->buatUser('pencari');

        $this->actingAs($this->buatUser('admin'))
            ->delete(route('admin.pengguna.destroy', $pencari->id))
            ->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseMissing('users', [
            'id' => $pencari->id,
        ]);
    }

    public function test_pencari_yang_punya_booking_ditolak_dengan_pesan_bukan_error_500(): void
    {
        $pencari = $this->buatUser('pencari');
        $kamar = $this->buatKamar(
            $this->buatKos($this->buatUser('pemilik'))
        );

        DB::table('bookings')->insert([
            'id_pencari' => $pencari->id,
            'id_kamar' => $kamar->id,
            'tanggal_booking' => now()->toDateString(),
            'tanggal_masuk_rencana' => now()->addWeek()->toDateString(),
            'lama_sewa_bulan' => 6,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($this->buatUser('admin'))
            ->delete(route('admin.pengguna.destroy', $pencari->id))
            ->assertRedirect()
            ->assertSessionHas('galat');

        $this->assertDatabaseHas('users', [
            'id' => $pencari->id,
        ]);
    }

    public function test_role_pemilik_tidak_bisa_diturunkan_selama_masih_punya_kos(): void
    {
        $pemilik = $this->buatUser('pemilik');
        $this->buatKos($pemilik);

        $this->actingAs($this->buatUser('admin'))
            ->put(route('admin.pengguna.update', $pemilik->id), [
                'name' => $pemilik->name,
                'email' => $pemilik->email,
                'role' => 'pencari',
                'status_akun' => 'aktif',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('pemilik', $pemilik->fresh()->role);
    }
}
