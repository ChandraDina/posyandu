<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Data Balita - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .modal-scroll::-webkit-scrollbar { width: 5px; }
        .modal-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .modal-scroll::-webkit-scrollbar-thumb { background: #888; border-radius: 10px; }
    </style>
</head>
<body class="flex min-h-screen bg-gray-50 font-sans text-sm" 
      x-data="{ 
        openModal: false, 
        openEdit: false, 
        openDetail: false, 
        editData: {}, 
        detailData: {}, 
        tab: 'identitas',
        editTab: 'identitas' 
      }">

    <aside class="w-64 bg-[#2D6A8E] text-white flex flex-col shadow-xl fixed h-full z-[9999]">
        <div class="p-8 text-center border-b border-[#3479A1]/30 relative z-50 pointer-events-auto">
            <a href="{{ url('/profil/edit') }}" class="block group cursor-pointer transition-all duration-300">
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-2 flex items-center justify-center group-hover:ring-4 group-hover:ring-yellow-400 transition-all shadow-lg">
                    <svg class="w-16 h-16 text-gray-300 group-hover:text-[#2D6A8E] transition-colors" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <p class="font-bold text-lg capitalize group-hover:text-yellow-400">
                    {{ Auth::user()->name ?? session('username') ?? 'SuperAdmin' }}
                </p>
                <span class="text-[10px] text-[#94B3C1] italic group-hover:text-white transition-colors">Klik untuk Edit</span>
            </a>
        </div>

        <nav class="flex-grow py-4">
            <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dashboard') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Beranda</a>
            <a href="{{ route('balita') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('balita*') ? 'border-l-4 border-yellow-400 bg-[#D9D9D9] text-black font-bold' : '' }}">Kelola Data Balita</a>
            <a href="{{ route('remaja') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('remaja*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Remaja </a>
            <a href="{{ route('dewasa') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dewasa*') ? 'border-l-4 border-yellow-400 bg-[#D9D9D9] text-black font-bold' : '' }}">Kelola Data Dewasa</a>
            <a href="{{ route('ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('ibuhamil*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Ibu Hamil</a>
            <a href="{{ route('lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('lansia*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Lansia</a>
            <a href="{{ route('laporan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('laporan*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Laporan</a>
            @if(auth()->user() && auth()->user()->role == 'superadmin')
                <a href="{{ route('kelola.akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Akun Kader</a>
            @endif
            <a href="{{ route('akun-warga.index')}}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('akun-warga*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Akun Warga</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col ml-64">
        <header class="bg-[#94B3C1] h-14 flex items-center justify-end px-10 shadow-sm">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-800 font-extrabold text-sm hover:text-red-600 transition tracking-wider">Logout</button>
            </form>
        </header>

        <main class="p-10">
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-black mb-1">Kelola Data Balita</h1>
                <p class="text-gray-400 text-xl font-medium">Kelola data balita disini!</p>
            </div>

            <div class="bg-white rounded-lg shadow-md border border-gray-100 p-8">
                <div class="flex justify-end mb-6">
                    <button @click="openModal = true; tab = 'identitas'" class="bg-[#007BFF] text-white px-5 py-2 rounded-md font-bold flex items-center gap-2 hover:bg-blue-600 transition text-xs shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Data
                    </button>
                </div>

                @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-center text-[12px]">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-black px-4 py-3">Tanggal Posyandu</th>
                                <th class="border border-black px-4 py-3">Nama Balita</th>
                                <th class="border border-black px-4 py-3">NIK</th>
                                <th class="border border-black px-4 py-3">No.Hp</th>
                                <th class="border border-black px-4 py-3">Alamat</th>
                                <th class="border border-black px-4 py-3">Jenis Kelamin</th>
                                <th class="border border-black px-4 py-3">Nama Orangtua</th>
                                <th class="border border-black px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($balita as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-black px-3 py-3">
                                    {{ \Carbon\Carbon::parse($item->tanggal_posyandu)->format('d-m-Y') }}
                                </td>
                                <td class="border border-black px-3 py-3 font-semibold text-blue-600">
    <a href="{{ route('balita.detail', $item->nik) }}" class="text-blue-600 hover:underline font-semibold">
        {{ $item->nama_balita ?? '-' }}
    </a>
</td>
                                <td class="border border-black px-3 py-3">{{ $item->nik }}</td>
                                <td class="border border-black px-3 py-3">{{ $item->no_hp }}</td>
                                <td class="border border-black px-3 py-3 text-left">{{ $item->alamat ?: '-' }}</td>
                                <td class="border border-black px-3 py-3">{{ $item->jenis_kelamin }}</td>
                               <td class="border border-black px-3 py-3">{{ $item->nama_orangtua ?? '-' }}</td>
                                <td class="border border-black px-3 py-3">
                                    <div class="flex justify-center gap-2">
                                       <button @click="
    openEdit = true;
    editTab = 'identitas';
    editData = {
        id: '{{ $item->id }}',
        nama_balita: '{{ addslashes($item->nama_balita) }}',
        nik: '{{ $item->nik }}',
        no_hp: '{{ $item->no_hp ?? '-' }}',
        jenis_kelamin: '{{ $item->jenis_kelamin ?? '-' }}',
        tanggal_lahir: '{{ $item->tanggal_lahir ?? '-' }}',
        nama_orangtua: '{{ addslashes($item->nama_orangtua ?? '-') }}',
        alamat: '{{ addslashes($item->alamat ?? '-') }}',
        panjang_badan_lahir: '{{ $item->panjang_badan_lahir ?? '-' }}',
        berat_badan_lahir: '{{ $item->berat_badan_lahir ?? '-' }}',
        tanggal_posyandu: '{{ $item->tanggal_posyandu ?? '-' }}',
        berat_badan: '{{ $item->berat_badan ?? '-' }}',
        tinggi_badan: '{{ $item->tinggi_badan ?? '-' }}',
        lingkar_kepala: '{{ $item->lingkar_kepala ?? '-' }}',
        lingkar_lengan: '{{ $item->lingkar_lengan ?? '-' }}',
        umur: '{{ $item->umur ?? '-' }}',
        batuk_terus_menerus: '{{ $item->batuk_terus_menerus ?? 'Tidak' }}',
        demam_lebih_2_minggu: '{{ $item->demam_lebih_2_minggu ?? 'Tidak' }}',
        bb_tidak_naik: '{{ $item->bb_tidak_naik ?? 'Tidak' }}',
        kontak_erat_tb: '{{ $item->kontak_erat_tb ?? 'Tidak' }}',
        asi: '{{ $item->asi ?? 'Tidak' }}',
        mpasi: '{{ $item->mpasi ?? 'Tidak' }}',
        imunisasi: '{{ $item->imunisasi ?? 'Belum Lengkap' }}',
        vitamin_a: '{{ $item->vitamin_a ?? 'Belum' }}',
        obat_cacing: '{{ $item->obat_cacing ?? 'Belum' }}',
        mt_pangan_lokal: '{{ $item->mt_pangan_lokal ?? 'Tidak' }}',
        gejala_sakit: '{{ addslashes($item->gejala_sakit ?? '-') }}',
        rujukan: '{{ $item->rujukan ?? '-' }}'
    };
" class="text-yellow-500 hover:text-yellow-700">✏️</button>

    <form action="{{ route('balita.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin mau hapus data ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:text-red-800 mx-1">
            🗑️
        </button>
    </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border border-black py-10 text-gray-400 italic">Belum ada data balita.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div x-show="openModal" class="fixed inset-0 z-[10000] overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" @click="openModal = false"></div>
            
            <div class="relative bg-white rounded-lg shadow-2xl sm:max-w-2xl w-full overflow-hidden flex flex-col h-[85vh]">
                <form action="{{ route('balita.store') }}" method="POST" class="flex flex-col h-full" id="formTambah">
                    @csrf
                    <div class="px-6 py-4 border-b bg-[#2D6A8E] text-white flex justify-between items-center">
                        <h3 class="text-lg font-bold">Input Data Posyandu Balita</h3>
                        <button type="button" @click="openModal = false" class="text-white hover:text-yellow-400 text-2xl font-bold">&times;</button>
                    </div>

                    <div class="flex bg-gray-100 border-b overflow-x-auto">
    <button type="button"
        @click="tab = 'identitas'"
        :class="tab === 'identitas' ? 'bg-white border-b-2 border-blue-500 text-blue-600 font-bold' : 'text-gray-500'"
        class="px-4 py-3 flex-1 text-[11px] uppercase tracking-wider transition">
        Identitas
    </button>

    <button type="button"
        @click="tab = 'riwayat'"
        :class="tab === 'riwayat' ? 'bg-white border-b-2 border-blue-500 text-blue-600 font-bold' : 'text-gray-500'"
        class="px-4 py-3 flex-1 text-[11px] uppercase tracking-wider transition">
        Riwayat
    </button>

    <button type="button"
        @click="tab = 'tbc'"
        :class="tab === 'tbc' ? 'bg-white border-b-2 border-blue-500 text-blue-600 font-bold' : 'text-gray-500'"
        class="px-4 py-3 flex-1 text-[11px] uppercase tracking-wider transition">
        Skrining TBC
    </button>

     <button type="button" @click="tab='pelayanan'"
        :class="tab==='pelayanan' ? 'bg-white border-b-2 border-blue-500 text-blue-600 font-bold' : 'text-gray-500'"
        class="px-4 py-3 flex-1 text-[11px] uppercase">
        Pelayanan Kesehatan
    </button>
</div>
                    <div class="p-8 flex-1 overflow-y-auto modal-scroll">
                        <div x-show="tab === 'identitas'" class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Nama Lengkap Balita</label>
                                <input type="text" name="nama_balita" required class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">NIK (16 Digit)</label>
                                <input type="text" name="nik" maxlength="16" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">No.Hp</label>
                                <input type="text" name="no_hp" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="w-full border rounded p-2 outline-none">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" required class="w-full border rounded p-2 outline-none">
                            </div>
                            <div class="col-span-2">
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Nama Orang Tua</label>
                                <input type="text" name="nama_orangtua" class="w-full border rounded p-2 outline-none">
                            </div>
                            <div class="col-span-2">
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Alamat Domisili</label>
                                <textarea name="alamat" class="w-full border rounded p-2 outline-none" rows="2"></textarea>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Panjang Badan Lahir (cm)</label>
                                <input type="text" inputmode="decimal" name="panjang_badan_lahir" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Berat Badan Lahir (kg)</label>
                                <input type="text" inputmode="decimal" name="berat_badan_lahir" class="w-full border rounded p-2">
                            </div>
                        </div>

                        <div x-show="tab === 'riwayat'" class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tanggal Posyandu</label>
                                <input type="date" name="tanggal_posyandu" class="w-full border rounded p-2 bg-blue-50">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Berat Sekarang (kg)</label>
                                <input type="text" inputmode="decimal" name="berat_badan" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tinggi Badan (cm)</label>
                                <input type="text" inputmode="decimal" name="tinggi_badan" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Lingkar Kepala (cm)</label>
                                <input type="text" inputmode="decimal" name="lingkar_kepala" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Lingkar Lengan Atas(cm)</label>
                                <input type="text" inputmode="decimal" name="lingkar_lengan" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Umur</label>
                                <input type="text" inputmode="decimal" name="umur" class="w-full border rounded p-2">
                            </div>
                           
                        </div>
                        <div x-show="tab === 'tbc'" class="space-y-4">

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">
            Batuk Terus Menerus
        </label>
        <select name="batuk_terus_menerus" class="w-full border rounded p-2">
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">
            Demam Lebih Dari 2 Minggu
        </label>
        <select name="demam_lebih_2_minggu" class="w-full border rounded p-2">
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">
            Berat Badan Tidak Naik / Turun
        </label>
        <select name="bb_tidak_naik" class="w-full border rounded p-2">
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">
            Kontak Erat Dengan Pasien TB
        </label>
        <select name="kontak_erat_tb" class="w-full border rounded p-2">
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>
</div>
<div x-show="tab === 'pelayanan'" class="space-y-4">

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">
            ASI
        </label>
        <select name="asi" class="w-full border rounded p-2">
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">
            MPASI
        </label>
        <select name="mpasi" class="w-full border rounded p-2">
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">
            Imunisasi
        </label>
        <select name="imunisasi" class="w-full border rounded p-2">
            <option value="Lengkap">Lengkap</option>
            <option value="Belum Lengkap">Belum Lengkap</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">
            Vitamin A
        </label>
        <select name="vitamin_a" class="w-full border rounded p-2">
            <option value="Diberikan">Diberikan</option>
            <option value="Belum">Belum</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">
            Obat Cacing
        </label>
        <select name="obat_cacing" class="w-full border rounded p-2">
            <option value="Diberikan">Diberikan</option>
            <option value="Belum">Belum</option>
        </select>
    </div>

    <div>
        <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">
            MT Pangan Lokal
        </label>
        <select name="mt_pangan_lokal" class="w-full border rounded p-2">
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
        </select>
    </div>

</div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t flex justify-end gap-2">
                        <button type="button" @click="openModal = false" class="px-6 py-2 border rounded text-gray-600 hover:bg-gray-100 transition font-bold uppercase text-[10px]">Batal</button>
                        <button type="submit" class="px-8 py-2 bg-[#2D6A8E] text-white rounded hover:bg-blue-800 shadow-md transition font-bold uppercase text-[10px] tracking-widest">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="openDetail" class="fixed inset-0 z-[10001] overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-black bg-opacity-60 transition-opacity" @click="openDetail = false"></div>
            <div class="relative bg-white rounded-lg shadow-2xl max-w-3xl w-full overflow-hidden border-t-8 border-[#2D6A8E]">
                <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">Informasi Lengkap Balita</h3>
                    <button @click="openDetail = false" class="text-gray-400 hover:text-gray-600 font-bold text-2xl">&times;</button>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-4 max-h-[70vh] overflow-y-auto modal-scroll">
                    <div class="col-span-2 border-b pb-1 mb-2 font-bold text-blue-600 uppercase text-xs">A. Identitas Balita</div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Nama Lengkap</p><p class="text-sm font-bold" x-text="detailData.nama_balita || '-'"></p></div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">NIK</p><p class="text-sm" x-text="detailData.nik || '-'"></p></div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Jenis Kelamin</p><p class="text-sm" x-text="detailData.jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' "></p></div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Tanggal Lahir</p><p class="text-sm" x-text="detailData.tanggal_lahir || '-'"></p></div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Nama Orang Tua</p><p class="text-sm" x-text="detailData.nama_orangtua || '-'"></p></div>
                    
                    <div class="col-span-2 border-b pb-1 mt-4 mb-2 font-bold text-green-600 uppercase text-xs">B. Data Pertumbuhan & Riwayat</div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">BB/TB Sekarang</p><p class="text-sm font-bold" x-text="(detailData.berat_badan || '-') + ' kg / ' + (detailData.tinggi_badan || '-') + ' cm'"></p></div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Lingkar Kepala/Lengan</p><p class="text-sm" x-text="(detailData.lingkar_kepala || '-') + ' cm / ' + (detailData.lingkar_lengan || '-') + ' cm'"></p></div>
                    
                    <div class="col-span-2 border-b pb-1 mt-4 mb-2 font-bold text-red-600 uppercase text-xs">C. Kesehatan & Skrining</div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Gejala Sakit</p><p class="text-sm" x-text="detailData.gejala_sakit || '-'"></p></div>
                    <div><p class="text-gray-400 text-[10px] uppercase font-bold">Rujukan</p><p class="text-sm font-bold text-red-600" x-text="detailData.rujukan || '-'"></p></div>
                </div>
                <div class="px-6 py-4 bg-gray-100 text-right">
                    <button @click="openDetail = false" class="bg-gray-800 text-white px-8 py-2 rounded text-xs font-bold uppercase tracking-widest hover:bg-black transition shadow-lg">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="openEdit" class="fixed inset-0 z-[10000] overflow-y-auto" x-cloak>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-60" @click="openEdit = false"></div>

        <div class="relative bg-white rounded-lg shadow-xl sm:max-w-2xl w-full overflow-hidden flex flex-col h-[85vh]">
            <form x-bind:action="`/balita/update/${editData.id}`" method="POST" id="formEdit" class="flex flex-col h-full">
                @csrf 
                @method('PUT')

                <div class="px-6 py-4 border-b bg-[#2D6A8E] text-white flex justify-between items-center">
                    <h3 class="text-lg font-bold">Edit Data Posyandu Balita</h3>
                    <button type="button" @click="openEdit = false" class="text-white text-2xl font-bold">&times;</button>
                </div>

                <div class="flex bg-gray-100 border-b overflow-x-auto text-[11px] uppercase font-bold tracking-wider">
                    <button type="button" @click="editTab='identitas'" :class="editTab === 'identitas' ? 'bg-white border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'" class="px-4 py-3 flex-1 transition">Identitas</button>
                    <button type="button" @click="editTab='riwayat'" :class="editTab === 'riwayat' ? 'bg-white border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'" class="px-4 py-3 flex-1 transition">Riwayat</button>
                    <button type="button" @click="editTab='tbc'" :class="editTab === 'tbc' ? 'bg-white border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'" class="px-4 py-3 flex-1 transition">Skrining TBC</button>
                    <button type="button" @click="editTab='pelayanan'" :class="editTab === 'pelayanan' ? 'bg-white border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'" class="px-4 py-3 flex-1 transition">Pelayanan</button>
                    <button type="button" @click="editTab='gejala'" :class="editTab === 'gejala' ? 'bg-white border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'" class="px-4 py-3 flex-1 transition">Gejala</button>
                </div>

                <div class="p-6 flex-1 overflow-y-auto modal-scroll space-y-4">

                    {{-- TAB IDENTITAS --}}
                    <div x-show="editTab==='identitas'" class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Nama Lengkap Balita</label>
                            <input type="text" name="nama_balita" x-model="editData.nama_balita" class="border p-2 w-full rounded focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">NIK (16 Digit)</label>
                            <input type="text" name="nik" x-model="editData.nik" class="border p-2 w-full rounded focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">No.Hp</label>
                            <input type="text" name="no_hp" x-model="editData.no_hp" class="border p-2 w-full rounded focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" x-model="editData.jenis_kelamin" class="border p-2 w-full rounded outline-none">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" x-model="editData.tanggal_lahir" class="border p-2 w-full rounded outline-none">
                        </div>
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Nama Orang Tua</label>
                            <input type="text" name="nama_orangtua" x-model="editData.nama_orangtua" class="border p-2 w-full rounded outline-none">
                        </div>
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Alamat Domisili</label>
                            <textarea name="alamat" x-model="editData.alamat" class="border p-2 w-full rounded outline-none" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Panjang Badan Lahir (cm)</label>
                            <input type="text" inputmode="decimal" name="panjang_badan_lahir" x-model="editData.panjang_badan_lahir" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Berat Badan Lahir (kg)</label>
                            <input type="text" inputmode="decimal" name="berat_badan_lahir" x-model="editData.berat_badan_lahir" class="w-full border rounded p-2">
                        </div>
                    </div>

                    {{-- TAB RIWAYAT --}}
                    <div x-show="editTab==='riwayat'" class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tanggal Posyandu</label>
                            <input type="date" name="tanggal_posyandu" x-model="editData.tanggal_posyandu" class="border p-2 w-full rounded bg-blue-50 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Berat Sekarang (kg)</label>
                            <input type="text" name="berat_badan" x-model="editData.berat_badan" class="border p-2 w-full rounded outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tinggi Badan (cm)</label>
                            <input type="text" name="tinggi_badan" x-model="editData.tinggi_badan" class="border p-2 w-full rounded outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Lingkar Kepala (cm)</label>
                            <input type="text" name="lingkar_kepala" x-model="editData.lingkar_kepala" class="border p-2 w-full rounded outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Lingkar Lengan Atas (cm)</label>
                            <input type="text" name="lingkar_lengan" x-model="editData.lingkar_lengan" class="border p-2 w-full rounded outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Umur</label>
                            <input type="text" name="umur" x-model="editData.umur" class="border p-2 w-full rounded outline-none">
                        </div>
                    </div>

                    {{-- TAB SKRINING TBC --}}
                    <div x-show="editTab==='tbc'" class="space-y-4">
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">Batuk Terus Menerus</label>
                            <select name="batuk_terus_menerus" x-model="editData.batuk_terus_menerus" class="w-full border rounded p-2">
                                <option value="Tidak">Tidak</option>
                                <option value="Ya">Ya</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">Demam Lebih Dari 2 Minggu</label>
                            <select name="demam_lebih_2_minggu" x-model="editData.demam_lebih_2_minggu" class="w-full border rounded p-2">
                                <option value="Tidak">Tidak</option>
                                <option value="Ya">Ya</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">Berat Badan Tidak Naik / Turun</label>
                            <select name="bb_tidak_naik" x-model="editData.bb_tidak_naik" class="w-full border rounded p-2">
                                <option value="Tidak">Tidak</option>
                                <option value="Ya">Ya</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-2">Kontak Erat Dengan Pasien TB</label>
                            <select name="kontak_erat_tb" x-model="editData.kontak_erat_tb" class="w-full border rounded p-2">
                                <option value="Tidak">Tidak</option>
                                <option value="Ya">Ya</option>
                            </select>
                        </div>
                    </div>

                    {{-- TAB PELAYANAN --}}
                    <div x-show="editTab==='pelayanan'" class="space-y-4">
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">ASI</label>
                            <select name="asi" x-model="editData.asi" class="w-full border rounded p-2">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">MPASI</label>
                            <select name="mpasi" x-model="editData.mpasi" class="w-full border rounded p-2">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Imunisasi</label>
                            <select name="imunisasi" x-model="editData.imunisasi" class="w-full border rounded p-2">
                                <option value="Lengkap">Lengkap</option>
                                <option value="Belum Lengkap">Belum Lengkap</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Vitamin A</label>
                            <select name="vitamin_a" x-model="editData.vitamin_a" class="w-full border rounded p-2">
                                <option value="Diberikan">Diberikan</option>
                                <option value="Belum">Belum</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Obat Cacing</label>
                            <select name="obat_cacing" x-model="editData.obat_cacing" class="w-full border rounded p-2">
                                <option value="Diberikan">Diberikan</option>
                                <option value="Belum">Belum</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">MT Pangan Lokal</label>
                            <select name="mt_pangan_lokal" x-model="editData.mt_pangan_lokal" class="w-full border rounded p-2">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                    </div>

                    {{-- TAB GEJALA --}}
                    <div x-show="editTab==='gejala'" class="space-y-4">
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Detail Gejala Sakit</label>
                            <textarea name="gejala_sakit" x-model="editData.gejala_sakit" class="border p-2 w-full rounded outline-none" rows="3"></textarea>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase text-gray-400 block mb-1">Tindak Lanjut Rujukan</label>
                            <select name="rujukan" x-model="editData.rujukan" class="border p-2 w-full rounded outline-none">
                                <option value="-">- Tidak Ada Rujukan -</option>
                                <option value="Puskesmas">Rujuk ke Puskesmas</option>
                                <option value="Rumah Sakit">Rujuk ke Rumah Sakit</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="px-6 py-4 bg-gray-50 border-t flex justify-end items-center gap-2">
                    <button type="button" @click="openEdit=false" class="px-4 py-2 border rounded font-bold uppercase text-[10px] text-gray-600 hover:bg-gray-100 transition">Batal</button>
                    <a :href="`/balita/create-riwayat/${editData.nik}`" class="bg-blue-600 text-white px-4 py-2 rounded text-[10px] font-bold uppercase tracking-wider hover:bg-blue-700 transition shadow-sm">+ Riwayat Baru</a>
                    <button type="submit" class="px-6 py-2 bg-[#2D6A8E] text-white rounded font-bold uppercase text-[10px] tracking-wider hover:bg-blue-800 transition shadow-md">Update Data</button>
                </div>

            </form>
        </div>
    </div>
</div>

    <script>
        const handleFormSubmit = (e) => {
            const inputs = e.target.querySelectorAll('input[type="text"], textarea');
            inputs.forEach(input => {
                if (!input.value.trim() && input.name !== '_token' && input.name !== '_method') {
                    input.value = '-';
                }
            });
        };

        document.addEventListener('DOMContentLoaded', function () {
            const formTambah = document.getElementById('formTambah');
            if (formTambah) {
                formTambah.addEventListener('submit', handleFormSubmit);
            }

            const formEdit = document.getElementById('formEdit');
            if (formEdit) {
                formEdit.addEventListener('submit', handleFormSubmit);
            }
        });
    </script>

</body>
</html>