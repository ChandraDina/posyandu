<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;
use App\Models\pemeriksaan; // Pastikan namespace model ini sesuai (kapital/tidaknya)
use Carbon\Carbon;

class BalitaController extends Controller
{
    // Menampilkan halaman daftar balita
    public function index()
    {
        $balita = DB::table('pemeriksaan')
            ->join('warga', 'pemeriksaan.nik', '=', 'warga.nik')
            ->where('pemeriksaan.role', 'balita')
            ->whereIn('pemeriksaan.id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('pemeriksaan')
                    ->where('role', 'balita')
                    ->groupBy('nik');
            })
            ->select(
                'pemeriksaan.*',
                'warga.nik as warga_id',
                'warga.nama_balita',
                'warga.no_hp',
                'warga.alamat',
                'warga.jenis_kelamin',
                'warga.nama_orangtua',
                'warga.tanggal_lahir',
                'warga.panjang_badan_lahir',
                'warga.berat_badan_lahir'
            )
            ->get();

        return view('balita', compact('balita'));
    }

    // Menampilkan form tambah balita baru
    public function create()
    {
        return view('balita.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_balita' => 'required',
            'nik'         => 'required',
        ]);

        // SIMPAN KE TABEL WARGA
        $warga = Warga::where('nik', $request->nik)->first();

        if (!$warga) {
            $warga = new Warga();
            $warga->nama = $request->nama_balita;
            $warga->nama_balita = $request->nama_balita;
            $warga->nik = $request->nik;
            $warga->no_hp = $request->no_hp;
            $warga->jenis_kelamin = $request->jenis_kelamin;
            $warga->tanggal_lahir = $request->tanggal_lahir;
            $warga->nama_orangtua = $request->nama_orangtua;
            $warga->panjang_badan_lahir = $request->panjang_badan_lahir;
            $warga->berat_badan_lahir = $request->berat_badan_lahir;
            $warga->alamat = $request->alamat;
            $warga->save();
        }

        // SIMPAN KE TABEL PEMERIKSAAN
        $pemeriksaan = new pemeriksaan();
        $pemeriksaan->role = 'balita';
        $pemeriksaan->nik = $request->nik;
        $pemeriksaan->tanggal_posyandu = $request->tanggal_posyandu;
        $pemeriksaan->berat_badan = $request->berat_badan;
        $pemeriksaan->tinggi_badan = $request->tinggi_badan;
        $pemeriksaan->lingkar_kepala = $request->lingkar_kepala;
        $pemeriksaan->lingkar_lengan = $request->lingkar_lengan;
        $pemeriksaan->umur = $request->umur ?? 0;
        $pemeriksaan->save(); // <--- PERBAIKAN: Sebelumnya ini tidak ada mas

        return redirect()->back()
            ->with('success', 'Data berhasil ditambahkan');
    }

    // Menampilkan halaman edit
    public function edit($id)
    {
        $balita = Warga::where('nik', $id)->firstOrFail();
        return view('balita.edit', compact('balita'));
    }

    // Memproses perubahan data (Update)
    public function update(Request $request, $id)
{
    // 1. Validasi input minimal yang wajib diisi
    $request->validate([
        'nama_balita' => 'required',
        'nik'         => 'required',
    ]);

    try {
        // 2. Ambil data pemeriksaan terakhir DULU sebelum NIK di tabel warga diubah
        $pemeriksaan = pemeriksaan::where('nik', $id)
            ->where('role', 'balita')
            ->latest('id')
            ->first();

        // 3. UPDATE TABEL WARGA (IDENTITAS) - Ini PASTI dieksekusi
        $warga = Warga::where('nik', $id)->firstOrFail();
        $warga->nama_balita         = $request->nama_balita;
        $warga->nama                = $request->nama_balita; // Sinkronisasi kolom nama jika diperlukan
        $warga->nik                 = $request->nik;
        $warga->no_hp               = $request->no_hp;
        $warga->jenis_kelamin       = $request->jenis_kelamin;
        $warga->tanggal_lahir       = $request->tanggal_lahir;
        $warga->nama_orangtua       = $request->nama_orangtua; // <--- Nama orang tua di-update di sini
        $warga->alamat              = $request->alamat;
        $warga->berat_badan_lahir   = $request->berat_badan_lahir;
        $warga->panjang_badan_lahir = $request->panjang_badan_lahir;
        $warga->save();

        if ($pemeriksaan && $request->has('tanggal_posyandu') && $request->tanggal_posyandu != null) {
            $pemeriksaan->nik              = $request->nik; // Ikut update NIK jika NIK berubah
            $pemeriksaan->tanggal_posyandu = $request->tanggal_posyandu;
            $pemeriksaan->berat_badan      = $request->berat_badan;
            $pemeriksaan->tinggi_badan     = $request->tinggi_badan;
            $pemeriksaan->lingkar_kepala   = $request->lingkar_kepala;
            $pemeriksaan->lingkar_lengan   = $request->lingkar_lengan;
            $pemeriksaan->umur             = $request->umur ?? $pemeriksaan->umur;
            $pemeriksaan->save();
        }

        // 5. SATU ALUR KEMBALI (Menghindari bug redirect macet di tengah jalan)
        return redirect('/balita')
            ->with('success', 'Data Balita Berhasil Diperbarui!');

    } catch (\Exception $e) {
        // Jika ada error (misal nama kolom salah di DB), akan memunculkan pesan error spesifik
        return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
    }
}
    // Menghapus data
    public function destroy($id)
    {
        pemeriksaan::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Data berhasil dihapus');
    }
    public function detail($nik)
{
    $balita = DB::table('warga')
        ->where('nik', $nik)
        ->first();

    $riwayat = DB::table('pemeriksaan')
        ->where('nik', $nik)
        ->orderBy('tanggal_posyandu', 'desc')
        ->get();

    $perTahun = DB::table('pemeriksaan')
        ->selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')
        ->where('nik', $nik)
        ->groupBy('tahun')
        ->get();

    $perBulan = DB::table('pemeriksaan')
        ->selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')
        ->where('nik', $nik)
        ->groupBy('tahun', 'bulan')
        ->orderBy('tahun', 'desc')
        ->orderBy('bulan', 'desc')
        ->get();

    $grafikIMT = collect();

    foreach ($riwayat as $item) {
        if ($item->tinggi_badan > 0) {
            $imt = $item->berat_badan / pow($item->tinggi_badan / 100, 2);

            $grafikIMT->push([
                'tanggal' => $item->tanggal_posyandu,
                'imt' => round($imt, 2)
            ]);
        }
    }

    return view('balita.detail', compact(
        'balita',
        'riwayat',
        'perTahun',
        'perBulan',
        'grafikIMT'
    ));
}

    // Menampilkan halaman tambah riwayat baru
    public function createRiwayat($nik)
    {
        $balita = Warga::where('nik', $nik)->firstOrFail();
        return view('balita.tambah-riwayat', compact('balita'));
    }
public function storeRiwayat(Request $request)
{
    $request->validate([
        'nik'              => 'required',
        'tanggal_posyandu' => 'required|date',
        'berat_badan'      => 'required|numeric',
        'tinggi_badan'     => 'required|numeric',
        'lingkar_kepala'   => 'nullable|numeric',
        'lingkar_lengan'   => 'nullable|numeric',
    ]);

    // Mengambil data induk dari tabel warga berdasarkan NIK
    $balitaInduk = Warga::where('nik', $request->nik)->firstOrFail();

    // Simpan HANYA kolom yang memang ada di dalam struktur tabel 'pemeriksaan'
    Pemeriksaan::create([
        'role'             => 'balita',
        'nik'              => $balitaInduk->nik, // Cukup simpan NIK sebagai relasi/penghubung
        
        // Data pemeriksaan dari form input
        'tanggal_posyandu' => $request->tanggal_posyandu,
        'berat_badan'      => $request->berat_badan,
        'tinggi_badan'     => $request->tinggi_badan,
        'lingkar_kepala'   => $request->lingkar_kepala,
        'lingkar_lengan'   => $request->lingkar_lengan,
        'umur'             => $request->umur ?? 0,
    ]);

    return redirect()->route('balita.detail', $request->nik)
                     ->with('success', 'Riwayat pemeriksaan baru berhasil ditambahkan!');
}
}