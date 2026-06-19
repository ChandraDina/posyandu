<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TipsGiziController extends Controller
{
    /**
     * Menampilkan halaman tips gizi masyarakat.
     */
    public function index()
    {
        // Menyediakan data tips gizi sederhana
        $tips = [
            [
                'kategori' => 'Ibu Hamil',
                'konten' => 'Konsumsi makanan kaya asam folat seperti bayam dan alpukat demi perkembangan saraf janin yang optimal.'
            ],
            [
                'kategori' => 'Balita',
                'konten' => 'Batasi konsumsi gula pada camilan anak untuk mencegah karies gigi dan menjaga nafsu makan utama.'
            ],
            [
                'kategori' => 'Lansia',
                'konten' => 'Perbanyak asupan kalsium dan vitamin D dari susu rendah lemak atau ikan untuk menjaga kepadatan tulang.'
            ]
        ];

        // Mengarah ke resources/views/masyarakat/tips/gizi.blade.php
        return view('masyarakat.tips.gizi', compact('tips'));
    }
}