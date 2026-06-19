<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemeriksaan;

class DewasaController extends Controller
{
public function index()
{
    $dewasa = Pemeriksaan::where('role', 'dewasa')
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
        $request->validate([
            'nama' => 'required',
            'nik' => 'required',
        ]);

        Pemeriksaan::create([
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_perut' => $request->lingkar_perut,
            'tekanan_darah' => $request->tekanan_darah,
            'skrining_tb' => $request->skrining_tb,
            'tbc' => $request->tbc,
            'riwayat_keluarga' => $request->riwayat_keluarga,
            'catatan_layanan' => $request->catatan_layanan,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambahkan');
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
        Pemeriksaan::create([
            'nama' => $dataLama->nama,
            'nik' => $dataLama->nik,
            'tanggal_lahir' => $dataLama->tanggal_lahir,
            'jenis_kelamin' => $dataLama->jenis_kelamin,
            'nama_orangtua' => $dataLama->nama_orangtua,
            'alamat' => $dataLama->alamat,
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_perut' => $request->lingkar_perut,
            'tekanan_darah' => $request->tekanan_darah,
            'riwayat_keluarga' => json_encode([]),
            'catatan_layanan' => $request->catatan_layanan,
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
            'nama_orangtua' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal_posyandu' => 'nullable|date',
            'berat_badan' => 'nullable',
            'tinggi_badan' => 'nullable',
            'lingkar_perut' => 'nullable',
            'tekanan_darah' => 'nullable',
            'skrining_tb' => 'nullable|array',
            'tbc' => 'nullable|array',
            'riwayat_keluarga' => 'nullable|array',
            'catatan_layanan' => 'nullable|string',
        ]);

        $dewasa->update($request->all());

        return redirect()->route('dewasa')
            ->with('success', 'Data berhasil diperbarui!');
    }
    public function detail($nik)
    {
        $dewasa = Pemeriksaan::where('nik', $nik)
    ->where('role', 'dewasa')
    ->orderBy('tanggal_posyandu', 'desc')
    ->firstOrFail();

        $riwayat = Pemeriksaan::where('nik', $nik)
    ->where('role', 'dewasa')
    ->orderBy('tanggal_posyandu', 'desc')
    ->get();

        $rekapTahunan = \App\Models\Dewasa::selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')
            ->where('nik', $nik)
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        $rekapBulanan = \App\Models\Dewasa::selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')
            ->where('nik', $nik)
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