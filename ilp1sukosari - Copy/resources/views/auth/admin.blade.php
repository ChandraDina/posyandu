<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="flex min-h-screen bg-gray-50 font-sans text-sm" x-data="{ openModal: false }">

    <aside class="w-64 bg-[#2D6A8E] text-white flex flex-col shadow-xl fixed h-full z-[9999]">
        <div class="p-8 text-center border-b border-[#3479A1]/30">
            <div class="w-24 h-24 bg-white rounded-full mx-auto mb-3 flex items-center justify-center shadow-inner">
                <svg class="w-16 h-16 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <p class="font-bold text-lg capitalize tracking-wide">{{ session('role') ?? 'SuperAdmin' }}</p>
        </div>

       <nav class="flex-grow py-4">
    <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dashboard') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Beranda
    </a>

    <a href="{{ route('balita') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('balita*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Kelola Data Balita
    </a>
    <a href="{{ route('remaja') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('remaja*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Kelola Data Remaja 
    </a>
    <a href="{{ route('dewasa') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dewasa*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Kelola Data Dewasa
    </a>
    <a href="{{ route('ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('ibuhamil*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Kelola Data Ibu Hamil
    </a>
    <a href="{{ route('lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('lansia*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Kelola Data Lansia
    </a>
    <a href="{{ route('laporan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('laporan*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
        Kelola Laporan
    </a>

    @if(auth()->user()->role == 'superadmin')
        <a href="{{ route('kelola.akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
            Kelola Akun Kader
        </a>
    @endif

    <a href="{{ route('akun-warga.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('akun-warga*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
         Kelola Akun Warga
    </a>
</nav>
    </aside>

    <div class="flex-1 flex flex-col ml-64">
        <header class="bg-[#94B3C1] h-14 flex items-center justify-end px-10 shadow-sm">
            <a href="{{ route('logout') }}" class="text-red-800 font-extrabold text-sm hover:text-red-600 transition tracking-wider">
                Logout
            </a>
        </header>

        <main class="p-10">
            @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
            @endif

            <div class="mb-10">
                <h1 class="text-4xl font-bold text-black mb-1">Kelola Akun Kader</h1>
                <p class="text-gray-400 text-xl font-medium">Kelola akun pengguna sistem</p>
            </div>

            <div class="bg-white rounded-lg shadow-md border border-gray-100 p-8">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Pengguna</h2>
                    <button @click="openModal = true" class="bg-[#1E90FF] text-white px-5 py-2 rounded-md font-bold flex items-center gap-2 hover:bg-blue-600 transition text-xs shadow-sm">
                        <span>+</span> Tambah Pengguna
                    </button>
                </div>

                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200 text-gray-700">
                                <th class="py-3 px-4 text-left font-bold border-b border-gray-300">Nama</th>
                                <th class="py-3 px-4 text-left font-bold border-b border-gray-300">Username</th>
                                <th class="py-3 px-4 text-center font-bold border-b border-gray-300">Role</th>
                                <th class="py-3 px-4 text-center font-bold border-b border-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600">
                            @foreach($users as $user)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <td class="py-4 px-4 font-medium">{{ $user->name }}</td>
                                <td class="py-4 px-4 underline text-blue-500 italic">{{ $user->username }}</td>
                                <td class="py-4 px-4 text-center">
                                    @if($user->role == 'superadmin')
                                        <span class="bg-[#00D9C0] text-white px-4 py-1 rounded text-[10px] font-bold uppercase">Superadmin</span>
                                    @else
                                        <span class="bg-blue-500 text-white px-4 py-1 rounded text-[10px] font-bold uppercase">{{ $user->role }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center flex justify-center gap-2">
                                    <button class="bg-blue-600 text-white px-3 py-1 rounded text-[10px] font-bold hover:bg-blue-700 transition">Edit</button>
                                    <form action="{{ route('akun-warga.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-[10px] font-bold hover:bg-red-600 transition">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div x-show="openModal" 
         class="fixed inset-0 z-[10000] flex items-center justify-center overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-black/50 transition-opacity" @click="openModal = false"></div>

        <div class="bg-white rounded-xl shadow-2xl z-[10001] w-full max-w-md mx-4 p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Tambah Akun Kader</h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>

            <form action="{{ route('kelola.akun.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="Masukkan Nama Lengkap">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-1">Username</label>
                        <input type="text" name="username" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="Username untuk login">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="********">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-1">Role</label>
                        <select name="role" class="w-full px-4 py-2 border rounded-lg bg-gray-50 outline-none">
                            <option value="kader">Kader</option>
                            <option value="superadmin">Superadmin</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <button type="button" @click="openModal = false" class="flex-1 px-4 py-2 border border-gray-300 text-gray-600 rounded-lg font-bold hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-[#1E90FF] text-white rounded-lg font-bold hover:bg-blue-600 transition shadow-md">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>