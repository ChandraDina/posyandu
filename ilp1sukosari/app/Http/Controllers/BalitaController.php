<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;
use App\Models\Pemeriksaan; 
use App\Models\Balita;
//use Carbon\Carbon;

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
                'warga.nama_balita',
                'warga.nama',
                'warga.nik',
                'warga.no_hp',
                'warga.alamat',
                'warga.jenis_kelamin',
                'warga.tanggal_lahir',
                'warga.nama_orangtua',
                'warga.panjang_badan_lahir',
                'warga.berat_badan_lahir'     
            )
            ->orderBy('pemeriksaan.tanggal_posyandu', 'desc')
            ->get();

        return view('balita', compact('balita'));
    }

    public function create()
    {
        return view('balita.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_balita'   => 'required',
            'nik'           => 'required|digits:16|unique:warga,nik',
            'tanggal_lahir' => 'required', // Tambah validasi agar wajib diisi
        ]);

        // SIMPAN KE TABEL WARGA
        $warga = Warga::where('nik', $request->nik)->first();

        if (!$warga) {
            $warga = new Warga();
            $warga->nik = $request->nik;
        }

        $warga->nama                = $request->nama_balita;
        $warga->nama_balita         = $request->nama_balita;
        $warga->no_hp               = $request->no_hp ?? '';
        $warga->jenis_kelamin       = $request->jenis_kelamin;
        $warga->tanggal_lahir       = $request->tanggal_lahir; // Pasti terisi karena validasi
        $warga->nama_orangtua       = $request->nama_orangtua;
        $warga->alamat              = $request->alamat;

        // Ubah nilai kosong atau tanda '-' menjadi 0 agar tidak error
        $warga->panjang_badan_lahir = is_numeric($request->panjang_badan_lahir) ? $request->panjang_badan_lahir : 0;
        $warga->berat_badan_lahir   = is_numeric($request->berat_badan_lahir) ? $request->berat_badan_lahir : 0;

        $warga->save(); 

        // SIMPAN KE TABEL PEMERIKSAAN
        $pemeriksaan = new Pemeriksaan();
        $pemeriksaan->role = 'balita';
        $pemeriksaan->nik = $request->nik;
        $pemeriksaan->tanggal_posyandu = $request->tanggal_posyandu;
        
        // Ubah koma ke titik untuk angka desimal
        $pemeriksaan->berat_badan      = str_replace(',', '.', $request->berat_badan);
        $pemeriksaan->tinggi_badan     = str_replace(',', '.', $request->tinggi_badan);
        $pemeriksaan->lingkar_kepala   = str_replace(',', '.', $request->lingkar_kepala ?? 0);
        $pemeriksaan->lingkar_lengan   = str_replace(',', '.', $request->lingkar_lengan ?? 0);
        $pemeriksaan->umur             = $request->umur ?? 0;
        
        // Data Skrining
        $pemeriksaan->batuk_terus_menerus   = $request->batuk_terus_menerus;
        $pemeriksaan->demam_lebih_2_minggu  = $request->demam_lebih_2_minggu;
        $pemeriksaan->bb_tidak_naik         = $request->bb_tidak_naik;
        $pemeriksaan->kontak_erat_tb        = $request->kontak_erat_tb;
        $pemeriksaan->skrining_tbc          = ($request->batuk_terus_menerus == 'Ya' || $request->demam_lebih_2_minggu == 'Ya' || $request->bb_tidak_naik == 'Ya' || $request->kontak_erat_tb == 'Ya') ? 'ya' : 'tidak';

        // Data Pelayanan
        $pemeriksaan->asi             = $request->asi;
        $pemeriksaan->mpasi           = $request->mpasi;
        $pemeriksaan->imunisasi       = $request->imunisasi;
        $pemeriksaan->vitamin_a       = $request->vitamin_a;
        $pemeriksaan->obat_cacing     = $request->obat_cacing;
        $pemeriksaan->mt_pangan_lokal = $request->mt_pangan_lokal;
        
        $pemeriksaan->save(); 

        return redirect()->back()->with('success', 'Data berhasil ditambahkan');
    }

    // Menampilkan halaman edit
    public function edit($id)
    {
        $data = Pemeriksaan::findOrFail($id);
        $balita = Warga::where('nik', $data->nik)->firstOrFail();
        
        return view('balita.edit', compact('balita', 'data'));
    }
  public function update(Request $request, $id)
{
    $pemeriksaan = Pemeriksaan::where('role', 'balita')->findOrFail($id);

    $nikLama = $pemeriksaan->nik;

    $request->validate([
        'nama_balita' => 'required|string|max:255',
        'nik' => 'required|string|max:20',
        'tanggal_posyandu' => 'nullable|date',
    ]);

    $warga = Warga::where('nik', $nikLama)->firstOrFail();

    $warga->update([
        'nik' => $request->nik,
        'nama' => $request->nama_balita,
        'nama_balita' => $request->nama_balita,
        'no_hp' => $request->no_hp,
        'jenis_kelamin' => $request->jenis_kelamin,
        'tanggal_lahir' => $request->tanggal_lahir,
        'nama_orangtua' => $request->nama_orangtua,
        'alamat' => $request->alamat,
        'panjang_badan_lahir' => $this->ubahAngka($request->panjang_badan_lahir),
        'berat_badan_lahir' => $this->ubahAngka($request->berat_badan_lahir),
    ]);

    if ($nikLama !== $request->nik) {
        Pemeriksaan::where('role', 'balita')
            ->where('nik', $nikLama)
            ->update([
                'nik' => $request->nik
            ]);
    }

    $pemeriksaan->update([
        'nik' => $request->nik,
        'tanggal_posyandu' => $request->tanggal_posyandu,
        'berat_badan' => $this->ubahAngka($request->berat_badan),
        'tinggi_badan' => $this->ubahAngka($request->tinggi_badan),
        'lingkar_kepala' => $this->ubahAngka($request->lingkar_kepala),
        'lingkar_lengan' => $this->ubahAngka($request->lingkar_lengan),
        'umur' => $request->umur ?? 0,
        'batuk_terus_menerus' => $request->batuk_terus_menerus,
        'demam_lebih_2_minggu' => $request->demam_lebih_2_minggu,
        'bb_tidak_naik' => $request->bb_tidak_naik,
        'kontak_erat_tb' => $request->kontak_erat_tb,
        'skrining_tbc' => (
            $request->batuk_terus_menerus == 'Ya' ||
            $request->demam_lebih_2_minggu == 'Ya' ||
            $request->bb_tidak_naik == 'Ya' ||
            $request->kontak_erat_tb == 'Ya'
        ) ? 'ya' : 'tidak',
        'asi' => $request->asi,
        'mpasi' => $request->mpasi,
        'imunisasi' => $request->imunisasi,
        'vitamin_a' => $request->vitamin_a,
        'obat_cacing' => $request->obat_cacing,
        'mt_pangan_lokal' => $request->mt_pangan_lokal,
        
    ]);

    return redirect()->route('balita')->with('success', 'Data balita berhasil diperbarui!');
}

   public function destroy($id)
{
    try {
        $pemeriksaan = Pemeriksaan::where('role', 'balita')->find($id);

        if (!$pemeriksaan) {
            return redirect()->back()->with('error', 'Data pemeriksaan balita tidak ditemukan.');
        }

        $nik = $pemeriksaan->nik;

        DB::table('pemeriksaan')
            ->where('nik', $nik)
            ->where('role', 'balita')
            ->delete();

        DB::table('warga')
            ->where('nik', $nik)
            ->delete();

        return redirect()->route('balita')->with('success', 'Data balita berhasil dihapus!');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal hapus: ' . $e->getMessage());
    }
}

private function ubahAngka($nilai)
{
    if ($nilai === null || $nilai === '') {
        return 0;
    }

    return str_replace(',', '.', $nilai);
}

    public function detail($nik)
    {
        $balita = DB::table('warga')->where('nik', $nik)->first();
        $riwayat = DB::table('pemeriksaan')->where('nik', $nik)->where('role', 'balita')->orderBy('tanggal_posyandu', 'desc')->get();
        $perTahun = DB::table('pemeriksaan')->selectRaw('YEAR(tanggal_posyandu) as tahun, COUNT(*) as jumlah')->where('nik', $nik)->where('role', 'balita')->groupBy('tahun')->get();
        $perBulan = DB::table('pemeriksaan')->selectRaw('YEAR(tanggal_posyandu) as tahun, MONTH(tanggal_posyandu) as bulan, COUNT(*) as jumlah')->where('nik', $nik)->where('role', 'balita')->groupBy('tahun', 'bulan')->orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        
        $grafikIMT = collect();
        foreach ($riwayat as $item) {
            if ($item->tinggi_badan > 0) {
                $tinggi_m = $item->tinggi_badan / 100;
                $imt = $item->berat_badan / ($tinggi_m * $tinggi_m);
                $grafikIMT->push(['tanggal' => $item->tanggal_posyandu, 'imt' => round($imt, 2)]);
            }
        }

        return view('balita.detail', compact('balita','riwayat','perTahun','perBulan','grafikIMT'));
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
            'nik'              => 'required|digits:16|unique:warga,nik',
            'tanggal_posyandu' => 'required|date',
            'berat_badan'      => 'required|numeric',
            'tinggi_badan'     => 'required|numeric',
            'lingkar_kepala'   => 'nullable|numeric',
            'lingkar_lengan'   => 'nullable|numeric',
        ]);

        $balitaInduk = Warga::where('nik', $request->nik)->firstOrFail();

        Pemeriksaan::create([
            'role'             => 'balita',
            'nik'              => $balitaInduk->nik,
            'tanggal_posyandu' => $request->tanggal_posyandu,
            'berat_badan'      => $request->berat_badan,
            'tinggi_badan'     => $request->tinggi_badan,
            'lingkar_kepala'   => $request->lingkar_kepala,
            'lingkar_lengan'   => $request->lingkar_lengan,
            'umur'             => $request->umur ?? 0,
            'batuk_terus_menerus'   => $request->batuk_terus_menerus,
            'demam_lebih_2_minggu'  => $request->demam_lebih_2_minggu,
            'bb_tidak_naik'         => $request->bb_tidak_naik,
            'kontak_erat_tb'        => $request->kontak_erat_tb,
            'skrining_tbc'          => (
                $request->batuk_terus_menerus == 'Ya' || 
                $request->demam_lebih_2_minggu == 'Ya' || 
                $request->bb_tidak_naik == 'Ya' || 
                $request->kontak_erat_tb == 'Ya'
            ) ? 'ya' : 'tidak',
            'asi'               => $request->asi,
            'mpasi'             => $request->mpasi,
            'imunisasi'         => $request->imunisasi,
            'vitamin_a'         => $request->vitamin_a,
            'obat_cacing'       => $request->obat_cacing,
            'mt_pangan_lokal'   => $request->mt_pangan_lokal,
        ]);

        return redirect()->route('balita.detail', $request->nik)
                         ->with('success', 'Riwayat pemeriksaan baru berhasil ditambahkan!');
    }
}