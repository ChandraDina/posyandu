<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;
use App\Models\Pemeriksaan;
use Illuminate\Support\Facades\Schema;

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

        return redirect()->route('remaja')
                         ->with('success', 'Riwayat pemeriksaan remaja berhasil ditambahkan!');
    }

   public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'nik' => 'required|string|max:20',
        'tanggal_posyandu' => 'required|date',
    ]);

    DB::beginTransaction();

    try {
        $riwayatKeluarga = $request->riwayat_keluarga;

        if (is_array($riwayatKeluarga)) {
            $riwayatKeluarga = json_encode($riwayatKeluarga);
        }

        $warga = Warga::where('nik', $request->nik)->first();

        if (!$warga) {
            $warga = new Warga();
        }

        $warga->nik = $request->nik;
        $warga->nama = $request->nama;
        $warga->no_hp = $request->no_hp;
        $warga->jenis_kelamin = $request->jenis_kelamin;
        $warga->tanggal_lahir = $request->tanggal_lahir ?? $request->tgl_lahir;
        $warga->nama_orangtua = $request->nama_orangtua;
        $warga->alamat = $request->alamat;
        $warga->save();

        Pemeriksaan::create([
            'role' => 'remaja',
            'nik' => $request->nik,
            'tanggal_posyandu' => $request->tanggal_posyandu ?? now()->format('Y-m-d'),
            'berat_badan' => $this->ubahAngka($request->berat_badan),
            'tinggi_badan' => $this->ubahAngka($request->tinggi_badan),
            'lingkar_perut' => $this->ubahAngka($request->lingkar_perut),
            'tekanan_darah' => $request->tekanan_darah,
            'skrining_tb' => is_array($request->tbc)
                ? json_encode($request->tbc)
                : null,
            'skrining_masalah_kesehatan' => is_array($request->skrining)
                ? json_encode($request->skrining)
                : null,
            'riwayat_keluarga' => $riwayatKeluarga,
        ]);

        DB::commit();

        return redirect()->route('remaja')
            ->with('success', 'Data remaja berhasil ditambahkan');

    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->with('error', 'Gagal menambahkan data remaja: ' . $e->getMessage())
            ->withInput();
    }
}

    public function update(Request $request, $id)
{
    DB::beginTransaction();

    try {
        $pemeriksaan = Pemeriksaan::where('role', 'remaja')->findOrFail($id);

        $nikLama = $pemeriksaan->nik;

        $nama = $request->nama ?? $request->nama_remaja;
        $tanggalPosyandu = $request->tanggal_posyandu ?? $request->tgl_posyandu;
        $tanggalLahir = $request->tanggal_lahir ?? $request->tgl_lahir;

        if (!$nama) {
            return redirect()->back()
                ->with('error', 'Nama remaja wajib diisi.')
                ->withInput();
        }

        if (!$request->nik) {
            return redirect()->back()
                ->with('error', 'NIK wajib diisi.')
                ->withInput();
        }

        $warga = Warga::where('nik', $nikLama)->first();

        if (!$warga) {
            $warga = new Warga();
            $warga->nik = $nikLama;
        }

        if ($nikLama !== $request->nik) {
            $nikSudahDipakai = Warga::where('nik', $request->nik)
                ->where('nik', '!=', $nikLama)
                ->exists();

            if ($nikSudahDipakai) {
                return redirect()->back()
                    ->with('error', 'NIK sudah dipakai oleh warga lain.')
                    ->withInput();
            }

            Pemeriksaan::where('role', 'remaja')
                ->where('nik', $nikLama)
                ->update([
                    'nik' => $request->nik,
                ]);
        }

        $warga->nik = $request->nik;
        $warga->nama = $nama;
        $warga->no_hp = $request->no_hp ?? $warga->no_hp;
        $warga->jenis_kelamin = $request->jenis_kelamin ?? $warga->jenis_kelamin;
        $warga->tanggal_lahir = $tanggalLahir ?? $warga->tanggal_lahir;
        $warga->nama_orangtua = $request->nama_orangtua ?? $warga->nama_orangtua;
        $warga->alamat = $request->alamat ?? $warga->alamat;
        $warga->save();

        $dataUpdatePemeriksaan = [
            'nik' => $request->nik,
            'tanggal_posyandu' => $tanggalPosyandu,
            'berat_badan' => $this->ubahAngka($request->berat_badan),
            'tinggi_badan' => $this->ubahAngka($request->tinggi_badan),
            'lingkar_perut' => $this->ubahAngka($request->lingkar_perut),
            'tekanan_darah' => $request->tekanan_darah,
        ];

        if (Schema::hasColumn('pemeriksaan', 'skrining_tb')) {
            $dataUpdatePemeriksaan['skrining_tb'] = is_array($request->tbc)
                ? json_encode($request->tbc)
                : ($request->skrining_tb ?? $pemeriksaan->skrining_tb);
        }

        if (Schema::hasColumn('pemeriksaan', 'skrining_masalah_kesehatan')) {
            $dataUpdatePemeriksaan['skrining_masalah_kesehatan'] = is_array($request->skrining)
                ? json_encode($request->skrining)
                : ($request->skrining_masalah_kesehatan ?? $pemeriksaan->skrining_masalah_kesehatan);
        }

        if (Schema::hasColumn('pemeriksaan', 'riwayat_keluarga')) {
            $riwayatKeluarga = $request->riwayat_keluarga;

            if (is_array($riwayatKeluarga)) {
                $riwayatKeluarga = implode(', ', $riwayatKeluarga);
            }

            $dataUpdatePemeriksaan['riwayat_keluarga'] = $riwayatKeluarga ?? $pemeriksaan->riwayat_keluarga;
        }

        if (Schema::hasColumn('pemeriksaan', 'hb')) {
            $dataUpdatePemeriksaan['hb'] = $this->ubahAngka($request->hb);
        }

        if (Schema::hasColumn('pemeriksaan', 'gula_darah')) {
            $dataUpdatePemeriksaan['gula_darah'] = $this->ubahAngka($request->gula_darah);
        }

        if (Schema::hasColumn('pemeriksaan', 'edukasi')) {
            $dataUpdatePemeriksaan['edukasi'] = $request->edukasi;
        }

        $pemeriksaan->update($dataUpdatePemeriksaan);

        DB::commit();

        return redirect()->route('remaja')->with('success', 'Data remaja berhasil diperbarui!');

    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->with('error', 'Gagal update data remaja: ' . $e->getMessage())
            ->withInput();
    }
}

private function ubahAngka($nilai)
{
    if ($nilai === null || $nilai === '') {
        return null;
    }

    return str_replace(',', '.', $nilai);
}

    public function detail($nik)
    {
        session(['asal_halaman' => 'admin_remaja']);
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