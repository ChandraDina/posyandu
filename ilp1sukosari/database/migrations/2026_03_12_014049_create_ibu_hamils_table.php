<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('ibu_hamils', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('nik', 16)->unique();
        $table->date('tanggal_lahir');
        $table->string('berat_badan');
        $table->string('lila');
        $table->string('tfu');
        $table->string('djj');
        $table->string('tablet_fe');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ibu_hamils');
    }
};
