<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lansia extends Model
{
    use HasFactory;

    // 🌟 Mengarahkan model ini agar membaca tabel 'pemeriksaan', bukan 'lansias'
    protected $table = 'pemeriksaan'; 

    // 🌟 Membebaskan semua kolom (termasuk fillable milikmu) agar bisa disimpan ke database
    protected $guarded = [];
}