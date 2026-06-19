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
    Schema::create('balita', function (Table $table) {
        $table->id();
        $table->string('nik', 16)->unique();
        $table->string('nama_balita');
        $table->date('tgl_lahir');
        $table->enum('jk', ['Laki-laki', 'Perempuan']);
        $table->decimal('bb_lahir', 5, 2);
        $table->decimal('pb_lahir', 5, 2);
        $table->string('nama_orang_tua');
        $table->text('alamat');
        $table->date('tgl_posyandu');
        $table->decimal('berat_badan', 5, 2);
        $table->decimal('panjang_badan', 5, 2);
        $table->decimal('lingkar_kepala', 5, 2);
        $table->decimal('lingkar_lengan', 5, 2);
        $table->integer('umur_bulan');
        $table->timestamps(); // Ini akan membuat kolom created_at & updated_at
    });

}

public function down(): void
{
    Schema::table('balitas', function (Blueprint $table) {
        $table->dropColumn(['nama_orangtua', 'alamat']);
    });
}
};
