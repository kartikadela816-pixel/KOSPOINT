<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropForeign('favorites_id_user_foreign');
            $table->dropForeign('favorites_id_kos_foreign');
            $table->dropUnique('favorites_user_kos_unique');

            $table->dropColumn(['id_user', 'id_kos']);
        });
    }

    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_kos')
                ->nullable()
                ->constrained('kos')
                ->cascadeOnDelete();

            $table->unique(['id_user', 'id_kos']);
        });
    }
};