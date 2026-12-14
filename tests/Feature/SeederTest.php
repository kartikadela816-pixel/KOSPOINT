<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Review;
use App\Models\Rental;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_membuat_data_pembayaran_dan_ulasan(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'pencari2.contoh@kospoint.test',
        ]);

        $this->assertDatabaseHas('kos', [
            'nama_kos' => 'Kos Contoh Booking',
        ]);

        $rental = Rental::whereHas('pencari', function ($query) {
            $query->where('email', 'pencari2.contoh@kospoint.test');
        })->first();

        $this->assertNotNull($rental);

        $this->assertDatabaseHas('payments', [
            'id_sewa' => $rental->id,
            'status_pembayaran' => 'menunggu',
        ]);

        $this->assertDatabaseHas('reviews', [
            'id_sewa' => $rental->id,
            'rating' => 5,
        ]);

        $this->assertSame(1, Payment::count());
        $this->assertSame(1, Review::count());
    }
}
