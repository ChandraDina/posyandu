<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Warga - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-gray-50 font-sans text-sm">

    <aside class="w-64 bg-[#2D6A8E] text-white flex flex-col shadow-xl fixed h-full z-[9999]">
        <div class="p-8 text-center border-b border-[#3479A1]/30">
            <div class="w-24 h-24 bg-white rounded-full mx-auto mb-3 flex items-center justify-center shadow-inner">
                <svg class="w-16 h-16 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <p class="font-bold text-lg capitalize tracking-wide">{{ Auth::user()->name }}
        </div>
        <nav class="flex-grow py-4">
            <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dashboard') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Beranda</a>
            @if(session('role') == 'superadmin')
            @endif
            <a href="{{ route('balita') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('balita*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Balita</a>
            <a href="{{ route('remaja') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('remaja*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Remaja</a>
            <a href="{{ route('dewasa') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dewasa*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Dewasa</a>
            <a href="{{ route('ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('ibuhamil*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Ibu Hamil</a>
            <a href="{{ route('lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('lansia*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Lansia</a>
            <a href="{{ route('laporan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('laporan*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Laporan</a>
           @if(auth()->user()->role == 'superadmin')
        <a href="{{ route('kelola.akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
            Kelola Akun Kader
        </a>
    @endif
            <a href="{{ route('akun-warga.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] {{ request()->is('akun-warga*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Akun Warga</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col ml-64">
        <header class="bg-[#94B3C1] h-14 flex items-center justify-end px-10 shadow-sm">
            <a href="{{ route('logout') }}" class="text-red-800 font-extrabold text-sm hover:text-red-600 transition tracking-wider">Logout</a>
        </header>

        <main class="p-10">
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-black mb-1">Kelola Akun Warga</h1>
                <p class="text-gray-400 text-xl font-medium">Pendaftaran akun warga berbasis Username</p>
            </div>

            <div class="bg-white rounded-lg shadow-md border border-gray-100 p-8">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Akun Warga</h2>
                    @if ($errors->any())
    <div class="bg-red-500 text-white p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                    <button onclick="toggleModal('modalTambah')" class="bg-[#1E90FF] text-white px-5 py-2 rounded-md font-bold flex items-center gap-2 hover:bg-blue-600 transition text-xs shadow-sm">
                        <span>+</span> Tambah Akun Warga
                    </button>
                </div>

                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200 text-gray-700">
                                <th class="py-3 px-4 text-left font-bold border-b border-gray-300">Nama Warga</th>
                                <th class="py-3 px-4 text-left font-bold border-b border-gray-300">Username</th>
                                <th class="py-3 px-4 text-center font-bold border-b border-gray-300">Role</th>
                                <th class="py-3 px-4 text-center font-bold border-b border-gray-300">Aksi</th>
                            </tr>
                        </thead>
                      <tbody class="text-gray-600">
    @forelse($warga as $item)
    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
        <td class="py-4 px-4 font-medium">{{ $item->name }}</td>
        <td class="py-4 px-4 underline text-blue-500 italic">{{ $item->username }}</td>
        <td class="py-4 px-4 text-center">
            <span class="bg-[#00D9C0] text-white px-4 py-1 rounded text-[10px] font-bold">Warga</span>
        </td>
        <td class="py-4 px-4 text-center flex justify-center gap-2">
            <button class="bg-blue-600 text-white px-3 py-1 rounded text-[10px] font-bold hover:bg-blue-700 transition">Edit</button>
            <form action="{{ route('akun-warga.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-[10px] font-bold hover:bg-red-600 transition">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="py-10 text-center text-gray-400 italic">Belum ada data warga.</td>
    </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="modalTambah" class="fixed inset-0 z-[99999] hidden overflow-y-auto">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white w-full max-w-md rounded-xl shadow-2xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Tambah Akun Warga Baru</h3>
                    <button onclick="toggleModal('modalTambah')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('akun-warga.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-1 text-xs">Nama Lengkap</label>
                            <input type="text" name="nama" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                       <div>
    <label class="block text-gray-700 font-bold mb-1 text-xs">Username</label>
    <input type="text" 
       name="username" 
       id="username"
       required 
       placeholder="Masukkan username"
       oninput="this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '')"
       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white text-gray-800">
</div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-1 text-xs">Password</label>
                            <input type="password" name="password" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                    </div>
                    
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="toggleModal('modalTambah')" class="flex-1 bg-gray-100 text-gray-700 font-bold py-2 rounded-md hover:bg-gray-200 transition text-xs">Batal</button>
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2 rounded-md hover:bg-blue-700 transition text-xs">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalID) {
            document.getElementById(modalID).classList.toggle('hidden');
        }

        // Menutup modal jika user klik di luar kotak modal
        window.onclick = function(event) {
            let modal = document.getElementById('modalTambah');
            if (event.target == modal.querySelector('.bg-black')) {
                toggleModal('modalTambah');
            }
        }
    </script>
</body>
</html>