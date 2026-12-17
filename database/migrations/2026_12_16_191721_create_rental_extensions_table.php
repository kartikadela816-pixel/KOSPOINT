
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_extensions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_sewa')
                ->constrained('rentals')
                ->cascadeOnDelete();

            $table->date('tanggal_selesai_sebelumnya');
            $table->date('tanggal_selesai_diminta');

            $table->enum('status_perpanjangan', [
                'diajukan',
                'ditolak',
                'disetujui',
                'selesai',
            ])->default('diajukan');

            $table->text('catatan_pencari')->nullable();
            $table->text('catatan_pemilik')->nullable();

            $table->dateTime('tanggal_ditanggapi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_extensions');
    }
};