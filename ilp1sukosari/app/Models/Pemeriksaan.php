<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaan';

    protected $guarded = [];

    public $timestamps = false;

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'nik', 'nik');
    }
}