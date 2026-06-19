<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
    use HasFactory;

    // Hubungkan model ke tabel 'masyarakat' yang manual dibuat di phpMyAdmin
    protected $table = 'masyarakat';

    // Daftarkan kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama',
        'nik',
        'kategori',
        'tanggal_lahir', // <-- Sudah diperbaiki dari 'tanggla_lahir'
        'tanggal_posyandu',
        'alamat'
    ];
}