<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBalita extends Model
{
    // Menggunakan guarded kosong berarti mengizinkan SEMUA kolom disimpan secara massal
    protected $guarded = [];

    // Pastikan nama tabelnya sudah sesuai dengan di database kamu
    protected $table = 'data_balita';
}