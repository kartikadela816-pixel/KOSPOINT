<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BookingSewaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // ===== Akun Pencari Contoh =====
        $akun = [
            [
                'name' => 'Pencari Contoh',
                'email' => 'pencari.contoh@kospoint.test',
                'role' => 'pencari',
            ],
            [
                'name' => 'Pencari Contoh 2',
                'email' => 'pencari2.contoh@kospoint.test',
                'role' => 'pencari',
            ],
        ];

        foreach ($akun as $a) {
            DB::table('users')->insertOrIgnore([
                'name' => $a['name'],
                'email' => $a['email'],
                'password' => Hash::make('password123'),
                'nomor_hp' => '081234567890',
                'role' => $a['role'],
                'status_akun' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $idPencari = DB::table('users')
            ->where('email', 'pencari.contoh@kospoint.test')
            ->value('id');

        $idPencari2 = DB::table('users')
            ->where('email', 'pencari2.contoh@kospoint.test')
            ->value('id');

        if (!$idPencari || !$idPencari2) {
            throw new \RuntimeException('Akun pencari contoh tidak berhasil ditemukan.');
        }

        // ===== Ambil Data Kamar dari KosSeeder =====
        // Kamar untuk booking menunggu (Kamar 104 - Kos Putri Melati)
        $kamar104 = DB::table('kamar_kos')
            ->join('kos', 'kamar_kos.id_kos', '=', 'kos.id')
            ->where('kos.nama_kos', 'Kos Putri Melati')
            ->where('kamar_kos.nomor_kamar', '104')
            ->select('kamar_kos.*')
            ->first();

        // Kamar untuk sewa aktif (Kamar 01 - Kos Putra Gandrung)
        $kamar01 = DB::table('kamar_kos')
            ->join('kos', 'kamar_kos.id_kos', '=', 'kos.id')
            ->where('kos.nama_kos', 'Kos Putra Gandrung')
            ->where('kamar_kos.nomor_kamar', '01')
            ->select('kamar_kos.*')
            ->first();

        if (!$kamar104 || !$kamar01) {
            throw new \RuntimeException('Data kamar dari KosSeeder tidak ditemukan. Pastikan KosSeeder sudah dijalankan.');
        }

        // ===== Booking menunggu (Kamar 104 - Kos Putri Melati) =====
        if (!DB::table('bookings')->where('id_kamar', $kamar104->id)->exists()) {
            DB::table('bookings')->insert([
                'id_pencari' => $idPencari,
                'id_kamar' => $kamar104->id,
                'tanggal_booking' => $now,
                'tanggal_masuk_rencana' => $now->copy()->addDays(7)->toDateString(),
                'lama_sewa_bulan' => 6,
                'status_booking' => 'menunggu',
                'catatan_pencari' => 'Mohon konfirmasi secepatnya.',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('kamar_kos')
                ->where('id', $kamar104->id)
                ->update(['status_kamar' => 'dipesan']);
        }

        // ===== Booking diterima + sewa aktif (Kamar 01 - Kos Putra Gandrung) =====
        if (!DB::table('bookings')->where('id_kamar', $kamar01->id)->exists()) {
            $mulai = $now->copy()->subMonth();

            $idBooking = DB::table('bookings')->insertGetId([
                'id_pencari' => $idPencari2,
                'id_kamar' => $kamar01->id,
                'tanggal_booking' => $mulai->copy()->subDays(3),
                'tanggal_masuk_rencana' => $mulai->toDateString(),
                'lama_sewa_bulan' => 12,
                'status_booking' => 'diterima',
                'catatan_pemilik' => 'Silakan masuk sesuai tanggal.',
                'tanggal_ditanggapi' => $mulai->copy()->subDays(2),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('rentals')->insertOrIgnore([
                'id_booking' => $idBooking,
                'id_pencari' => $idPencari2,
                'id_kamar' => $kamar01->id,
                'tanggal_mulai' => $mulai->toDateString(),
                'tanggal_selesai' => $mulai->copy()->addMonths(12)->toDateString(),
                'harga_per_bulan' => $kamar01->harga_per_bulan,
                'uang_jaminan' => $kamar01->uang_jaminan,
                'status_sewa' => 'aktif',
                'status_perpanjangan' => 'tidak_ada',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('kamar_kos')
                ->where('id', $kamar01->id)
                ->update(['status_kamar' => 'terisi']);
        }
    }
}
