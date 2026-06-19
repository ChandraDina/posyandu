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
        // Menambahkan kolom 'foto' ke tabel 'users'
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus kolom 'foto' jika migrasi di-rollback
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};