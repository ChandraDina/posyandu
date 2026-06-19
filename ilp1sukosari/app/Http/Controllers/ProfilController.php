<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman edit profil
     */
    public function edit()
    {
        // Mengambil data user yang sedang login
        $user = Auth::user();
        return view('profil.edit', compact('user'));
    }

    /**
     * Memproses update profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Input
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ], [
            'username.unique' => 'Username ini sudah digunakan oleh orang lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        // 2. Logika Unggah Foto Profil
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada (agar penyimpanan tidak penuh)
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru ke folder 'profil' di dalam folder 'public'
            $path = $request->file('foto')->store('profil', 'public');
            $user->foto = $path;
        }

        // 3. Update Username
        $user->username = $request->username;

        // 4. Update Password (Hanya jika diisi)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 5. Simpan Perubahan ke Database
        $user->save();

        return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}