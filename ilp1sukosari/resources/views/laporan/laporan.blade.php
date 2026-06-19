<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-white font-sans text-sm">

    <aside class="w-64 bg-[#2D6A8E] text-white flex flex-col shadow-xl fixed h-full z-[9999]">
        <div class="p-8 text-center border-b border-[#3479A1]/30 relative z-50 pointer-events-auto">
            <a href="{{ url('/profil/edit') }}" class="block group cursor-pointer transition-all duration-300">
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-2 flex items-center justify-center group-hover:ring-4 group-hover:ring-yellow-400 transition-all shadow-lg">
                    <svg class="w-16 h-16 text-gray-300 group-hover:text-[#2D6A8E] transition-colors" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <p class="font-bold text-lg capitalize group-hover:text-yellow-400">
                   {{ Auth::user()->name }}
                </p>
                <span class="text-[10px] text-[#94B3C1] italic group-hover:text-white transition-colors">Klik untuk Edit</span>
            </a>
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
            <a href="{{ route('dewasa') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('remaja*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
                Kelola Data Dewasa
            </a>
            <a href="{{ route('ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('ibuhamil*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
                Kelola Data Ibu Hamil
            </a>
            <a href="{{ route('lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('lansia*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
                Kelola Data Lansia
            </a>
            <a href="{{ route('laporan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('laporan*') ? 'border-l-4 border-yellow-400 bg-[#D9D9D9] text-black font-bold' : '' }}">
                Kelola Laporan
            </a>
            @if(auth()->user()->role == 'superadmin')
        <a href="{{ route('kelola.akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
            Kelola Akun Kader
        </a>
    @endif
            <a href="{{ route('akun-warga.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('akun-warga*') ? 'border-l-4 border-yellow-400 bg-[#D9D9D9] text-black font-bold' : '' }}">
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
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-black mb-1">Kelola Laporan</h1>
                <p class="text-gray-400 text-xl font-medium">Cetak dan filter laporan posyandu disini!</p>
            </div>

            <div class="bg-white rounded-lg shadow-md border border-gray-100 p-8 mb-8">
                <form action="{{ route('laporan.index') }}" method="GET" id="filterForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Pilih Kategori Data</label>
                            <select name="kategori" id="kategori" class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-[#2D6A8E]">
                                <option value="ibu_hamil" {{ request('kategori') == 'ibu_hamil' ? 'selected' : '' }}>Data Ibu Hamil</option>
                                <option value="balita" {{ request('kategori') == 'balita' ? 'selected' : '' }}>Data Balita</option>
                                <option value="remaja" {{ request('kategori') == 'remaja' ? 'selected' : '' }}>Data Remaja & Dewasa</option>
                                <option value="lansia" {{ request('kategori') == 'lansia' ? 'selected' : '' }}>Data Lansia</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Pilih Bulan</label>
                            <select name="bulan" id="bulan" class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-[#2D6A8E]">
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ request('bulan', date('m')) == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month((int)$m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Tahun</label>
                            <input type="number" name="tahun" id="tahun" value="{{ request('tahun', date('Y')) }}" class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-[#2D6A8E]">
                        </div>

                        <div>
                            <button type="submit" class="w-full bg-[#2D6A8E] text-white px-6 py-2 rounded-lg font-bold hover:bg-[#1e4a63] transition shadow-md">
                                Tampilkan Data
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        {{-- ID ditambahkan ke link ini untuk JavaScript --}}
                        <a href="{{ route('laporan.export', request()->all()) }}" id="btnExport" target="_blank" class="bg-[#FF0000] hover:bg-red-700 text-white px-8 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 shadow-lg transition transform active:scale-95">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                            </svg>
                            UNDUH LAPORAN PDF
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto border border-gray-300 rounded-lg shadow-sm">
                <table class="w-full border-collapse text-center text-sm bg-white">
                    <thead>
                        <tr class="bg-gray-100 text-[#2D6A8E]">
                            <th class="border-b border-gray-300 p-4 font-bold">Nama</th>
                             
                            <th class="border-b border-gray-300 p-4 font-bold">NIK</th>
                            @if(request('kategori') == 'balita')
                                <th class="border-b border-gray-300 p-4 font-bold">Tinggi Badan</th>
                                <th class="border-b border-gray-300 p-4 font-bold">Berat Badan</th>
                                <th class="border-b border-gray-300 p-4 font-bold">Imunisasi</th>
                            @elseif(request('kategori') == 'lansia' || request('kategori') == 'remaja')
                                <th class="border-b border-gray-300 p-4 font-bold">Tensi</th>
                                <th class="border-b border-gray-300 p-4 font-bold">Gula Darah</th>
                                <th class="border-b border-gray-300 p-4 font-bold">Berat Badan</th>
                            @else
                                <th class="border-b border-gray-300 p-4 font-bold">Berat Badan</th>
                                <th class="border-b border-gray-300 p-4 font-bold">LILA</th>
                                <th class="border-b border-gray-300 p-4 font-bold">TFU</th>
                                <th class="border-b border-gray-300 p-4 font-bold">DJJ</th>
                            @endif

                            <th class="border-b border-gray-300 p-4 font-bold">Tanggal Periksa</th>
                        </tr>
                    </thead>    
                    <tbody>
                        @if($laporan->count() > 0)
                            @foreach($laporan as $item)
                            <tr class="hover:bg-blue-50 transition border-b border-gray-200">
                                <td class="p-3 font-medium">{{ $item->nama }}</td>
                                <td class="p-3 text-gray-600">{{ $item->nik }}</td>

                                @if(request('kategori') == 'balita')
                                    <td class="p-3">{{ $item->tinggi_badan }} cm</td>
                                    <td class="p-3">{{ $item->berat_badan }} kg</td>
                                    <td class="p-3">{{ $item->imunisasi }}</td>
                                @elseif(request('kategori') == 'lansia' || request('kategori') == 'remaja')
                                    <td class="p-3">{{ $item->tensi }}</td>
                                    <td class="p-3">{{ $item->gula_darah }}</td>
                                    <td class="p-3">{{ $item->berat_badan }} kg</td>
                                @else
                                    <td class="p-3">{{ $item->berat_badan }} kg</td>
                                    <td class="p-3">{{ $item->lila }} cm</td>
                                    <td class="p-3">{{ $item->tfu }} cm</td>
                                    <td class="p-3">{{ $item->djj }}</td>
                                @endif

                                <td class="p-3">
    {{ \Carbon\Carbon::parse($item->tanggal_posyandu)->translatedFormat('d F Y') }}
</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="10" class="p-20 text-center text-gray-400 italic bg-gray-50">
                                    <p class="text-lg">Tidak ada data ditemukan.</p>
                                    <p class="text-sm">Silakan pilih kategori lain atau cek kembali filter bulan/tahun.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    {{-- SCRIPT AGAR LINK PDF SELALU UPDATE --}}
    <script>
        const kategori = document.getElementById('kategori');
        const bulan = document.getElementById('bulan');
        const tahun = document.getElementById('tahun');
        const btnExport = document.getElementById('btnExport');

        function updateLink() {
            const baseUrl = "{{ route('laporan.export') }}";
            const params = `?kategori=${kategori.value}&bulan=${bulan.value}&tahun=${tahun.value}`;
            btnExport.href = baseUrl + params;
        }

        // Jalankan fungsi update setiap kali input berubah
        kategori.addEventListener('change', updateLink);
        bulan.addEventListener('change', updateLink);
        tahun.addEventListener('input', updateLink);
    </script>

</body>
</html>