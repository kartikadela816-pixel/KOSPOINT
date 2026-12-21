<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->renameColumn('komentar', 'ulasan');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->string('status_ulasan')
                ->default('menunggu')
                ->after('ulasan');

            $table->text('catatan_admin')
                ->nullable()
                ->after('status_ulasan');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['status_ulasan', 'catatan_admin']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->renameColumn('ulasan', 'komentar');
        });
    }
};