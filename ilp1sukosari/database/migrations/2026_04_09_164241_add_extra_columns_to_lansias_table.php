<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lansias', function (Blueprint $table) {
            // Kita cek satu-satu, kalau belum ada baru buat
            if (!Schema::hasColumn('lansias', 'jenis_kelamin')) {
                $table->string('jenis_kelamin')->nullable()->after('tanggal_lahir');
            }
            if (!Schema::hasColumn('lansias', 'status_nikah')) {
                $table->string('status_nikah')->nullable()->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('lansias', 'alamat')) {
                $table->text('alamat')->nullable()->after('status_nikah');
            }
            if (!Schema::hasColumn('lansias', 'tgl_posyandu')) {
                $table->date('tgl_posyandu')->nullable();
            }
            if (!Schema::hasColumn('lansias', 'tinggi_badan')) {
                $table->decimal('tinggi_badan', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('lansias', 'imt')) {
                $table->decimal('imt', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('lansias', 'lingkar_perut')) {
                $table->string('lingkar_perut')->nullable();
            }
            if (!Schema::hasColumn('lansias', 'kb')) {
                $table->string('kb')->nullable();
            }
            if (!Schema::hasColumn('lansias', 'edukasi')) {
                $table->text('edukasi')->nullable();
            }
            if (!Schema::hasColumn('lansias', 'gds')) {
                $table->string('gds')->nullable();
            }
            if (!Schema::hasColumn('lansias', 'kolesterol')) {
                $table->string('kolesterol')->nullable();
            }
            if (!Schema::hasColumn('lansias', 'asam_urat')) {
                $table->string('asam_urat')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('lansias', function (Blueprint $table) {
            // Kosongkan saja atau drop jika yakin
        });
    }
};