<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway_provider', 50)->nullable();
            $table->string('gateway_reference', 100)->nullable()->unique();
            $table->string('gateway_status', 30)->nullable();
            $table->text('gateway_qr_payload')->nullable();
            $table->dateTime('gateway_expires_at')->nullable();
            $table->dateTime('gateway_paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['gateway_reference']);

            $table->dropColumn([
                'gateway_provider',
                'gateway_reference',
                'gateway_status',
                'gateway_qr_payload',
                'gateway_expires_at',
                'gateway_paid_at',
            ]);
        });
    }
};