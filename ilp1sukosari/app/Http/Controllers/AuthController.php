<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Balita;
use App\Models\Remaja;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();

            return ($user->role == 'masyarakat')
                ? redirect()->route('masyarakat.index')
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function loginProses(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        // LOGIN NORMAL
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            session([
                'role' => $user->role
            ]);

            // REDIRECT BERDASARKAN ROLE
            if ($user->role === 'masyarakat' || $user->role === 'warga') {
                return redirect()->route('masyarakat.index');
            }

            return redirect()->route('dashboard');
        }

        // LOGIN STATIC SUPERADMIN
        if (
            $request->username == 'admin123' &&
            $request->password == 'admin123'
        ) {

            $user = User::where('username', 'admin123')->first();

            // JIKA USER BELUM ADA
            if (!$user) {

                $user = User::create([
                    'nama'     => 'Super Admin',
                    'username' => 'admin123',
                    'password' => Hash::make('admin123'),
                    'role'     => 'superadmin',
                    
                ]);
            }

            Auth::login($user);

            session([
                'role' => 'superadmin'
            ]);

            return redirect()->route('dashboard');
        }

        return back()
            ->with('error', 'Username atau Password salah!')
            ->withInput();
    }

    public function dashboard()
    {
        return view('auth.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // =========================
    // DATA BALITA
    // =========================

    public function balita()
    {
        $balitas = Balita::latest()->get();

        return view('auth.balita', compact('balitas'));
    }

    public function updateBalita(Request $request, $id)
    {
        $balita = Balita::findOrFail($id);

        $balita->update($request->all());

        return redirect()->back()
            ->with('success', 'Data balita berhasil diperbarui!');
    }

    public function destroyBalita($id)
    {
        Balita::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Data balita berhasil dihapus!');
    }

    // =========================
    // DATA IBU HAMIL
    // =========================

    public function ibuHamil()
    {
        $ibuhamil = \App\Models\IbuHamil::all();

        return view('auth.ibuhamil', compact('ibuhamil'));
    }

    public function storeIbuhamil(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string',
            'nik'            => 'required|numeric|unique:ibuhamils,nik',
            'tanggal_lahir'  => 'required|date',
        ]);

        $data = $request->all();

        if ($request->has('skrining_tb')) {
            $data['skrining_tb'] = json_encode($request->skrining_tb);
        }

        \App\Models\Ibuhamil::create($data);

        return redirect()->back()
            ->with('success', 'Data Ibu Hamil berhasil disimpan!');
    }

    // =========================
    // DATA REMAJA
    // =========================

    public function remaja()
    {
        $remajas = Remaja::all();

        return view('auth.remaja', compact('remajas'));
    }

    public function storeRemaja(Request $request)
    {
        try {

            Remaja::create([
                'tgl_posyandu'   => $request->tgl_posyandu,
                'nama'           => $request->nama,
                'nik'            => $request->nik,
                'jenis_kelamin'  => $request->jk,
                'tgl_lahir'      => $request->tgl_lahir,
                'alamat'         => $request->alamat,
                'nama_ortu'      => $request->nama_ortu,
                'berat_badan'    => $request->berat_badan,
                'tinggi_badan'   => $request->tinggi_badan,
                'lingkar_perut'  => $request->lingkar_perut,
            ]);

            return redirect()->route('remaja')
                ->with('success', 'Berhasil!');

        } catch (\Exception $e) {

            dd("GAGAL SIMPAN KARENA: " . $e->getMessage());
        }
    }

    public function updateRemaja(Request $request, $id)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'nik'            => 'required|numeric|unique:remajas,nik,' . $id,
            'tanggal_lahir'  => 'required|date',
        ]);

        $remaja = Remaja::findOrFail($id);

        $data = $request->all();

        if ($request->has('jk')) {
            $data['jenis_kelamin'] = $request->jk;
        }

        $data['gds']        = $request->input('gds') ?? 0;
        $data['kolesterol'] = $request->input('kolesterol') ?? 0;
        $data['asam_urat']  = $request->input('asam_urat') ?? 0;

        $remaja->update($data);

        return redirect()->back()
            ->with('success', 'Data remaja berhasil diperbarui!');
    }

    public function destroyRemaja($id)
    {
        Remaja::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Data remaja berhasil dihapus!');
    }

    // =========================
    // KELOLA AKUN
    // =========================

    public function admin()
    {
        $users = User::all();

        return view('auth.admin', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            
        ]);

        return redirect()->route('kelola.akun')
            ->with('success', 'Akun berhasil dibuat!');
    }

    // =========================
    // PROFIL
    // =========================

    public function editProfil()
    {
        return view('auth.edit-profil', [
            'user' => Auth::user()
        ]);
    }

    public function updateProfil(Request $request)
    {
        return redirect()->back()
            ->with('success', 'Profil diupdate');
    }

    // =========================
    // LAPORAN
    // =========================

    public function laporan()
    {
        return view('auth.laporan');
    }
}