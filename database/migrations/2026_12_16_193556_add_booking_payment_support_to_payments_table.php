<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('jenis_pembayaran', 30)
                ->default('rutin')
                ->after('id_pencari');

            $table->unsignedBigInteger('id_booking')
                ->nullable()
                ->after('id_sewa');

            $table->foreign('id_booking')
                ->references('id')
                ->on('bookings')
                ->restrictOnDelete();

            $table->index('jenis_pembayaran');
        });

        // id_sewa hanya wajib untuk pembayaran rutin.
       Schema::table('payments', function (Blueprint $table) {
    $table->unsignedBigInteger('id_sewa')->nullable()->change();
});
    }

    public function down(): void
    {
        // Kembalikan id_sewa menjadi wajib hanya jika tidak ada nilai NULL.
        if (DB::table('payments')->whereNull('id_sewa')->exists()) {
            throw new RuntimeException(
                'Tidak dapat membatalkan migration: masih ada pembayaran tanpa id_sewa.'
            );
        }

      Schema::table('payments', function (Blueprint $table) {
    $table->unsignedBigInteger('id_sewa')->nullable(false)->change();
});

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['id_booking']);
            $table->dropIndex(['jenis_pembayaran']);
            $table->dropColumn(['id_booking', 'jenis_pembayaran']);
        });
    }
};
