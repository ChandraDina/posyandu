<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'data_balita';

    // Kolom yang boleh diisi (WAJIB ADA SEMUA)
    protected $fillable = [
        'tgl_posyandu',
        'nama_balita',
        'nik',
        'no_hp',
        'jenis_kelamin',
        'tgl_lahir',
        'pb_lahir',
        'bb_lahir',
        'nama_orangtua',
        'alamat',
        'berat_badan',
        'panjang_badan',
        'lingkar_kepala',
        'lingkar_lengan',
        'gejala_sakit',
        'rujukan',
        'skrining_tbc',
        'asi_eksklusif',
        'mp_asi',
        'layanan_tambahan'
    ];
}