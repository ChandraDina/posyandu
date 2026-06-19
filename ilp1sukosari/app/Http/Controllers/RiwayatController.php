<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiwayatController extends Controller
{
   public function index() {
    // ... kode proteksi session ...
    return view('riwayat.index'); 
}
}