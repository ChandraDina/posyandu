<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
    {
        // Mengarah ke file resources/views/masyarakat/artikel/index.blade.php
        return view('masyarakat.artikel.index'); 
    }
}