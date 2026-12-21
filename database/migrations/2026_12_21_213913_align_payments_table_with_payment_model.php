
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->renameColumn('total_pembayaran', 'jumlah_bayar');
            $table->renameColumn('metode_bayar', 'metode_pembayaran');
            $table->renameColumn('catatan_pemeriksa', 'catatan');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE payments
                MODIFY status_pembayaran
                ENUM('menunggu', 'berhasil', 'ditolak')
                NOT NULL DEFAULT 'menunggu'
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE payments
                MODIFY status_pembayaran
                ENUM('menunggu', 'diverifikasi', 'ditolak')
                NOT NULL DEFAULT 'menunggu'
            ");
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->renameColumn('jumlah_bayar', 'total_pembayaran');
            $table->renameColumn('metode_pembayaran', 'metode_bayar');
            $table->renameColumn('catatan', 'catatan_pemeriksa');
        });
    }
};