<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Ibu Hamil - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tab-active {
            border-bottom: 3px solid #2D6A8E;
            color: #2D6A8E;
        }
    </style>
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
            <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request('dashboard') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Beranda</a>
            @if(session('role') == 'superadmin')
            
            @endif
            <a href="{{ route('balita') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('balita*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Balita</a>
            <a href="{{ route('remaja') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('remaja*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Remaja </a>
            <a href="{{ route('dewasa') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition">Kelola Data Dewasa</a>
            <a href="{{ route('ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('ibuhamil*') ? 'border-l-4 border-yellow-400 bg-[#D9D9D9] text-black font-bold' : '' }}">Kelola Data Ibu Hamil</a>
            <a href="{{ route('lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('lansia*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Data Lansia</a>
            <a href="{{ route('laporan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('laporan*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Laporan</a>
            @if(auth()->user()->role == 'superadmin')
        <a href="{{ route('kelola.akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">
            Kelola Akun Kader
        </a>
    @endif
            <a href="{{ route('akun-warga.index')}}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('akun-warga*') ? 'border-1-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Akun Warga</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col ml-64">
        <header class="bg-[#94B3C1] h-14 flex items-center justify-end px-10 shadow-sm">
            <a href="{{ route('logout') }}" class="text-red-800 font-extrabold text-sm hover:text-red-600 transition tracking-wider">Logout</a>
        </header>

        <main class="p-10">
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-black mb-1">Kelola Data Ibu Hamil</h1>
                <p class="text-gray-400 text-xl font-medium">Kelola data Ibu Hamil disini!</p>
            </div>

            <div class="bg-white rounded-lg shadow-md border border-gray-100 p-8">
                <div class="flex justify-end mb-6">
                    <button onclick="openModal('modalTambah')" class="bg-[#007BFF] hover:bg-blue-600 text-white px-5 py-2 rounded-md font-bold flex items-center gap-2 transition text-xs shadow-sm">
                        <span>+</span> Tambah Data
                    </button>
                </div>

                <div class="overflow-x-auto">
                  <table class="w-full border-collapse border border-black text-center text-sm">
    <thead>
        <tr class="bg-gray-200">
            <th class="border border-black p-3 font-bold">Tanggal Posyandu</th>
            <th class="border border-black p-3 font-bold">Nama</th>
            <th class="border border-black p-3 font-bold">Nama Suami</th>
            <th class="border border-black p-3 font-bold">NIK</th>
            <th class="border border-black p-3 font-bold">Alamat</th>
            <th class="border border-black p-3 font-bold">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($ibuhamil as $item)
        <tr class="hover:bg-gray-50 transition">

            <!-- TANGGAL POSYANDU -->
            <td class="border border-black p-3">
                {{ $item->tanggal_posyandu
                    ? \Carbon\Carbon::parse($item->tanggal_posyandu)->format('d-m-Y')
                    : '-' }}
            </td>

            <!-- NAMA -->
            <td class="border border-black p-3 font-bold text-blue-600">
                <a href="{{ route('ibuhamil.detail', $item->id) }}"
                   class="hover:underline">
                    {{ $item->nama }}
                </a>
            </td>

            <!-- NAMA SUAMI -->
            <td class="border border-black p-3">
                {{ $item->nama_suami ?? '-' }}
            </td>

            <!-- NIK -->
            <td class="border border-black p-3">
                {{ $item->nik }}
            </td>

            <!-- ALAMAT -->
            <td class="border border-black p-3">
                {{ $item->alamat ?? '-' }}
            </td>

            <!-- AKSI -->
            <td class="border border-black p-3">
                <div class="flex justify-center items-center gap-3">

                  <button
                    type="button"
                    data-item='@json($item)'
                    class="btn-edit text-yellow-500 hover:text-yellow-700 text-lg">
                    ✏️
                </button>

                    <form action="{{ route('ibuhamil.destroy', $item->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus data?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="text-red-500 hover:text-red-700 text-lg">
                            🗑️
                        </button>
                    </form>

                </div>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="6"
                class="border border-black p-5 text-center text-gray-500 italic">
                Belum ada data ibu hamil
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
                    </table>
                </div>
            </div>
        </main>
    </div>

   <div id="modalTambah" class="fixed inset-0 z-[10001] hidden items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 overflow-hidden">
            <div class="bg-[#2D6A8E] p-4 text-white flex justify-between items-center">
                <h2 class="text-lg font-bold">Tambah Data Ibu Hamil</h2>
                <button onclick="closeModal('modalTambah')" class="text-2xl leading-none hover:text-yellow-400">&times;</button>
            </div>

            <div class="flex border-b text-[11px] font-bold uppercase tracking-wider bg-gray-50">
                <button type="button" onclick="showTab('identitas')" id="btn-identitas" class="flex-1 py-3 text-center tab-active border-r">Identitas</button>
                <button type="button" onclick="showTab('riwayat')" id="btn-riwayat" class="flex-1 py-3 text-center border-r hover:bg-gray-100 transition">Riwayat</button>
                <button type="button" onclick="showTab('skrining')" id="btn-skrining" class="flex-1 py-3 text-center hover:bg-gray-100 transition">Skrining TB</button>
            </div>

            <form action="{{ route('ibuhamil.store') }}" method="POST" class="p-6">
                @csrf
                
                <div id="tab-identitas" class="tab-panel grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block font-bold mb-1 text-gray-600">Nama Lengkap Ibu</label>
                        <input type="text" name="nama" required class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">NIK (16 Digit)</label>
                        <input type="text" name="nik" required maxlength="16" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">No.Hp</label>
                        <input type="text" name="no_hp" required maxlength="12" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" required class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Nama Suami</label>
                        <input type="text" name="nama_suami" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Hamil Anak Ke-</label>
                        <input type="number" name="hamil_ke" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Tinggi Badan (cm)</label>
                        <input type="text" name="tinggi_badan" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Usia Kehamilan (Minggu)</label>
                        <input type="text" name="usia_kehamilan" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="col-span-2">
                        <label class="block font-bold mb-1 text-gray-600">Alamat Domisili</label>
                        <textarea name="alamat" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none" rows="2"></textarea>
                    </div>
                </div>

                <div id="tab-riwayat" class="tab-panel hidden grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Tanggal Posyandu</label>
                        <input type="date" name="tanggal_posyandu" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Berat Badan (kg)</label>
                        <input type="text" name="berat_badan" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Lingkar Lengan Atas</label>
                        <input type="text" name="lingkar_lengan_atas" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Tekanan Darah</label>
                        <input type="text" name="tekanan_darah" placeholder="120/80" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Tablet Tambah Darah </label>
                        <input type="text" name="tablet_tambah_darah" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">MT Bumil KEK</label>
                        <select name="bumil_kek" class="w-full border border-gray-300 rounded p-2">
                            <option value="tidak">Tidak</option>
                            <option value="ya">Ya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Kelas Ibu Hamil</label>
                        <select name="kelas_ibu" class="w-full border border-gray-300 rounded p-2">
                            <option value="ikut">Ikut</option>
                            <option value="tidak">Tidak Ikut</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-600">Rujuk</label>
                        <input type="text" name="rujuk" placeholder="Ke RS mana?" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div class="col-span-2">
                        <label class="block font-bold mb-1 text-gray-600">Edukasi </label>
                        <textarea name="edukasi" class="w-full border border-gray-300 rounded p-2" rows="2"></textarea>
                    </div>
                </div>

                <div id="tab-skrining" class="tab-panel hidden space-y-3">
                    <p class="text-red-600 italic font-medium">Tandai jika ibu hamil mengalami kondisi berikut:</p>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="skrining_tb[]" value="batuk" class="w-5 h-5">
                            <span class="text-gray-700">Batuk terus menerus</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="skrining_tb[]" value="demam" class="w-5 h-5">
                            <span class="text-gray-700">Demam lebih dari 2 minggu</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="skrining_tb[]" value="bb_turun" class="w-5 h-5">
                            <span class="text-gray-700">BB tidak naik atau turun</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="skrining_tb[]" value="kontak_tb" class="w-5 h-5">
                            <span class="text-gray-700">Ada kontak erat dengan pasien TB</span>
                        </label>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3 border-t pt-5">
                    <button type="button" onclick="closeModal('modalTambah')" class="px-6 py-2 bg-gray-200 rounded font-bold hover:bg-gray-300 transition uppercase text-xs">Batal</button>
                    <button type="submit" class="px-6 py-2 bg-[#2D6A8E] text-white rounded font-bold hover:bg-[#1e4a63] transition shadow-md uppercase text-xs">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

 <div id="modalEdit" class="fixed inset-0 z-[10001] hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 overflow-hidden">
        <div class="bg-yellow-500 p-4 text-white flex justify-between items-center">
            <h2 class="text-lg font-bold">Edit Data Ibu Hamil</h2>
            <button onclick="closeModal('modalEdit')" class="text-2xl leading-none hover:text-black">&times;</button>
        </div>

        <div class="flex border-b text-[11px] font-bold uppercase tracking-wider bg-gray-50">
            <button type="button" onclick="showTabEdit('identitas')" id="btn-edit-identitas" class="flex-1 py-3 text-center tab-active border-r">Identitas</button>
            <button type="button" onclick="showTabEdit('riwayat')" id="btn-edit-riwayat" class="flex-1 py-3 text-center border-r hover:bg-gray-100 transition">Riwayat</button>
            <button type="button" onclick="showTabEdit('skrining')" id="btn-edit-skrining" class="flex-1 py-3 text-center hover:bg-gray-100 transition">Skrining TB</button>
        </div>

        <form id="formEdit" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div id="tab-edit-identitas" class="tab-panel-edit grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block font-bold mb-1 text-gray-600">Nama Lengkap Ibu</label>
                    <input type="text" name="nama" id="edit_nama" required class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">NIK (16 Digit)</label>
                    <input type="text" name="nik" id="edit_nik" required maxlength="16" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">No.Hp</label>
                    <input type="text" name="no_hp" id="edit_no_hp" required maxlength="12" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" required class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Nama Suami</label>
                    <input type="text" name="nama_suami" id="edit_nama_suami" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Hamil Anak Ke-</label>
                    <input type="number" name="hamil_ke" id="edit_hamil_ke" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Tinggi Badan (cm)</label>
                    <input type="text" name="tinggi_badan" id="edit_tinggi_badan" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Usia Kehamilan (Minggu)</label>
                    <input type="text" name="usia_kehamilan" id="edit_usia_kehamilan" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div class="col-span-2">
                    <label class="block font-bold mb-1 text-gray-600">Alamat Domisili</label>
                    <textarea name="alamat" id="edit_alamat" class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-yellow-500 outline-none" rows="2"></textarea>
                </div>
            </div>

            <div id="tab-edit-riwayat" class="tab-panel-edit hidden grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Tanggal Posyandu</label>
                    <input type="date" name="tanggal_posyandu" id="edit_tanggal_posyandu" class="w-full border border-gray-300 rounded p-2">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Berat Badan (kg)</label>
                    <input type="text" name="berat_badan" id="edit_berat_badan" class="w-full border border-gray-300 rounded p-2">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Lingkar Lengan Atas (cm)</label>
                    <input type="text" name="lingkar_lengan_atas" id="edit_lingkar_lengan_atas" class="w-full border border-gray-300 rounded p-2">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Tekanan Darah</label>
                    <input type="text" name="tekanan_darah" id="edit_tekanan_darah" placeholder="120/80" class="w-full border border-gray-300 rounded p-2">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Tablet Tambah Darah</label>
                    <input type="text" name="tablet_tambah_darah" id="edit_tablet_tambah_darah" class="w-full border border-gray-300 rounded p-2">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">MT Bumil KEK</label>
                    <select name="bumil_kek" id="edit_bumil_kek" class="w-full border border-gray-300 rounded p-2">
                        <option value="tidak">Tidak</option>
                        <option value="ya">Ya</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Kelas Ibu Hamil</label>
                    <select name="kelas_ibu" id="edit_kelas_ibu" class="w-full border border-gray-300 rounded p-2">
                        <option value="ikut">Ikut</option>
                        <option value="tidak">Tidak Ikut</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1 text-gray-600">Rujuk</label>
                    <input type="text" name="rujuk" id="edit_rujuk" placeholder="Ke RS mana?" class="w-full border border-gray-300 rounded p-2">
                </div>
                <div class="col-span-2">
                    <label class="block font-bold mb-1 text-gray-600">Edukasi</label>
                    <textarea name="edukasi" id="edit_edukasi" class="w-full border border-gray-300 rounded p-2" rows="2"></textarea>
                </div>
            </div>

            <div id="tab-edit-skrining" class="tab-panel-edit hidden space-y-3">
                <p class="text-red-600 italic font-medium">Tandai jika ibu hamil mengalami kondisi berikut:</p>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-yellow-50 cursor-pointer transition">
                        <input type="checkbox" name="skrining_tb[]" value="batuk" id="edit_skrining_batuk" class="w-5 h-5">
                        <span class="text-gray-700">Batuk terus menerus</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-yellow-50 cursor-pointer transition">
                        <input type="checkbox" name="skrining_tb[]" value="demam" id="edit_skrining_demam" class="w-5 h-5">
                        <span class="text-gray-700">Demam lebih dari 2 minggu</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-yellow-50 cursor-pointer transition">
                        <input type="checkbox" name="skrining_tb[]" value="bb_turun" id="edit_skrining_bb" class="w-5 h-5">
                        <span class="text-gray-700">BB tidak naik atau turun</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-yellow-50 cursor-pointer transition">
                        <input type="checkbox" name="skrining_tb[]" value="kontak_tb" id="edit_skrining_kontak" class="w-5 h-5">
                        <span class="text-gray-700">Ada kontak erat dengan pasien TB</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t pt-5">
                <button type="button" onclick="closeModal('modalEdit')" class="px-6 py-2 bg-gray-200 rounded font-bold hover:bg-gray-300 transition uppercase text-xs">Batal</button>
                <button type="submit" class="px-6 py-2 bg-yellow-500 text-white rounded font-bold hover:bg-yellow-600 transition shadow-md uppercase text-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<!-- ================= MODAL DETAIL (TAMBAHAN, JANGAN HAPUS YANG LAIN) ================= -->
<div id="modalDetail" class="fixed inset-0 z-[10001] hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 overflow-hidden">
        
        <!-- HEADER -->
        <div class="bg-[#94B3C1] p-4 flex justify-between items-center">
            <h2 class="text-lg font-bold text-black">Informasi Lengkap Ibu Hamil</h2>
            <button onclick="closeModal('modalDetail')" class="text-xl font-bold">&times;</button>
        </div>
        <div class="p-6 text-sm space-y-6">
            <div>
                <h3 class="font-bold text-blue-600 mb-2">A. IDENTITAS IBU</h3>
                <div class="grid grid-cols-2 gap-3">
                    <p><b>Nama:</b> <span id="detail_nama"></span></p>
                    <p><b>NIK:</b> <span id="detail_nik"></span></p>
                    <p><b>No.Hp:</b> <span id="detail_no_hp"></span></p>
                    <p><b>Tanggal Lahir:</b> <span id="detail_tanggal_lahir"></span></p>
                    <p><b>Nama Suami:</b> <span id="detail_suami"></span></p>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-green-600 mb-2">B. DATA KEHAMILAN</h3>
                <div class="grid grid-cols-2 gap-3">
                    <p><b>Tanggal Posyandu:</b> <span id="detail_tanggal_posyandu"></span></p>
                    <p><b>Berat Badan:</b> <span id="detail_berat_badan"></span></p>
                    <p><b>Lingkar Lengan Atas:</b> <span id="detail_lingkar_lengan_atas"></span></p>
                    <p><b>Tablet Tambah Darah:</b> <span id="detail_tambah_darah"></span></p>
                </div>
            </div>
            <div>
                <h3 class="font-bold text-red-600 mb-2">C. SKRINING</h3>
                <p id="detail_skrining"></p>
            </div>

            <div class="flex justify-end">
                <button onclick="closeModal('modalDetail')" 
                    class="bg-[#2D6A8E] text-white px-5 py-2 rounded font-bold">
                    TUTUP
                </button>
            </div>

        </div>
    </div>
</div>
   <script>
        // ==========================================
        // MAIN MODAL FUNCTIONS (TAMBAH, EDIT, DETAIL)
        // ==========================================
        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (id === 'modalTambah') {
                showTab('identitas');
            }
            if (id === 'modalEdit') {
                showTabEdit('identitas');
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // ==========================================
        // TAB FUNCTIONS (MODAL TAMBAH)
        // ==========================================
        function showTab(tabName) {
            // Sembunyikan semua panel tambah
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.add('hidden');
            });

            // Tampilkan panel yang dipilih
            const targetPanel = document.getElementById('tab-' + tabName);
            if (targetPanel) targetPanel.classList.remove('hidden');

            // Update status aktif tombol tab
            const tabs = ['identitas', 'riwayat', 'skrining'];
            tabs.forEach(t => {
                const btn = document.getElementById('btn-' + t);
                if (btn) {
                    if (t === tabName) {
                        btn.classList.add('tab-active');
                        btn.classList.remove('hover:bg-gray-100');
                    } else {
                        btn.classList.remove('tab-active');
                        btn.classList.add('hover:bg-gray-100');
                    }
                }
            });
        }

        // ==========================================
        // TAB FUNCTIONS (MODAL EDIT)
        // ==========================================
        function showTabEdit(tabName) {
            // Sembunyikan semua panel edit
            document.querySelectorAll('.tab-panel-edit').forEach(panel => {
                panel.classList.add('hidden');
            });

            // Tampilkan panel edit yang dipilih
            const targetPanel = document.getElementById('tab-edit-' + tabName);
            if (targetPanel) targetPanel.classList.remove('hidden');

            // Update status aktif tombol tab edit
            const tabs = ['identitas', 'riwayat', 'skrining'];
            tabs.forEach(t => {
                const btn = document.getElementById('btn-edit-' + t);
                if (btn) {
                    if (t === tabName) {
                        btn.classList.add('tab-active');
                        btn.classList.remove('hover:bg-gray-100');
                    } else {
                        btn.classList.remove('tab-active');
                        btn.classList.add('hover:bg-gray-100');
                    }
                }
            });
        }

        // ==========================================
        // DETAIL MODAL LOGIC
        // ==========================================
        function openDetailModal(data) {
            document.getElementById('detail_nama').innerText = data.nama || '-';
            document.getElementById('detail_nik').innerText = data.nik || '-';
            document.getElementById('detail_no_hp').innerText = data.no_hp || '-';
            document.getElementById('detail_tanggal_lahir').innerText = data.tanggal_lahir || '-';
            document.getElementById('detail_suami').innerText = data.nama_suami || '-';
            document.getElementById('detail_tanggal_posyandu').innerText = data.tanggal_posyandu || '-';
            document.getElementById('detail_berat_badan').innerText = data.berat_badan || '-';
            document.getElementById('detail_lingkar_lengan_atas').innerText = data.lingkar_lengan_atas || '-';
            document.getElementById('detail_tambah_darah').innerText = data.tablet_tambah_darah || '-';

            let hasil = '-';
            try {
                let skrining = typeof data.skrining_tb === 'string'
                    ? JSON.parse(data.skrining_tb)
                    : (data.skrining_tb || []);

                hasil = skrining.length ? skrining.join(', ') : '-';
            } catch(e) {
                hasil = '-';
            }

            document.getElementById('detail_skrining').innerText = hasil;
            openModal('modalDetail');
        }
        function openEditModal(data) {
            showTabEdit('identitas');

            // Isi data Identitas
            document.getElementById('edit_nama').value = data.nama || '';
            document.getElementById('edit_nik').value = data.nik || '';
            document.getElementById('edit_no_hp').value = data.no_hp || '';
            document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir || '';
            document.getElementById('edit_nama_suami').value = data.nama_suami || '';
            document.getElementById('edit_hamil_ke').value = data.hamil_ke || '';
            document.getElementById('edit_tinggi_badan').value = data.tinggi_badan || '';
            document.getElementById('edit_usia_kehamilan').value = data.usia_kehamilan || '';
            document.getElementById('edit_alamat').value = data.alamat || '';

            // Isi data Riwayat
            document.getElementById('edit_tanggal_posyandu').value = data.tanggal_posyandu || '';
            document.getElementById('edit_berat_badan').value = data.berat_badan || '';
            document.getElementById('edit_lingkar_lengan_atas').value = data.lingkar_lengan_atas || '';
            document.getElementById('edit_tekanan_darah').value = data.tekanan_darah || '';
            document.getElementById('edit_tablet_tambah_darah').value = data.tablet_tambah_darah || '';
            document.getElementById('edit_bumil_kek').value = data.bumil_kek || 'tidak';
            document.getElementById('edit_kelas_ibu').value = data.kelas_ibu || 'ikut';
            document.getElementById('edit_rujuk').value = data.rujuk || '';
            document.getElementById('edit_edukasi').value = data.edukasi || '';
            
            // Reset & Isi Checkbox Skrining
            document.querySelectorAll('#modalEdit input[name="skrining_tb[]"]').forEach(cb => cb.checked = false);
            if (data.skrining_tb) {
                let skrining = typeof data.skrining_tb === 'string' ? JSON.parse(data.skrining_tb) : data.skrining_tb;
                if (skrining.includes('batuk')) document.getElementById('edit_skrining_batuk').checked = true;
                if (skrining.includes('demam')) document.getElementById('edit_skrining_demam').checked = true;
                if (skrining.includes('bb_turun')) document.getElementById('edit_skrining_bb').checked = true;
                if (skrining.includes('kontak_tb')) document.getElementById('edit_skrining_kontak').checked = true;
            }
            
            // Atur URL Action Form Edit
            document.getElementById('formEdit').action = "{{ url('ibuhamil') }}/" + data.id; 
            openModal('modalEdit');
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-edit').forEach(button => {
                button.addEventListener('click', function() {
                    const itemData = JSON.parse(this.getAttribute('data-item'));
                    openEditModal(itemData);
                });
            });
        });
    </script>
    
</body>
</html>