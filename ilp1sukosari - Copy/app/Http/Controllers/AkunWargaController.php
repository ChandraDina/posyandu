<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunWargaController extends Controller
{
    public function index()
    {
        // Mengambil user dengan role 'masyarakat'
        $warga = User::where('role', 'masyarakat')->orderBy('created_at', 'desc')->get();
        return view('akun-warga.index', compact('warga'));
    }

    public function store(Request $request)
    {
        // Validasi diubah mencari 'username', bukan 'nik' lagi
        $request->validate([
            'nama' => 'required|string|max:45',
            'username' => 'required|string|alpha_num|min:3|max:50|unique:users,username',
            'password' => 'required|min:6',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan, silakan cari nama lain.',
            'username.alpha_num' => 'Username hanya boleh berisi huruf dan angka tanpa spasi.',
            'username.min' => 'Username minimal terdiri dari 3 karakter.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
        ]);

        // Menyimpan data ke database
        User::create([
            'nama' => $request->nama,
            'username' => $request->username, // Menggunakan input username dari form
            'password' => Hash::make($request->password),
            'role' => 'masyarakat', // Tetap menggunakan role masyarakat agar terbaca di index
        ]);

        return redirect()->route('akun-warga.index')->with('success', 'Akun warga berhasil dibuat.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('akun-warga.index')->with('success', 'Akun warga berhasil dihapus.');
    }
}