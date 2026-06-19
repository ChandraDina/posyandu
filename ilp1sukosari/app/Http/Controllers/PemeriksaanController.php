<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    public function index()
    {
        return view('pemeriksaan.index'); 
    }

    public function cari(Request $request)
    {
        $nama = $request->nama;
        $kategori = $request->kategori;

        return "Mencari data untuk: " . $nama . " di kategori: " . $kategori;
    }
}