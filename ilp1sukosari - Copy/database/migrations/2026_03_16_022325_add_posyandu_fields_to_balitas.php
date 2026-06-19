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
        Schema::table('balitas', function (Blueprint $table) {
            // Menggunakan after() agar posisi kolom rapi di database (opsional)
            $table->date('tanggal_posyandu')->nullable()->after('id');
            $table->string('jenis_kelamin', 1)->nullable()->after('nama'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('balitas', function (Blueprint $table) {
            // Sangat penting untuk menghapus kolom saat rollback
            $table->dropColumn(['tanggal_posyandu', 'jenis_kelamin']);
        });
    }
};