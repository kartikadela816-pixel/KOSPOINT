
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Struktur tabel notifications sudah tersedia.
        // Tidak perlu menambahkan kolom kembali.
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena struktur tabel
        // sudah digunakan oleh aplikasi.
    }
};
