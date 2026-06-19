<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('remajas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik')->unique();
            $table->date('tanggal_lahir');
            $table->string('nama_ortu')->nullable();
            $table->string('alamat')->nullable();
            $table->date('tgl_posyandu')->nullable();
            $table->string('jenis_kelamin'); // PASTIKAN TULISANNYA jenis_kelamin
            $table->integer('berat_badan')->default(0);
            $table->integer('tinggi_badan')->default(0);
            $table->integer('lingkar_perut')->default(0);
            $table->string('tensi')->nullable();
            $table->integer('gds')->default(0);
            $table->integer('kolesterol')->default(0);
            $table->integer('asam_urat')->default(0);
            $table->text('catatan_layanan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remajas');
    }
};