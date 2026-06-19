<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IbuHamil extends Model
{
    use HasFactory;

    protected $table = 'ibu_hamil';

    // Cukup gunakan $fillable saja, buang $guarded agar tidak konflik
    protected $fillable = [
        'nama',
        'nik',
        'no_hp',
        'tanggal_lahir',
        'nama_suami',
        'hamil_ke',
        'tinggi_badan',
        'usia_kehamilan',
        'alamat',
        'tanggal_posyandu',
        'berat_badan',
        'lingkar_lengan_atas',
        'tekanan_darah',
        'tablet_tambah_darah',
        'bumil_kek', // <-- PERHATIKAN INI: Di Blade Anda namanya 'bumil_kek'
        'kelas_ibu',
        'edukasi',
        'rujuk',
        'skrining_tb'
    ];
}