<?php

namespace Database\Seeders;

use App\Models\Rental;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil sewa milik akun pencari contoh.
        $rental = Rental::whereHas('pencari', function ($query) {
            $query->where('email', 'pencari2.contoh@kospoint.test');
        })->first();

        // Hentikan proses jika sewa contoh belum tersedia.
        if (! $rental) {
            $this->command?->warn('Sewa contoh belum tersedia. ReviewSeeder dilewati.');
            return;
        }

        // Buat satu ulasan tanpa menggandakan data.
        Review::firstOrCreate(
            ['id_sewa' => $rental->id],
            [
                'rating' => 5,
                'komentar' => 'Kos nyaman, bersih, dan fasilitasnya baik.',
            ]
        );
    }
}
