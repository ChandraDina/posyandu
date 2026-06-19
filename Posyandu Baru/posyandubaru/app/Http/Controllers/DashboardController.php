<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index() { return view('dashboard'); }
    public function kader() { return view('kader'); }
    public function balita() { return view('balita'); }
    public function remaja() { return view('remaja'); }
    public function ibu_hamil() { return view('ibu_hamil'); }
    public function lansia() { return view('lansia'); }
    public function laporan() { return view('laporan'); }
}

