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
    Schema::table('remajas', function (Blueprint $table) {
        // Tambahkan kolom yang tadi dibilang "no such column"
        if (!Schema::hasColumn('remajas', 'nama_ortu')) {
            $table->string('nama_ortu')->nullable();
        }
        if (!Schema::hasColumn('remajas', 'tinggi_badan')) {
            $table->string('tinggi_badan')->nullable();
        }
        if (!Schema::hasColumn('remajas', 'lingkar_perut')) {
            $table->string('lingkar_perut')->nullable();
        }
        if (!Schema::hasColumn('remajas', 'catatan_layanan')) {
            $table->text('catatan_layanan')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('remajas', function (Blueprint $table) {
            //
        });
    }
};
