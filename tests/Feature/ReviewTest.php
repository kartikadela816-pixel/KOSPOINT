<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kos;
use App\Models\KamarKos;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function buatRental(User $pencari, User $pemilik): Rental
    {
        $kos = Kos::create([
            'id_pemilik' => $pemilik->id,
            'nama_kos' => 'Kos Pengujian',
            'jenis_kos' => 'putri',
            'alamat' => 'Banyuwangi',
            'status_kos' => 'aktif',
        ]);

        $kamar = KamarKos::create([
            'id_kos' => $kos->id,
            'nomor_kamar' => '101',
            'harga_per_bulan' => 800000,
            'uang_jaminan' => 0,
            'jenis_kamar_mandi' => 'luar',
            'status_kamar' => 'terisi',
        ]);

        $booking = Booking::create([
            'id_pencari' => $pencari->id,
            'id_kamar' => $kamar->id,
            'tanggal_booking' => now(),
            'tanggal_masuk_rencana' => now()->toDateString(),
            'lama_sewa_bulan' => 1,
            'status_booking' => 'diterima',
        ]);

        return Rental::create([
            'id_booking' => $booking->id,
            'id_pencari' => $pencari->id,
            'id_kamar' => $kamar->id,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addMonth()->toDateString(),
            'harga_per_bulan' => 800000,
            'uang_jaminan' => 0,
            'status_sewa' => 'aktif',
            'status_perpanjangan' => 'tidak_ada',
        ]);
    }

    public function test_pengguna_belum_login_diarahkan_ke_login(): void
    {
        $response = $this->get('/ulasan');

        $response->assertRedirect('/login');
    }

    public function test_pencari_dapat_membuka_halaman_ulasan(): void
    {
        $pencari = User::factory()->create(['role' => 'pencari']);

        $response = $this->actingAs($pencari)->get('/ulasan');

        $response->assertStatus(200);
    }

    public function test_pencari_dapat_mengirim_ulasan(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pencari = User::factory()->create(['role' => 'pencari']);

        $rental = $this->buatRental($pencari, $pemilik);

        $response = $this->actingAs($pencari)->post('/ulasan', [
            'id_sewa' => $rental->id,
            'rating' => 5,
            'komentar' => 'Kos nyaman dan bersih.',
        ]);

        $response->assertRedirect(route('reviews.index'));

        $this->assertDatabaseHas('reviews', [
            'id_sewa' => $rental->id,
            'rating' => 5,
            'komentar' => 'Kos nyaman dan bersih.',
        ]);
    }

    public function test_pencari_tidak_dapat_mengulas_sewa_milik_pengguna_lain(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pencariSatu = User::factory()->create(['role' => 'pencari']);
        $pencariDua = User::factory()->create(['role' => 'pencari']);

        $rental = $this->buatRental($pencariDua, $pemilik);

        $response = $this->actingAs($pencariSatu)->post('/ulasan', [
            'id_sewa' => $rental->id,
            'rating' => 5,
            'komentar' => 'Ulasan tidak sah.',
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('reviews', [
            'id_sewa' => $rental->id,
        ]);
    }

    public function test_satu_sewa_tidak_dapat_diberi_ulasan_dua_kali(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pencari = User::factory()->create(['role' => 'pencari']);

        $rental = $this->buatRental($pencari, $pemilik);

        Review::create([
            'id_sewa' => $rental->id,
            'rating' => 4,
            'komentar' => 'Ulasan pertama.',
        ]);

        $response = $this->actingAs($pencari)->post('/ulasan', [
            'id_sewa' => $rental->id,
            'rating' => 5,
            'komentar' => 'Ulasan kedua.',
        ]);

        $response->assertSessionHasErrors('id_sewa');

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_admin_dapat_melihat_semua_ulasan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pencari = User::factory()->create(['role' => 'pencari']);

        $rental = $this->buatRental($pencari, $pemilik);

        Review::create([
            'id_sewa' => $rental->id,
            'rating' => 5,
            'komentar' => 'Kos bagus.',
        ]);

        $response = $this->actingAs($admin)->get('/admin/ulasan');

        $response->assertStatus(200);
        $response->assertSee('Kos bagus.');
    }

    public function test_pemilik_dapat_melihat_ulasan_kos_miliknya(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pencari = User::factory()->create(['role' => 'pencari']);

        $rental = $this->buatRental($pencari, $pemilik);

        Review::create([
            'id_sewa' => $rental->id,
            'rating' => 5,
            'komentar' => 'Kos nyaman.',
        ]);

        $response = $this->actingAs($pemilik)->get('/pemilik/ulasan');

        $response->assertStatus(200);
        $response->assertSee('Kos nyaman.');
    }
}
