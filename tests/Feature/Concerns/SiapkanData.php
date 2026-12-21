<?php

namespace Tests\Feature\Concerns;

use App\Models\KamarKos;
use App\Models\Kos;
use App\Models\User;

/**
 * Fungsi bantu untuk membuat data uji (pengguna, kos, dan kamar).
 */
trait SiapkanData
{
    protected function buatUser(string $role, array $data = []): User
{
    return User::factory()->create($data + [
        'role' => $role,
        'admin_type' => $role === 'admin' ? 'admin1' : null,
        'status_akun' => 'aktif',
    ]);
}

    protected function buatKos(User $pemilik, array $data = []): Kos
    {
        return Kos::create($data + [
            'id_pemilik' => $pemilik->id,
            'nama_kos' => 'Kos Contoh',
            'jenis_kos' => 'campur',
            'alamat' => 'Jalan Contoh No. 1, Banyuwangi',
            'status_kos' => 'aktif',
        ]);
    }

    protected function buatKamar(Kos $kos, array $data = []): KamarKos
    {
        return $kos->kamar()->create($data + [
            'nomor_kamar' => '101',
            'harga_per_bulan' => 1000000,
            'uang_jaminan' => 0,
            'jenis_kamar_mandi' => 'dalam',
            'status_kamar' => 'tersedia',
        ]);
    }

    /** Data kos yang valid untuk dikirim lewat form. */
    protected function dataKos(array $ganti = []): array
    {
        return $ganti + [
            'nama_kos' => 'Kos Baru',
            'jenis_kos' => 'putri',
            'alamat' => 'Jalan Baru No. 5, Banyuwangi',
            'status_kos' => 'draft',
        ];
    }

    /** Data kamar yang valid untuk dikirim lewat form. */
    protected function dataKamar(array $ganti = []): array
    {
        return $ganti + [
            'nomor_kamar' => '201',
            'harga_per_bulan' => 1500000,
            'uang_jaminan' => 500000,
            'jenis_kamar_mandi' => 'dalam',
            'status_kamar' => 'tersedia',
        ];
    }
}
