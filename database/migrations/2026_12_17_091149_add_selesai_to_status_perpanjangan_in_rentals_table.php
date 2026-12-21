<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE rentals
                MODIFY status_perpanjangan
                ENUM('tidak_ada', 'diajukan', 'disetujui', 'ditolak', 'selesai')
                NOT NULL DEFAULT 'tidak_ada'
            ");
        }
    }

    public function down(): void
    {
        DB::table('rentals')
            ->where('status_perpanjangan', 'selesai')
            ->update(['status_perpanjangan' => 'disetujui']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE rentals
                MODIFY status_perpanjangan
                ENUM('tidak_ada', 'diajukan', 'disetujui', 'ditolak')
                NOT NULL DEFAULT 'tidak_ada'
            ");
        }
    }
};