
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. FAVORITES
        Schema::table('favorites', function (Blueprint $table) {
            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kos')
                ->constrained('kos')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['id_user', 'id_kos']);
        });

        // 2. PAYMENTS
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('id_sewa')
                ->constrained('rentals')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_pencari')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_pemeriksa')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->date('bulan_pembayaran');
            $table->date('batas_pembayaran');
            $table->decimal('harga_sewa', 12, 2);
            $table->decimal('denda', 12, 2)->default(0);
            $table->decimal('total_pembayaran', 12, 2);

            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('metode_bayar', 50)->nullable();
            $table->string('bukti_pembayaran')->nullable();

            $table->enum('status_pembayaran', [
                'menunggu',
                'diverifikasi',
                'ditolak',
            ])->default('menunggu');

            $table->text('catatan_pemeriksa')->nullable();
            $table->dateTime('tanggal_diperiksa')->nullable();

            $table->unique(['id_sewa', 'bulan_pembayaran']);
        });

        // 3. REVIEWS
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('id_sewa')
                ->unique()
                ->constrained('rentals')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->unsignedTinyInteger('rating');
            $table->text('ulasan')->nullable();

            $table->enum('status_ulasan', [
                'menunggu',
                'ditampilkan',
                'disembunyikan',
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();
        });

        // 4. REPORTS
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('id_pelapor')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kos')
                ->constrained('kos')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('jenis_laporan', 100);
            $table->text('keterangan');

            $table->enum('status_laporan', [
                'menunggu',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();
        });

        // 5. NOTIFICATIONS
        Schema::table('notifications', function (Blueprint $table) {
            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('judul');
            $table->text('pesan');
            $table->string('jenis_notifikasi', 100);
            $table->boolean('sudah_dibaca')->default(false);
        });

        // CONSTRAINT RATING 1-5 (khusus MySQL)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE reviews
                ADD CONSTRAINT reviews_rating_check
                CHECK (rating BETWEEN 1 AND 5)
            ");
        }
    }

    public function down(): void
    {
        // Hapus constraint rating (khusus MySQL)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE reviews
                DROP CHECK reviews_rating_check
            ");
        }

        // 5. NOTIFICATIONS
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropColumn([
                'id_user',
                'judul',
                'pesan',
                'jenis_notifikasi',
                'sudah_dibaca',
            ]);
        });

        // 4. REPORTS
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['id_pelapor']);
            $table->dropForeign(['id_kos']);
            $table->dropColumn([
                'id_pelapor',
                'id_kos',
                'jenis_laporan',
                'keterangan',
                'status_laporan',
                'catatan_admin',
            ]);
        });

        // 3. REVIEWS
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['id_sewa']);
            $table->dropUnique(['id_sewa']);
            $table->dropColumn([
                'id_sewa',
                'rating',
                'ulasan',
                'status_ulasan',
                'catatan_admin',
            ]);
        });

        // 2. PAYMENTS
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['id_sewa']);
            $table->dropForeign(['id_pencari']);
            $table->dropForeign(['id_pemeriksa']);
            $table->dropUnique(['id_sewa', 'bulan_pembayaran']);
            $table->dropColumn([
                'id_sewa',
                'id_pencari',
                'id_pemeriksa',
                'bulan_pembayaran',
                'batas_pembayaran',
                'harga_sewa',
                'denda',
                'total_pembayaran',
                'tanggal_bayar',
                'metode_bayar',
                'bukti_pembayaran',
                'status_pembayaran',
                'catatan_pemeriksa',
                'tanggal_diperiksa',
            ]);
        });

        // 1. FAVORITES
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropForeign(['id_kos']);
            $table->dropUnique(['id_user', 'id_kos']);
            $table->dropColumn(['id_user', 'id_kos']);
        });
    }
};
