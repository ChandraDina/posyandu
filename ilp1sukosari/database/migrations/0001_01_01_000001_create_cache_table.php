<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Ini otomatis INT AUTO_INCREMENT dan Primary Key
            $table->string('nama', 45);
            $table->string('password', 20); // Panjang diganti 255 untuk menampung hash bcrypt Laravel
            $table->enum('status', ['admin', 'petugas']); // Sesuaikan dengan opsi enum sistemmu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};