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

    return view('masyarakat.index', compact(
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
    $masyarakat = DB::table('warga')
        ->leftJoin('pemeriksaan', 'warga.nik', '=', 'pemeriksaan.nik')
        ->select(
            'warga.*',
            DB::raw("
                CASE
                    WHEN pemeriksaan.role = 'balita' THEN 'Balita'
                    WHEN pemeriksaan.role = 'remaja' THEN 'Remaja'
                    WHEN pemeriksaan.role = 'lansia' THEN 'Lansia'
                    WHEN pemeriksaan.role = 'ibuhamil' THEN 'Ibu Hamil'
                    WHEN pemeriksaan.role = 'dewasa' THEN 'Dewasa'
                    ELSE 'Tidak Diketahui'
                END as kategori
            ")
        )
        ->get();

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

 public function detail($nik)
{
    session(['asal_halaman' => 'tumbuh_kembang']);
    $data = DB::table('warga')
        ->leftJoin('pemeriksaan', 'warga.nik', '=', 'pemeriksaan.nik')
        ->select(
            'warga.*',
            'pemeriksaan.role'
        )
        ->where('warga.nik', $nik)
        ->first();

    if (!$data) {
        return back()->with('error', 'Data tidak ditemukan');
    }

    switch ($data->role) {

        case 'balita':
            return redirect()->route('balita.detail', ['nik' => $nik,'from' => request('from')]);

        case 'remaja':
            return redirect()->route('remaja.detail', ['nik' => $nik,'from' => 'tumbuh_kembang']);

        case 'lansia':
            $pemeriksaan = DB::table('pemeriksaan')
                ->where('nik', $nik)
                ->where('role', 'lansia')
                ->orderBy('tanggal_posyandu', 'desc')
                ->first();
            if ($pemeriksaan) {
                return redirect()->route('lansia.detail', ['id' => $pemeriksaan->id, 'from' => request('from')]);
            }
            return back()->with('error', 'Data pemeriksaan Lansia tidak ditemukan');

        case 'ibuhamil':
            $pemeriksaan = DB::table('pemeriksaan')
                ->where('nik', $nik)
                ->where('role', 'ibuhamil')
                ->orderBy('tanggal_posyandu', 'desc')
                ->first();
            if ($pemeriksaan) {
                return redirect()->route('ibuhamil.detail', ['id' => $pemeriksaan->id, 'from' => request('from')]);
            }
            return back()->with('error', 'Data pemeriksaan Ibu Hamil tidak ditemukan');

        case 'dewasa':
            return redirect()->route('dewasa.detail', ['nik' => $nik, 'from' => request('from')]);

        default:
            return back()->with('error', 'Kategori tidak ditemukan');
    }
}
    public function mpasi() {
    return view('masyarakat.mpasi'); 
}
public function mpasiDetail($slug)
{
    // Nanti bisa tambahkan logika ambil data dari database berdasarkan $slug
    return view('masyarakat.mpasi-detail', compact('slug'));
}
public function artikel()
{
    return view('masyarakat.artikel');
}

public function artikelDetail($slug)
{
    return view('masyarakat.artikel-detail', compact('slug'));
}
}