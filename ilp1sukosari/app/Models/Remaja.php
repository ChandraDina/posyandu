<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Remaja extends Model
{
    protected $table = 'remaja'; // Sesuai gambar 2
    protected $primaryKey = 'id';
    public $timestamps = true;
 protected $fillable = [
    'tanggal_posyandu',
    'nama',
    'nik',
    'jenis_kelamin',
    'tanggal_lahir',
    'alamat',
    'nama_orangtua',
    'berat_badan',
    'tinggi_badan',
    'lingkar_perut',
    'tekanan_darah',
    'catatan_layanan',
    'skrining_tb',
    'riwayat_keluarga'
];

    protected $casts = [
        'skrining' => 'array',
        'riwayat_keluarga' => 'array',
    ];
}