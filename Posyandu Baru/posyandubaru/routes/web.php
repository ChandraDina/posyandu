<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/kader', [DashboardController::class, 'kader'])->name('kader');
Route::get('/balita', [DashboardController::class, 'balita'])->name('balita');
Route::get('/remaja', [DashboardController::class, 'remaja'])->name('remaja');
Route::get('/ibu-hamil', [DashboardController::class, 'ibu_hamil'])->name('ibu_hamil');
Route::get('/lansia', [DashboardController::class, 'lansia'])->name('lansia');
Route::get('/laporan', [DashboardController::class, 'laporan'])->name('laporan');
    return view('welcome');
});
