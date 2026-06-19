<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemeriksaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->input('kategori', 'ibu_hamil');
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $model = $this->getKategoriModel();

$dataLaporan = $model
    ->where('role', $kategori)
    ->whereMonth('tanggal_posyandu', (int)$bulan)
    ->whereYear('tanggal_posyandu', (int)$tahun)
    ->get();

        return view('laporan.laporan', [
            'laporan' => $dataLaporan,
            'kategoriTerpilih' => $kategori,
            'bulanTerpilih' => $bulan,
            'tahunTerpilih' => $tahun
        ]);
    }

    public function exportPdf(Request $request)
    {
        $kategori = $request->input('kategori', 'ibu_hamil');
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

$model = $this->getKategoriModel();

$dataLaporan = $model
    ->where('role', $kategori)
    ->whereMonth('created_at', (int)$bulan)
    ->whereYear('created_at', (int)$tahun)
    ->get();

        $namaBulan = Carbon::create()->month((int)$bulan)->translatedFormat('F');
        $judulKategori = str_replace('_', ' ', ucwords($kategori, '_'));

        $pdf = Pdf::loadView('laporan.pdf', [
            'laporan' => $dataLaporan,
            'kategori' => $kategori,
            'judul' => $judulKategori,
            'bulan' => $namaBulan,
            'tahun' => $tahun
        ])->setPaper('a4', 'landscape');

        return $pdf->download("Rekap_Laporan_{$judulKategori}_{$namaBulan}_{$tahun}.pdf");
    }

    private function getKategoriModel()
{
    return new Pemeriksaan();
}
}