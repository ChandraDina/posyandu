<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;
use App\Models\Pemeriksaan;

class RemajaController extends Controller
{
    public function index()
{
    $remaja = DB::table('pemeriksaan')
        ->join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
        ->where('pemeriksaan.role', 'remaja')
        ->select(
            'pemeriksaan.*',
            'warga.nama',
            'warga.alamat',
            'warga.jenis_kelamin',
            'warga.nama_orangtua'
        )
        ->orderBy('pemeriksaan.tanggal_posyandu', 'desc')
        ->get();

    return view('remaja', compact('remaja'));
}

    public function storeRemaja(Request $request)
    {
        $request->validate([
            'nik'              => 'required',
            'tanggal_posyandu' => 'required|date',
            'berat_badan'      => 'required|numeric',
            'tinggi_badan'     => 'required|numeric',
        ]);

        // 1. Cari data remaja di tabel warga berdasarkan NIK
        $remajaInduk = Warga::where('nik', $request->nik)->firstOrFail();

        // 2. Simpan ke tabel pemeriksaan dengan role 'remaja'
        Pemeriksaan::create([
            'role'             => 'remaja', 
            'nik'              => $remajaInduk->nik,
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan'      => $request->berat_badan,
            'tinggi_badan'     => $request->tinggi_badan,
            'umur'             => $request->umur ?? 0,
        ]);

        return redirect()->route('remaja.detail', $request->nik)
                         ->with('success', 'Riwayat pemeriksaan remaja berhasil ditambahkan!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required',
            'tanggal_posyandu' => $request->has('tgl_posyandu') ? 'nullable' : 'required|date', 
            'tgl_posyandu' => $request->has('tanggal_posyandu') ? 'nullable' : 'required|date', 
        ]);

        $riwayatKeluarga = $request->riwayat_keluarga;
        if (is_array($riwayatKeluarga)) {
            $riwayatKeluarga = implode(', ', $riwayatKeluarga);
        }

        // DIGANTI KE Pemeriksaan::create dan ditambah 'role' => 'remaja'
        Pemeriksaan::create([
            'role' => 'remaja',
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tanggal_lahir' => $request->tanggal_lahir ?? $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_orangtua' => $request->nama_orangtua,
            'alamat' => $request->alamat,

            'tanggal_posyandu' => $request->tanggal_posyandu ?? $request->tgl_posyandu ?? now()->format('Y-m-d'),
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_perut' => $request->lingkar_perut,
            'tekanan_darah' => $request->tekanan_darah,

            'skrining_tb' => is_array($request->tbc) ? json_encode($request->tbc) : ($request->skrining_tb ?? 'Tidak'), 
            'skrining_masalah_kesehatan' => is_array($request->skrining) ? json_encode($request->skrining) : ($request->skrining_masalah_kesehatan ?? 'Tidak'),
            'riwayat_keluarga' => $riwayatKeluarga,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambahkan');
    }

    public function storeBulanan(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'tanggal_posyandu' => $request->has('tgl_posyandu') ? 'nullable' : 'required|date',
            'tgl_posyandu' => $request->has('tanggal_posyandu') ? 'nullable' : 'required|date',
        ]);

        $lama = Pemeriksaan::where('role', 'remaja')->where('nik', $request->nik)->firstOrFail();

        Pemeriksaan::create([
            'role' => 'remaja',
            'nama' => $lama->nama,
            'nik' => $lama->nik,
            'tanggal_lahir' => $lama->tanggal_lahir, 
            'jenis_kelamin' => $lama->jenis_kelamin,
            'nama_orangtua' => $lama->nama_orangtua,
            'alamat' => $lama->alamat,

            'tanggal_posyandu' => $request->tanggal_posyandu ?? $request->tgl_posyandu ?? now()->format('Y-m-d'),
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_perut' => $request->lingkar_perut,
            'tekanan_darah' => $request->tekanan_darah,

            'skrining_tb' => null,
            'riwayat_keluarga' => null,
            'skrining_masalah_kesehatan' => null,
        ]);

        return redirect()
            ->route('remaja.detail', $request->nik)
            ->with('success', 'Riwayat pemeriksaan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $remaja = Pemeriksaan::findOrFail($id);

        if($request->has('tgl_posyandu')) $request->merge(['tanggal_posyandu' => $request->tgl_posyandu]);
        if($request->has('tgl_lahir')) $request->merge(['tanggal_lahir' => $request->tgl_lahir]);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_orangtua' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal_posyandu' => 'nullable|date',
            'berat_badan' => 'nullable',
            'tinggi_badan' => 'nullable',
            'lingkar_perut' => 'nullable',
            'tekanan_darah' => 'nullable',
        ]);

        $data = $request->all();
        if (isset($data['riwayat_keluarga']) && is_array($data['riwayat_keluarga'])) {
            $data['riwayat_keluarga'] = implode(', ', $data['riwayat_keluarga']);
        }

        $remaja->update($data);

        return redirect()->route('remaja') 
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function detail($nik)
    {
        $remaja = \App\Models\Warga::where('nik', $nik)->firstOrFail();

        $riwayatPemeriksaan = \App\Models\Pemeriksaan::where('nik', $nik)
                                                     ->where('role', 'remaja')
                                                     ->get();

        // DIGANTI KE Pemeriksaan:: dan disesuaikan filternya
        $rekapTahunan = \App\Models\Pemeriksaan::selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')
            ->where('nik', $nik)
            ->where('role', 'remaja')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        $rekapBulanan = \App\Models\Pemeriksaan::selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')
            ->where('nik', $nik)
            ->where('role', 'remaja')
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        // Ditukar dari $riwayat menjadi $riwayatPemeriksaan agar sinkron
        $grafikIMT = $riwayatPemeriksaan->map(function ($item) {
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

        return view('remaja.detail', compact(
            'remaja',
            'riwayatPemeriksaan', // disamakan variabelnya dengan view
            'rekapTahunan',
            'rekapBulanan',
            'grafikIMT'
        ));
    }

    public function createRiwayat($nik)
    {
        // DIGANTI KE Warga:: karena mengambil data induk
        $remaja = \App\Models\Warga::where('nik', $nik)->firstOrFail();
        return view('remaja.tambah-riwayat', compact('remaja'));
    }

    public function destroy($id)
    {
        // DIGANTI KE Pemeriksaan:: karena yang dihapus data riwayat periksa
        $remaja = Pemeriksaan::findOrFail($id);
        $remaja->delete();

        return redirect()->route('remaja')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function show($nik) 
    {
        // DIGANTI KE Pemeriksaan::
        $riwayatPemeriksaan = Pemeriksaan::where('nik', $nik)->where('role', 'remaja')->orderBy('tanggal_posyandu', 'desc')->get();
        $remaja = \App\Models\Warga::where('nik', $nik)->first(); 

        return view('remaja.detail', compact('remaja', 'riwayatPemeriksaan'));
    }
}