<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('kos_id')
                ->after('user_id')
                ->constrained('kos')
                ->cascadeOnDelete();

            // Mencegah kos yang sama disimpan dua kali oleh pengguna yang sama.
            $table->unique(['user_id', 'kos_id']);
        });
    }

    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['kos_id']);
            $table->dropUnique(['user_id', 'kos_id']);
            $table->dropColumn(['user_id', 'kos_id']);
        });
    }
};