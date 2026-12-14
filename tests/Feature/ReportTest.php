<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Report;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_belum_login_diarahkan_ke_login(): void
    {
        $response = $this->get('/laporan');

        $response->assertRedirect('/login');
    }

    public function test_pencari_dapat_membuka_halaman_laporan(): void
    {
        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        $response = $this->actingAs($pencari)
            ->get('/laporan');

        $response->assertStatus(200);
    }

    public function test_admin_dapat_melihat_semua_laporan(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        Report::create([
            'id_pelapor' => $pencari->id,
            'judul' => 'Laporan fasilitas kos',
            'isi_laporan' => 'Lampu kamar mandi rusak.',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan fasilitas kos');
    }

    public function test_pencari_dapat_mengirim_laporan(): void
    {
        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        $response = $this->actingAs($pencari)
            ->post(route('reports.store'), [
                'judul' => 'Laporan fasilitas kos',
                'isi_laporan' => 'Lampu kamar mandi rusak.',
            ]);

        $response->assertRedirect(route('reports.index'));

        $this->assertDatabaseHas('reports', [
            'id_pelapor' => $pencari->id,
            'judul' => 'Laporan fasilitas kos',
            'isi_laporan' => 'Lampu kamar mandi rusak.',
            'status' => 'menunggu',
        ]);
    }

    public function test_laporan_tidak_dapat_dikirim_jika_judul_kosong(): void
    {
        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        $response = $this->actingAs($pencari)
            ->post(route('reports.store'), [
                'judul' => '',
                'isi_laporan' => 'Lampu kamar mandi rusak.',
            ]);

        $response->assertSessionHasErrors('judul');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_admin_dapat_memperbarui_laporan_dan_mengirim_notifikasi(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        $report = Report::create([
            'id_pelapor' => $pencari->id,
            'judul' => 'Laporan fasilitas kos',
            'isi_laporan' => 'Lampu kamar mandi rusak.',
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.reports.update', $report->id), [
                'status' => 'diproses',
                'tanggapan' => 'Laporan sedang ditindaklanjuti.',
            ]);

        $response->assertRedirect(route('admin.reports.index'));

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => 'diproses',
            'tanggapan' => 'Laporan sedang ditindaklanjuti.',
        ]);

        $this->assertDatabaseHas('notifications', [
            'id_user' => $pencari->id,
            'judul' => 'Pembaruan Laporan',
            'tipe' => 'laporan',
        ]);
    }

    public function test_pencari_tidak_dapat_memperbarui_laporan_melalui_route_admin(): void
    {
        $pencari = User::factory()->create([
            'role' => 'pencari',
        ]);

        $pelapor = User::factory()->create([
            'role' => 'pencari',
        ]);

        $report = Report::create([
            'id_pelapor' => $pelapor->id,
            'judul' => 'Laporan fasilitas kos',
            'isi_laporan' => 'Lampu kamar mandi rusak.',
        ]);

        $response = $this->actingAs($pencari)
            ->patch(route('admin.reports.update', $report->id), [
                'status' => 'selesai',
                'tanggapan' => 'Sudah diperbaiki.',
            ]);

        $response->assertStatus(403);
    }
}
