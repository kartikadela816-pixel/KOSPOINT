<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun demo KOSPOINT.
     * Password seluruh akun baru: password
     *
     * firstOrCreate digunakan agar data akun yang sudah ada
     * tidak ditimpa saat seeder dijalankan kembali.
     */
    public function run(): void
    {
        $akun = [
            [
                'name' => 'Super Admin KOSPOINT',
                'email' => 'superadmin@kospoint.test',
                'nomor_hp' => '080000000001',
                'role' => 'super_admin',
                'status_akun' => 'aktif',
            ],
            [
                'name' => 'Admin KOSPOINT',
                'email' => 'admin@kospoint.test',
                'nomor_hp' => '080000000002',
                'role' => 'admin',
                'status_akun' => 'aktif',
            ],
            [
                'name' => 'Pemilik Kos',
                'email' => 'pemilik@kospoint.test',
                'nomor_hp' => '080000000003',
                'role' => 'pemilik',
                'status_akun' => 'aktif',
            ],
            [
                'name' => 'Budi Hendra',
                'email' => 'pemilik2@kospoint.test',
                'nomor_hp' => '080000000004',
                'role' => 'pemilik',
                'status_akun' => 'aktif',
            ],
            [
                'name' => 'Pencari Kos',
                'email' => 'pencari@kospoint.test',
                'nomor_hp' => '080000000005',
                'role' => 'pencari',
                'status_akun' => 'aktif',
            ],
            [
                'name' => 'Nadia Safira',
                'email' => 'pencari2@kospoint.test',
                'nomor_hp' => '080000000006',
                'role' => 'pencari',
                'status_akun' => 'aktif',
            ],
            [
                'name' => 'Akun Demo Nonaktif',
                'email' => 'nonaktif@kospoint.test',
                'nomor_hp' => '080000000007',
                'role' => 'pencari',
                'status_akun' => 'nonaktif',
            ],
        ];

        foreach ($akun as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    ...$data,
                    'password' => 'password',
                ]
            );
        }
    }
}
