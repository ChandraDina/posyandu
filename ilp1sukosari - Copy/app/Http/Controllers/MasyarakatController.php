<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use App\Masyarakat;

class MasyarakatController extends Controller
{
   public function index()
{
    $total_balita = DB::table('pemeriksaan')
        ->where('role', 'balita')
        ->count();

    $total_remaja = DB::table('pemeriksaan')
        ->where('role', 'remaja')
        ->count();

    $total_lansia = DB::table('pemeriksaan')
        ->where('role', 'lansia')
        ->count();

    $total_dewasa = DB::table('pemeriksaan')
        ->where('role', 'dewasa')
        ->count();

    $total_bumil = DB::table('pemeriksaan')
        ->where('role', 'ibuhamil')
        ->count();

    $total_semua = DB::table('warga')->count();

    $masyarakat = DB::table('warga')->get();

    return view('masyarakat.dashboard', compact(
        'masyarakat',
        'total_semua',
        'total_balita',
        'total_remaja',
        'total_lansia',
        'total_dewasa',
        'total_bumil'
    ));
}
public function layananKesehatan()
{
    return view('masyarakat.layanan');
}
   public function tumbuhKembang()
{
    $masyarakat = DB::table('warga')->get();

    $total_balita = DB::table('pemeriksaan')
        ->where('role', 'balita')
        ->count();

    $total_remaja = DB::table('pemeriksaan')
        ->where('role', 'remaja')
        ->count();

    $total_lansia = DB::table('pemeriksaan')
        ->where('role', 'lansia')
        ->count();

    $total_dewasa = DB::table('pemeriksaan')
        ->where('role', 'dewasa')
        ->count();

    $total_bumil = DB::table('pemeriksaan')
        ->where('role', 'ibuhamil')
        ->count();

    $total_semua = DB::table('warga')->count();

    return view('masyarakat.tumbuh_kembang', compact(
        'masyarakat',
        'total_balita',
        'total_remaja',
        'total_lansia',
        'total_dewasa',
        'total_bumil',
        'total_semua'
    ));
}
   public function show($nik)
{
    $data = DB::table('warga')
        ->where('nik', $nik)
        ->first();

    if (!$data) {
        return back()->with('error', 'Data tidak ditemukan');
    }

    return view('masyarakat.show', compact('data'));
}

    public function detail($id)
    {
        // PERBAIKAN: Gunakan Model Masyarakat yang sudah dikunci ke tabel 'warga' menggunakan NIK/ID
        // Jika kueri pemeriksaan menggunakan ID integer, pastikan field-nya sesuai.
       $person = DB::table('warga')
    ->where('nik', $id)
    ->first();

        // Ambil data pemeriksaan berdasarkan id/nik masyarakat
        $data = DB::table('pemeriksaan')
            ->where('masyarakat_id', $id)
            ->orderBy('tanggal', 'asc')
            ->get();

        $tanggal = [];
        $imt = [];

        foreach ($data as $d) {
            if ($d->tinggi && $d->berat) {
                $tinggi = $d->tinggi / 100; // cm ke meter
                $nilai_imt = $d->berat / ($tinggi * $tinggi);

                $tanggal[] = date('M Y', strtotime($d->tanggal));
                $imt[] = round($nilai_imt, 1);
            }
        }

        return view('detail_masyarakat', compact('person', 'tanggal', 'imt'));
    }
    public function mpasi() {
    return view('masyarakat.mpasi'); // atau arahkan ke halaman MP-ASI Anda
}
}