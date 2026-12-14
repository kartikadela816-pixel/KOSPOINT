<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_belum_login_diarahkan_ke_login(): void
    {
        $response = $this->get('/notifikasi');

        $response->assertRedirect('/login');
    }

    public function test_pengguna_dapat_melihat_notifikasi_miliknya(): void
    {
        $pengguna = User::factory()->create([
            'role' => 'pencari',
        ]);

        Notification::create([
            'id_user' => $pengguna->id,
            'judul' => 'Pembayaran Berhasil',
            'pesan' => 'Pembayaran kamu telah disetujui.',
            'tipe' => 'pembayaran',
        ]);

        $response = $this->actingAs($pengguna)
            ->get('/notifikasi');

        $response->assertStatus(200);
        $response->assertSee('Pembayaran Berhasil');
        $response->assertSee('Pembayaran kamu telah disetujui.');
    }

    public function test_pengguna_hanya_melihat_notifikasi_miliknya(): void
    {
        $penggunaSatu = User::factory()->create([
            'role' => 'pencari',
        ]);

        $penggunaDua = User::factory()->create([
            'role' => 'pencari',
        ]);

        Notification::create([
            'id_user' => $penggunaSatu->id,
            'judul' => 'Notifikasi Milik Satu',
            'pesan' => 'Pesan untuk pengguna satu.',
            'tipe' => 'pembayaran',
        ]);

        Notification::create([
            'id_user' => $penggunaDua->id,
            'judul' => 'Notifikasi Milik Dua',
            'pesan' => 'Pesan untuk pengguna dua.',
            'tipe' => 'laporan',
        ]);

        $response = $this->actingAs($penggunaSatu)
            ->get('/notifikasi');

        $response->assertStatus(200);
        $response->assertSee('Notifikasi Milik Satu');
        $response->assertDontSee('Notifikasi Milik Dua');
    }

    public function test_pengguna_dapat_menandai_notifikasi_sebagai_dibaca(): void
    {
        $pengguna = User::factory()->create([
            'role' => 'pencari',
        ]);

        $notification = Notification::create([
            'id_user' => $pengguna->id,
            'judul' => 'Pembayaran Berhasil',
            'pesan' => 'Pembayaran telah disetujui.',
            'tipe' => 'pembayaran',
            'dibaca' => false,
        ]);

        $response = $this->actingAs($pengguna)
            ->patch(route('notifications.read', $notification->id));

        $response->assertRedirect(route('notifications.index'));

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'dibaca' => true,
        ]);
    }

    public function test_pengguna_tidak_dapat_menandai_notifikasi_milik_orang_lain(): void
    {
        $penggunaSatu = User::factory()->create([
            'role' => 'pencari',
        ]);

        $penggunaDua = User::factory()->create([
            'role' => 'pencari',
        ]);

        $notification = Notification::create([
            'id_user' => $penggunaDua->id,
            'judul' => 'Notifikasi Pribadi',
            'pesan' => 'Pesan rahasia.',
            'tipe' => 'laporan',
            'dibaca' => false,
        ]);

        $response = $this->actingAs($penggunaSatu)
            ->patch(route('notifications.read', $notification->id));

        $response->assertNotFound();

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'dibaca' => false,
        ]);
    }
}
