<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kos;
use App\Models\KamarKos;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_belum_login_diarahkan_ke_login(): void
    {
        $response = $this->get('/pembayaran');

        $response->assertRedirect('/login');
    }

    public function test_pencari_dapat_membuka_halaman_pembayaran(): void
    {
        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        $response = $this->actingAs($pencari)
            ->get('/pembayaran');

        $response->assertStatus(200);
    }

    public function test_admin_tidak_dapat_membuka_halaman_pembayaran_pencari(): void
{
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($admin)
        ->get('/pembayaran');

    $response->assertStatus(403);
}

public function test_formulir_pembayaran_menampilkan_pesan_jika_belum_ada_sewa_aktif(): void
{
    $pencari = User::factory()->create([
        'role' => 'pencari',
    ]);

    $response = $this->actingAs($pencari)
        ->get('/pembayaran/tambah');

    $response->assertStatus(200);

    $response->assertSee('Anda belum memiliki data sewa aktif.');
}

public function test_formulir_pembayaran_muncul_jika_pencari_memiliki_sewa_aktif(): void
{
    $pemilik = User::factory()->create([
        'role' => 'pemilik',
    ]);

    $pencari = User::factory()->create([
        'role' => 'pencari',
    ]);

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

    $rental = Rental::create([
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

    $response = $this->actingAs($pencari)
        ->get('/pembayaran/tambah');

    $response->assertStatus(200);
    $response->assertSee('Pilih Data Sewa');
    $response->assertSee('Sewa #' . $rental->id);
}

public function test_pencari_dapat_mengirim_pembayaran(): void
{
    Storage::fake('public');

    // Siapkan akun
    $pemilik = User::factory()->create([
        'role' => 'pemilik',
    ]);

    $pencari = User::factory()->create([
        'role' => 'pencari',
    ]);

    // Siapkan kos
    $kos = Kos::create([
        'id_pemilik' => $pemilik->id,
        'nama_kos' => 'Kos Pengujian',
        'jenis_kos' => 'putri',
        'alamat' => 'Banyuwangi',
        'status_kos' => 'aktif',
    ]);

    // Siapkan kamar
    $kamar = KamarKos::create([
        'id_kos' => $kos->id,
        'nomor_kamar' => '101',
        'harga_per_bulan' => 800000,
        'uang_jaminan' => 0,
        'jenis_kamar_mandi' => 'luar',
        'status_kamar' => 'terisi',
    ]);

    // Siapkan booking
    $booking = Booking::create([
        'id_pencari' => $pencari->id,
        'id_kamar' => $kamar->id,
        'tanggal_booking' => now(),
        'tanggal_masuk_rencana' => now()->toDateString(),
        'lama_sewa_bulan' => 1,
        'status_booking' => 'diterima',
    ]);

    // Siapkan rental aktif
    $rental = Rental::create([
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

    // Kirim pembayaran
    $response = $this->actingAs($pencari)
        ->post('/pembayaran', [
            'id_sewa' => $rental->id,
            'jumlah_bayar' => 800000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

    // Periksa hasil
    $response->assertRedirect(route('payments.index'));

    $this->assertDatabaseHas('payments', [
        'id_sewa' => $rental->id,
        'id_pencari' => $pencari->id,
        'jumlah_bayar' => 800000,
        'metode_pembayaran' => 'Transfer Bank',
        'status_pembayaran' => 'menunggu',
    ]);

    $payment = \App\Models\Payment::first();

    $this->assertNotNull($payment->bukti_pembayaran);

    Storage::disk('public')->assertExists($payment->bukti_pembayaran);
}

public function test_admin_dapat_menyetujui_pembayaran(): void
{
    // Membuat akun pemilik, pencari, dan admin
    $pemilik = User::factory()->create([
        'role' => 'pemilik',
    ]);

    $pencari = User::factory()->create([
        'role' => 'pencari',
    ]);

    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    // Membuat kos
    $kos = Kos::create([
        'id_pemilik' => $pemilik->id,
        'nama_kos' => 'Kos Pengujian',
        'jenis_kos' => 'putri',
        'alamat' => 'Banyuwangi',
        'status_kos' => 'aktif',
    ]);

    // Membuat kamar
    $kamar = KamarKos::create([
        'id_kos' => $kos->id,
        'nomor_kamar' => '101',
        'harga_per_bulan' => 800000,
        'uang_jaminan' => 0,
        'jenis_kamar_mandi' => 'luar',
        'status_kamar' => 'terisi',
    ]);

    // Membuat booking
    $booking = Booking::create([
        'id_pencari' => $pencari->id,
        'id_kamar' => $kamar->id,
        'tanggal_booking' => now(),
        'tanggal_masuk_rencana' => now()->toDateString(),
        'lama_sewa_bulan' => 1,
        'status_booking' => 'diterima',
    ]);

    // Membuat rental
    $rental = Rental::create([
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

    // Membuat pembayaran dengan rental yang benar
    $payment = Payment::create([
        'id_sewa' => $rental->id,
        'id_pencari' => $pencari->id,
        'jumlah_bayar' => 800000,
        'metode_pembayaran' => 'Transfer Bank',
        'bukti_pembayaran' => 'bukti-pembayaran/bukti.jpg',
        'tanggal_bayar' => now(),
        'status_pembayaran' => 'menunggu',
    ]);

    // Admin menyetujui pembayaran
    $response = $this->actingAs($admin)
        ->patch(route('admin.payments.approve', $payment->id));

    // Memastikan admin diarahkan kembali ke halaman pembayaran
    $response->assertRedirect(route('admin.payments.index'));

    // Memastikan status pembayaran berubah menjadi berhasil
    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'status_pembayaran' => 'berhasil',
    ]);

    // Memastikan notifikasi berhasil dibuat
    $this->assertDatabaseHas('notifications', [
        'id_user' => $pencari->id,
        'judul' => 'Pembayaran Berhasil',
        'tipe' => 'pembayaran',
    ]);
}


public function test_admin_dapat_menolak_pembayaran(): void
{
    $pemilik = User::factory()->create([
        'role' => 'pemilik',
    ]);

    $pencari = User::factory()->create([
        'role' => 'pencari',
    ]);

    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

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

    $rental = Rental::create([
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

    $payment = Payment::create([
        'id_sewa' => $rental->id,
        'id_pencari' => $pencari->id,
        'jumlah_bayar' => 800000,
        'metode_pembayaran' => 'Transfer Bank',
        'bukti_pembayaran' => 'bukti-pembayaran/bukti.jpg',
        'tanggal_bayar' => now(),
        'status_pembayaran' => 'menunggu',
    ]);

    $response = $this->actingAs($admin)
        ->patch(route('admin.payments.reject', $payment->id));

    $response->assertRedirect(route('admin.payments.index'));

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'status_pembayaran' => 'ditolak',
    ]);

    $this->assertDatabaseHas('notifications', [
        'id_user' => $pencari->id,
        'judul' => 'Pembayaran Ditolak',
        'tipe' => 'pembayaran',
    ]);
}

}
