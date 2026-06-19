<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pemeriksaan;

class DewasaController extends Controller
{
public function index()
{
    
    $dewasa = Pemeriksaan::with('warga')
        ->where('role', 'dewasa')
        ->orderBy('tanggal_posyandu', 'desc')
        ->get();

    return view('dewasa.index', compact('dewasa'));
}
    public function storeDewasa(Request $request)
    {
        return $this->store($request);
    }
 public function store(Request $request)
{
    $data = $request->all();

    $data['role'] = 'dewasa';

    Pemeriksaan::create($data);

    return redirect()
        ->route('dewasa')
        ->with('success', 'Data pemeriksaan berhasil disimpan!');
}
    public function storeBulanan(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'tanggal_posyandu' => 'required|date',
        ]);
        
        $cek = Pemeriksaan::where('nik', $request->nik)
            ->where('tanggal_posyandu', $request->tanggal_posyandu)
            ->first();

        if ($cek) {
            return back()->with('error', 'Data pemeriksaan pada tanggal tersebut sudah ada.');
        }
        
        $dataLama = Pemeriksaan::where('nik', $request->nik)->first();

        if (!$dataLama) {
            return back()->with('error', 'Data NIK tidak terdaftar.');
        }
        
        // PERBAIKAN: Pastikan role 'dewasa' juga ikut tersimpan di data bulanan
        Pemeriksaan::create([
            'role' => 'dewasa',
            'nama' => $dataLama->nama,
            'nik' => $dataLama->nik,
            'tanggal_lahir' => $dataLama->tanggal_lahir,
            'jenis_kelamin' => $dataLama->jenis_kelamin,
            'alamat' => $dataLama->alamat,
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_perut' => $request->lingkar_perut,
            'tekanan_darah' => $request->tekanan_darah,
        ]);
        
        return redirect()->route('dewasa.detail', $request->nik)
            ->with('success', 'Data pemeriksaan bulanan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $dewasa = Pemeriksaan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'tanggal_posyandu' => 'nullable|date',
            'berat_badan' => 'nullable',
            'tinggi_badan' => 'nullable',
            'lingkar_perut' => 'nullable',
            'tekanan_darah' => 'nullable',
        ]);

        $dewasa->update($request->all());

        return redirect()->route('dewasa')
            ->with('success', 'Data berhasil diperbarui!');
    }
    public function detail($nik)
    {
        $dewasa = Pemeriksaan::with('warga')
    ->where('nik', $nik)
    ->where('role', 'dewasa')
    ->orderBy('tanggal_posyandu', 'desc')
    ->firstOrFail();

        $riwayat = Pemeriksaan::where('nik', $nik)
    ->where('role', 'dewasa')
    ->orderBy('tanggal_posyandu', 'desc')
    ->get();

       $rekapTahunan = Pemeriksaan::selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')
    ->where('nik', $nik)
    ->where('role', 'dewasa')
    ->groupBy('tahun')
    ->orderBy('tahun', 'desc')
    ->get();

$rekapBulanan = Pemeriksaan::selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')
    ->where('nik', $nik)
    ->where('role', 'dewasa')
    ->groupBy('tahun', 'bulan')
    ->orderBy('tahun', 'desc')
    ->orderBy('bulan', 'desc')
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

        return view('dewasa.detail', compact(
            'dewasa',
            'riwayat',
            'rekapTahunan',
            'rekapBulanan',
            'grafikIMT'
        ));
    }

    public function createRiwayat($nik)
    {
        $dewasa = Pemeriksaan::where('nik', $nik)
    ->where('role', 'dewasa')
    ->firstOrFail();
        return view('dewasa.tambah-riwayat', compact('dewasa'));
    }

    public function destroy($id)
    {
        $dewasa = Pemeriksaan::findOrFail($id);
        $dewasa->delete();

        return redirect()->route('dewasa')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function show($nik) 
    {
        $riwayat = Pemeriksaan::where('nik', $nik)
    ->where('role', 'dewasa')
    ->orderBy('tanggal_posyandu', 'desc')
    ->get();
        $dewasa = $riwayat->first(); 

        return view('dewasa.detail', compact('dewasa', 'riwayat'));
    }
}