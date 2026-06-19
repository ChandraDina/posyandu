<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $table = 'warga';

    protected $guarded = [];

    public $timestamps = false;

    protected $primaryKey = 'nik'; // Beritahu Laravel kalau kuncinya adalah NIK, bukan ID
    public $incrementing = false;
}