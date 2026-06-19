<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\IbuHamilController;
use App\Http\Controllers\LansiaController; 
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\RemajaController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\AkunWargaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PanduanGiziController;
use App\Http\Controllers\DewasaController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\TipsGiziController;
// --- 1. HALAMAN PUBLIK ---
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest');
Route::post('/login-proses', [AuthController::class, 'loginProses'])->name('login.proses');
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

// --- 2. HALAMAN TERPROTEKSI (WAJIB LOGIN) ---
Route::middleware(['auth'])->group(function () {
    
    // Dashboard & Profil Utama
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil/edit', [AuthController::class, 'editProfil'])->name('profil.edit');
    Route::post('/profil/update', [AuthController::class, 'updateProfil'])->name('profil.update');

    // --- KHUSUS ROLE MASYARAKAT / WARGA ---
    // Rute Statis (Tanpa Parameter) harus di atas
    Route::get('/layanan-kesehatan', [MasyarakatController::class, 'layananKesehatan'])->name('layanan.index');
    Route::get('/masyarakat', [MasyarakatController::class, 'index'])->name('masyarakat.index');
    Route::get('/dashboard-masyarakat', function () {return view('masyarakat.dashboard');});
    Route::get('/masyarakat/tumbuh-kembang', [MasyarakatController::class, 'tumbuhKembang'])->name('tumbuh_kembang.index');
    Route::get('/riwayat-kesehatan', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/detail-masyarakat/{nik}', [MasyarakatController::class, 'detail']) ->name('detail_masyarakat');
    Route::get('/masyarakat/edit/{id}', [MasyarakatController::class, 'edit'])->name('edit_masyarakat');
    Route::get('/mpasi', [MasyarakatController::class, 'mpasi'])->name('mpasi.index');
    Route::get('/mpasi/{slug}', [MasyarakatController::class, 'mpasiDetail'])->name('mpasi.detail');
    // Daftar Artikel
Route::get('/artikel', [MasyarakatController::class, 'artikel'])->name('artikel.index');

// Detail Artikel
Route::get('/artikel/{slug}', [MasyarakatController::class, 'artikelDetail'])->name('artikel.detail');
    Route::get('/tips-gizi', [TipsGiziController::class, 'index'])->name('tips.gizi');
    Route::post('/logout', function () { Auth::logout();return redirect('/login');})->name('logout');

    // --- KHUSUS ROLE KADER / ADMIN ---
    Route::get('/kelola-akun', [AuthController::class, 'admin'])->name('kelola.akun');
    Route::post('/kelola-akun/store', [AuthController::class, 'store'])->name('kelola.akun.store');

    Route::get('/akun-warga', [AkunWargaController::class, 'index'])->name('akun-warga.index');
    Route::get('/akun-warga/create', [AkunWargaController::class, 'create'])->name('akun-warga.create');
    Route::post('/akun-warga', [AkunWargaController::class, 'store'])->name('akun-warga.store');
    Route::delete('/akun-warga/{id}', [AkunWargaController::class, 'destroy'])->name('akun-warga.destroy');

    // Data Kesehatan (Kader)
    Route::get('/balita', [BalitaController::class, 'index'])->name('balita');
    Route::get('/balita/{nik}/detail', [BalitaController::class, 'detail'])->name('balita.detail');
   Route::get('/balita/create-riwayat/{nik}', [BalitaController::class, 'createRiwayat']) ->name('balita.createRiwayat');
   Route::post('/balita/store-riwayat', [BalitaController::class, 'storeRiwayat'])->name('balita.storeRiwayat');
    Route::get('/balita/create', [BalitaController::class, 'create'])->name('balita.create');
Route::post('/balita/store', [BalitaController::class, 'store'])->name('balita.store');
    Route::put('/balita/update/{id}', [BalitaController::class, 'update'])->name('balita.update');
   Route::delete('/balita/delete/{nik}',
    [BalitaController::class, 'destroy'])
    ->name('balita.destroy');

    // BENAR: Memanggil method 'index' yang bertugas menarik data dari database
    Route::get('/remaja', [RemajaController::class, 'index'])->name('remaja');
    Route::get('/remaja/{nik}/detail', [RemajaController::class, 'detail'])->name('remaja.detail');
    Route::get('/remaja/{nik}/tambah-riwayat', [RemajaController::class, 'createRiwayat'])->name('remaja.createRiwayat');
    Route::post('/remaja/store', [RemajaController::class, 'store'])->name('remaja.store');
    Route::post('/remaja/store-bulanan', [RemajaController::class, 'storeBulanan']) ->name('remaja.storeBulanan');
    Route::put('/remaja/{id}', [RemajaController::class, 'update'])->name('remaja.update');
    Route::delete('/remaja/delete/{id}', [RemajaController::class, 'destroy'])->name('remaja.destroy');

    Route::get('/ibuhamil', [IbuHamilController::class, 'index'])->name('ibuhamil');
    Route::get('/ibuhamil/detail/{id}', [IbuHamilController::class, 'detail'])->name('ibuhamil.detail');
    Route::post('/ibuhamil/store', [IbuHamilController::class, 'store'])->name('ibuhamil.store');
    Route::put('/ibuhamil/{id}', [IbuHamilController::class, 'update'])->name('ibuhamil.update');
    Route::delete('/ibuhamil/{id}', [IbuHamilController::class, 'destroy'])->name('ibuhamil.destroy');

    Route::get('/lansia', [LansiaController::class, 'index'])->name('lansia');
    Route::get('/lansia/detail/{id}', [LansiaController::class, 'detail'])->name('lansia.detail');
    Route::post('/lansia', [LansiaController::class, 'store'])->name('lansia.store');
    Route::post('/lansia/store-bulanan', [LansiaController::class, 'storeBulanan'])->name('lansia.storeBulanan');
    Route::get('/lansia/{nik}/tambah-riwayat', [LansiaController::class, 'createRiwayat'])->name('lansia.tambahRiwayat');
    Route::put('/lansia/{id}', [LansiaController::class, 'update'])->name('lansia.update');
    Route::delete('/lansia/{id}', [LansiaController::class, 'destroy'])->name('lansia.destroy');
    Route::get('/lansia/{nik}', [LansiaController::class, 'show'])->name('lansia.show');

    // Laporan & Pemeriksaan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'exportPdf'])->name('laporan.export');
    Route::get('/pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
    Route::get('/pemeriksaan/cari', [PemeriksaanController::class, 'cari'])->name('pemeriksaan.cari');

    // Informasi Edukasi
    Route::get('/vitamin-nutrisi', function () { return view('vitamin.index'); })->name('vitamin.index');
    Route::get('/layanan/imunisasi', function () { return view('imunisasi.index'); })->name('imunisasi.index');

    // --- PERBAIKAN RUTE PANDUAN GIZI ---
    Route::get('/panduan/balita', [PanduanGiziController::class, 'balita'])->name('panduan.balita');
    Route::get('/panduan/bumil', [PanduanGiziController::class, 'bumil'])->name('panduan.ibu-hamil');
    Route::get('/panduan/lansia', [PanduanGiziController::class, 'lansia'])->name('panduan.lansia');
    Route::get('/panduan/remaja', [PanduanGiziController::class, 'remaja'])->name('panduan.remaja');

    Route::get('/dewasa', [DewasaController::class, 'index'])->name('dewasa');
Route::get('/dewasa/{nik}/detail', [DewasaController::class, 'detail'])->name('dewasa.detail');
Route::get('/dewasa/{nik}/tambah-riwayat', [DewasaController::class, 'createRiwayat'])->name('dewasa.createRiwayat');
// BENAR: Mengarah ke store
Route::post('/dewasa/store', [DewasaController::class, 'store'])->name('dewasa.store');
Route::post('/dewasa/store-bulanan', [DewasaController::class, 'storeBulanan'])->name('dewasa.storeBulanan');
Route::put('/dewasa/{id}', [DewasaController::class, 'update'])->name('dewasa.update');
Route::delete('/dewasa/delete/{id}', [DewasaController::class, 'destroy'])->name('dewasa.destroy');
});