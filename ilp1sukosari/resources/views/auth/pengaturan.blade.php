<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { background-color: #2D6A8E; }</style>
</head>
<body class="flex items-center justify-center min-h-screen font-sans">
    <div class="w-full max-w-md bg-white rounded-lg shadow-xl p-8">
        <h2 class="text-2xl font-bold text-center mb-6">Edit Akun Pengguna</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/update-pengguna') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block font-bold mb-1">Pilih Role yang Diganti</label>
                <select name="role" class="w-full border p-2 rounded bg-gray-50">
                    <option value="kader">Akun Kader</option>
                    <option value="masyarakat">Akun Masyarakat</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-1">Username Baru</label>
                <input type="username" name="username" required placeholder="Masukkan username baru" class="w-full border p-2 rounded">
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-1">Password Baru</label>
                <input type="password" name="password" required placeholder="Masukkan password baru" class="w-full border p-2 rounded">
            </div>

            <div class="flex gap-2">
                <a href="{{ url('/dashboard') }}" class="w-1/2 bg-gray-400 text-white text-center py-2 rounded hover:bg-gray-500">Batal</a>
                <button type="submit" class="w-1/2 bg-[#3BB9E3] text-white py-2 rounded shadow hover:bg-blue-400">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>