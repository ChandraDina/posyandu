<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\Lansia;
use App\Models\IbuHamil;
use App\Models\Remaja; 
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil input filter (default ke bulan & tahun sekarang jika kosong)
        $kategori = $request->input('kategori', 'ibu_hamil');
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // 2. Tentukan Model berdasarkan kategori
        $model = $this->getKategoriModel($kategori);

        // 3. Ambil data BERDASARKAN bulan dan tahun yang dipilih
        // Ini memastikan data bulan April tidak tertimbun data bulan Mei
        $dataLaporan = $model->whereMonth('created_at', (int)$bulan)
                            ->whereYear('created_at', (int)$tahun)
                            ->orderBy('created_at', 'desc') // Data terbaru muncul di atas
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

        $model = $this->getKategoriModel($kategori);
        $dataLaporan = $model->whereMonth('created_at', (int)$bulan)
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

    private function getKategoriModel($kategori)
    {
        switch ($kategori) {
            case 'balita': return new Balita();
            case 'lansia': return new Lansia();
            case 'remaja': return new Remaja();
            default: return new IbuHamil();
        }
    }
}