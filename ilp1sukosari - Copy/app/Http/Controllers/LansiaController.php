<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LansiaController extends Controller
{
    // ==========================================
    // 1. MENAMPILKAN HALAMAN UTAMA (INDEX)
    // ==========================================
    public function index()
    {
        $lansias = Pemeriksaan::where('pemeriksaan.role', 'lansia') 
            ->join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
            ->select(
                'pemeriksaan.*', 
                'warga.nama', 
                'warga.jenis_kelamin', 
                'warga.alamat'
            )
            ->get();

        return view('auth.lansia', compact('lansias')); 
    }

   public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required',
            'nik'           => 'required|string|size:16',
            'tanggal_lahir' => 'required|date',
        ]);

        $statusFinal = null;
        if ($request->has('status_nikah') && !is_null($request->status_nikah)) {
            $statusInput = strtolower(trim($request->status_nikah));
            if ($statusInput === 'ya' || $statusInput === 'y' || $statusInput === 'menikah') {
                $statusFinal = 'menikah';
            } elseif ($statusInput === 'tidak' || $statusInput === 't' || $statusInput === 'belum menikah') {
                $statusFinal = 'belum menikah';
            } else {
                $statusFinal = $statusInput;
            }
        }

        // 1. Simpan/Update Identitas ke tabel Warga
        $warga = Warga::updateOrCreate(
            ['nik' => $request->nik],
            [
                'nama'          => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp ?? '-',
                'nama_orangtua' => $request->nama_orangtua ?? '-',
                'status_nikah'  => $statusFinal,
            ]
        );

        // 2. Simpan Data Medis ke tabel pemeriksaan (Bypass lingkar_perut dulu menjadi null/0)
        Pemeriksaan::create([
            'nik'              => $warga->nik,
            'role'             => 'lansia',
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan'      => $request->berat_badan,
            'tinggi_badan'     => $request->tinggi_badan,
            'lingkar_perut'    => null, // 🌟 BYPASS DARURAT: Set null atau 0 agar MySQL tidak protes tipe data
            'tekanan_darah'    => $request->tekanan_darah,
        ]);

        return redirect()->route('lansia')->with('success', 'Data Lansia berhasil disimpan!');
    }

   public function storeBulanan(Request $request)
    {
        $request->validate([
            'nik'              => 'required',
            'tanggal_posyandu' => 'required'
        ]);

        $dataLansia = Pemeriksaan::where('pemeriksaan.nik', $request->nik)
            ->join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
            ->select('pemeriksaan.*', 'warga.status_nikah')
            ->firstOrFail();

        Pemeriksaan::create([
            'nik'              => $request->nik,
            'role'             => 'lansia',
            'status_nikah'     => $dataLansia->status_nikah,
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan'      => $request->berat_badan,
            'tinggi_badan'     => $request->tinggi_badan,
            'lingkar_perut'    => null, // 🌟 BYPASS DARURAT
            'tekanan_darah'    => $request->tekanan_darah,
        ]);

        return redirect()->route('lansia')->with('success', 'Riwayat berhasil ditambahkan');
    }
   
    public function update(Request $request, $id)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);

        $request->validate([
            'nama'          => 'required',
            'nik'           => 'required|unique:warga,nik,' . $pemeriksaan->nik . ',nik',
            'tanggal_lahir' => 'required|date',
        ]);

        $statusFinal = $pemeriksaan->status_nikah;
        if ($request->has('status_nikah')) {
            $statusInput = strtolower(trim($request->status_nikah));
            if ($statusInput === 'ya' || $statusInput === 'y' || $statusInput === 'menikah') {
                $statusFinal = 'menikah';
            } elseif ($statusInput === 'tidak' || $statusInput === 't' || $statusInput === 'belum menikah') {
                $statusFinal = 'belum menikah';
            } else {
                $statusFinal = $statusInput;
            }
        }

        $warga = Warga::where('nik', $pemeriksaan->nik)->firstOrFail();
        $warga->update([
            'nama'          => $request->nama,
            'nik'           => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
        ]);

        $pemeriksaan->update([
            'nik'              => $request->nik,
            'status_nikah'     => $statusFinal,
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan'      => $request->berat_badan,
            'tinggi_badan'     => $request->tinggi_badan,
            'lingkar_perut'    => $request->lingkar_perut,
            'tekanan_darah'    => $request->tekanan_darah,
        ]); // KOLOM 'edukasi' DIHAPUS

        return redirect()->route('lansia')->with('success', 'Data berhasil diperbarui!');
    }

    // ==========================================
    // 5. MENGHAPUS DATA
    // ==========================================
    public function destroy($id)
    {
        $lansia = Pemeriksaan::where('id', $id)->where('role', 'lansia')->firstOrFail();
        $lansia->delete();
        return redirect()->back()->with('success', 'Data riwayat Lansia berhasil dihapus!');
    }

    // ==========================================
    // 6. DETAIL & GRAFIK LANSIA
    // ==========================================
    public function detail($id)
    {
        $lansia = Pemeriksaan::join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
            ->select('pemeriksaan.*', 'warga.nama', 'warga.jenis_kelamin', 'warga.alamat', 'warga.tanggal_lahir')
            ->findOrFail($id);

        $riwayat = Pemeriksaan::where('nik', $lansia->nik)->where('role', 'lansia')->orderBy('tanggal_posyandu', 'asc')->get();
        $perTahun = Pemeriksaan::selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')->where('nik', $lansia->nik)->where('role', 'lansia')->groupBy('tahun')->get();
        $perBulan = Pemeriksaan::selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')->where('nik', $lansia->nik)->where('role', 'lansia')->groupBy('tahun', 'bulan')->get();
        
        $grafikIMT = $riwayat->map(function ($item) {
            $imt = 0;
            if ($item->tinggi_badan && $item->berat_badan) {
                $tinggiMeter = $item->tinggi_badan / 100;
                if ($tinggiMeter > 0) {
                    $imt = $item->berat_badan / ($tinggiMeter * $tinggiMeter);
                }
            }
            return [
                'tanggal' => Carbon::parse($item->tanggal_posyandu)->format('d/m/Y'),
                'imt'     => round($imt, 1)
            ];
        });

        return view('lansia.detail', [
            'lansia'       => $lansia,
            'riwayat'      => $riwayat,
            'perTahun'     => $perTahun,
            'rekapBulanan' => $perBulan,
            'grafikIMT'    => $grafikIMT
        ]);
    }

    public function createBulanan($nik) { $lansia = Pemeriksaan::where('nik', $nik)->firstOrFail(); return view('lansia.tambah-riwayat', compact('lansia')); }
    public function createRiwayat($nik) { $lansia = Pemeriksaan::where('nik', $nik)->firstOrFail(); return view('lansia.tambah-riwayat', compact('lansia')); }
}