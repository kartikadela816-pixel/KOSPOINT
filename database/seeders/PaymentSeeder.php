<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil sewa milik akun pencari contoh.
        $rental = Rental::whereHas('pencari', function ($query) {
            $query->where('email', 'pencari2.contoh@kospoint.test');
        })->first();

        // Hentikan proses jika sewa contoh belum tersedia.
        if (! $rental) {
            $this->command?->warn('Sewa contoh belum tersedia. PaymentSeeder dilewati.');
            return;
        }

        // Buat satu pembayaran contoh tanpa menggandakan data.
        Payment::firstOrCreate(
            [
                'id_sewa' => $rental->id,
                'id_pencari' => $rental->id_pencari,
                'jumlah_bayar' => 800000,
                'metode_pembayaran' => 'Transfer Bank',
            ],
            [
                'bukti_pembayaran' => null,
                'tanggal_bayar' => now(),
                'status_pembayaran' => 'menunggu',
                'catatan' => 'Pembayaran contoh dari seeder.',
            ]
        );
    }
}
