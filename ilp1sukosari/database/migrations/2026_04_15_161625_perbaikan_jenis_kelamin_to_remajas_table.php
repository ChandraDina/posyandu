<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('remajas', function (Blueprint $table) {
            // 1. Tambah kolom baru jika belum ada
            if (!Schema::hasColumn('remajas', 'jenis_kelamin')) {
                $table->string('jenis_kelamin')->nullable()->after('alamat');
            }

            // 2. Hapus kolom 'jk' yang menyebabkan error NOT NULL
            if (Schema::hasColumn('remajas', 'jk')) {
                $table->dropColumn('jk');
            }
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('remajas', function (Blueprint $table) {
            // Hapus kolom baru
            if (Schema::hasColumn('remajas', 'jenis_kelamin')) {
                $table->dropColumn('jenis_kelamin');
            }
            
            // Kembalikan kolom 'jk' (opsional, agar database balik ke struktur awal)
            if (!Schema::hasColumn('remajas', 'jk')) {
                $table->string('jk')->nullable();
            }
        });
    }
};