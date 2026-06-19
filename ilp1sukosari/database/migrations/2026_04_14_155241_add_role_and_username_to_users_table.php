<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Mengubah username menjadi unik (Pastikan library doctrine/dbal terinstal jika di Laravel lama)
            // Di Laravel 11/12 sudah didukung bawaan.
            $table->string('username', 16)->unique()->change();

            // 2. Tambahkan kolom role jika belum ada
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('warga')->after('password');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kita hanya hapus role, username jangan dihapus (cukup dikembalikan tipenya jika perlu)
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};