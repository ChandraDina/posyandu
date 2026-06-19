<?php

namespace App\Http\Controllers;

use App\Models\Warga; 
use App\Models\Pemeriksaan; 
use Illuminate\Http\Request;

class IbuHamilController extends Controller
{
    // ==========================================
    // 1. MENAMPILKAN HALAMAN UTAMA (INDEX)
    // ==========================================
    public function index()
    {
        // 🌟 DIUBAH: Menggunakan $ibuhamil (huruf kecil semua) agar sinkron dengan compact
        $ibuhamil = Pemeriksaan::where('role', 'ibuhamil') 
            ->join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
            ->select('pemeriksaan.*', 'warga.nama', 'warga.nama_suami', 'warga.nik', 'warga.alamat', 'warga.no_hp', 'warga.tanggal_lahir')
            ->get();

        return view('auth.ibuhamil', compact('ibuhamil'));
    }

    // ==========================================
    // 2. MENYIMPAN DATA BARU (STORE)
    // ==========================================
    public function store(Request $request)
    {
        // 1. Simpan atau update data identitas dasar ke tabel 'warga'
        $warga = Warga::updateOrCreate(
            ['nik' => $request->nik],
            [
                'nama'          => $request->nama,
                'nama_suami'    => $request->nama_suami,
                'no_hp'         => $request->no_hp,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat'        => $request->alamat,
            ]
        );

        // 2. Simpan data medis spesifik ke tabel 'pemeriksaan'
        Pemeriksaan::create([
            'nik'                 => $warga->nik, 
            'role'                => 'ibuhamil',
            'hamil_ke'            => $request->hamil_ke,
            'tinggi_badan'        => $request->tinggi_badan,
            'usia_kehamilan'      => $request->usia_kehamilan,
            'tanggal_posyandu'    => $request->tanggal_posyandu,
            'berat_badan'         => $request->berat_badan,
            'lingkar_lengan_atas' => $request->lingkar_lengan_atas,
            'tekanan_darah'       => $request->tekanan_darah,
            'tablet_tambah_darah' => $request->tablet_tambah_darah,
            'bumil_kek'           => $request->bumil_kek,
            'skrining_tb'         => $request->has('skrining_tb') ? json_encode($request->skrining_tb) : null,
        ]);

        return redirect()->back()->with('success', 'Data Ibu Hamil berhasil disimpan ke sistem!');
    }

    // ==========================================
    // 3. MEMPERBARUI DATA (UPDATE)
    // ==========================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nama_suami' => 'required',
            'nik' => 'required',
            'no_hp' => 'required',
            'tanggal_posyandu' => 'required|date',
            'tanggal_lahir' => 'required|date',
            'berat_badan' => 'required',
            'lingkar_lengan_atas' => 'required',
            'tekanan_darah' => 'required',
            'tablet_tambah_darah' => 'required',
            'bumil_kek' => 'required',
        ]);

        $pemeriksaan = Pemeriksaan::findOrFail($id);

        // 1. Update data Identitas di tabel Warga (nama_suami di-update di sini)
        $warga = Warga::findOrFail($pemeriksaan->nik);
        $warga->update([
            'nama'          => $request->nama,
            'nama_suami'    => $request->nama_suami, // 🌟 DIPINDAHKAN: Menyesuaikan struktur tabel warga
            'nik'           => $request->nik,
            'no_hp'         => $request->no_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
        ]);

        // 2. Update data Medis di tabel Pemeriksaan
        $pemeriksaan->update([
            'nik'                 => $request->nik,
            'role'                => 'ibuhamil',
            'hamil_ke'            => $request->hamil_ke,
            'tinggi_badan'        => $request->tinggi_badan,
            'usia_kehamilan'      => $request->usia_kehamilan,
            'tanggal_posyandu'    => $request->tanggal_posyandu,
            'berat_badan'         => $request->berat_badan,
            'lingkar_lengan_atas' => $request->lingkar_lengan_atas,
            'tekanan_darah'       => $request->tekanan_darah,
            'tablet_tambah_darah' => $request->tablet_tambah_darah,
            'bumil_kek'           => $request->bumil_kek,
            'skrining_tb'         => $request->has('skrining_tb') ? json_encode($request->skrining_tb) : null,
        ]);

        return redirect()->back()->with('success', 'Data Ibu Hamil berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ibu = Pemeriksaan::findOrFail($id);
        $ibu->delete(); 

        return redirect()->back()->with('success', 'Data Ibu Hamil berhasil dihapus!');
    }

    public function detail($id)
    {
        $ibu = Pemeriksaan::join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
            ->select('pemeriksaan.*', 'warga.nama', 'warga.nama_suami', 'warga.nik', 'warga.alamat', 'warga.no_hp', 'warga.tanggal_lahir')
            ->findOrFail($id);

        $riwayat = Pemeriksaan::where('nik', $ibu->nik)
            ->where('role', 'ibuhamil')
            ->orderBy('tanggal_posyandu', 'desc')
            ->get();

        $rekapBulanan = Pemeriksaan::where('nik', $ibu->nik)
            ->where('role', 'ibuhamil')
            ->selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        $rekapTahunan = Pemeriksaan::where('nik', $ibu->nik)
            ->where('role', 'ibuhamil')
            ->selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        $grafikIMT = $riwayat->map(function ($item) {
            $tinggiMeter = ($item->tinggi_badan ?? 0) / 100;
            $berat = $item->berat_badan ?? 0;
            $imt = 0;
            if ($tinggiMeter > 0) {
                $imt = round($berat / ($tinggiMeter * $tinggiMeter), 1);
            }
            return [
                'tanggal' => $item->tanggal_posyandu,
                'imt' => $imt
            ];
        });

        // 🌟 DIUBAH: Jika file detail berada di dalam resources/views/ibuhamil/detail.blade.php tetap gunakan ini.
        // Tapi kalau file detail kamu dipindah ke folder auth, ganti menjadi 'auth.detail'
        return view('ibuhamil.detail', compact('ibu', 'riwayat', 'rekapBulanan', 'rekapTahunan', 'grafikIMT'));
    }
}