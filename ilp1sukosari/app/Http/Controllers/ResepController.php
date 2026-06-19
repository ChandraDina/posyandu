<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResepController extends Controller
{
    /**
     * Menampilkan halaman daftar resep MPASI.
     */
    public function mpasi()
    {
        // Data dummy untuk resep MPASI (Nanti bisa Anda ganti dengan data dari Database)
        $reseps = [
            [
                'judul' => 'Puree Alpukat Manis (6-7 Bulan)',
                'deskripsi' => 'Menu awal yang sangat lembut dan kaya akan lemak sehat untuk bayi.',
                'waktu' => '10 Menit',
                'bahan' => ['1/2 buah alpukat matang', '50ml ASI atau susu formula']
            ],
            [
                'judul' => 'Bubur Saring Daging Sapi (8-9 Bulan)',
                'deskripsi' => 'Kaya akan zat besi untuk mendukung pertumbuhan optimal sang buah hati.',
                'waktu' => '25 Menit',
                'bahan' => ['2 sdm beras putih', '30g daging sapi giling', '1 lembar daun salam', 'Air secukupnya']
            ],
            [
                'judul' => 'Nasi Tim Ayam Cincang (10-12 Bulan)',
                'deskripsi' => 'Tekstur yang lebih padat untuk melatih kemampuan mengunyah anak.',
                'waktu' => '30 Menit',
                'bahan' => ['3 sdm nasi putih', '40g dada ayam cincang', 'Wortel parut secukupnya', 'Kaldu ayam alami']
            ]
        ];

        // Mengirim data resep ke file view: resources/views/masyarakat/resep/mpasi.blade.php
        return view('masyarakat.resep.mpasi', compact('reseps'));
    }
}