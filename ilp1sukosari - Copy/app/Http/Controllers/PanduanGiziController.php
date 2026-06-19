<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PanduanGiziController extends Controller
{
    // Halaman Panduan Gizi Balita
    public function balita() 
    {
        return view('masyarakat.panduan.balita');
    }

    // Nama fungsi diubah menjadi 'bumil' agar sesuai dengan Route::get(..., 'bumil')
    public function bumil() 
    {
        return view('masyarakat.panduan.ibu-hamil');
    }
    
    // Halaman Panduan Gizi Lansia
    public function lansia() 
    {
        return view('masyarakat.panduan.lansia');
    }

    // Halaman Panduan Gizi Remaja
    public function remaja() 
    {
        return view('masyarakat.panduan.remaja');
    }

    // Menambahkan fungsi giziUmum agar rute 'panduan.gizi-umum' tidak error
   
}