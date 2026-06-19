<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Dewasa - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex min-h-screen bg-white font-sans text-sm">

    <aside class="w-64 bg-[#2D6A8E] text-white flex flex-col shadow-xl fixed h-full z-[9999]">
        <div class="p-8 text-center border-b border-[#3479A1]/30">
            <a href="{{ url('/profil/edit') }}" class="block group cursor-pointer transition-all duration-300">
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-2 flex items-center justify-center group-hover:ring-4 group-hover:ring-yellow-400 transition-all shadow-lg text-gray-300 group-hover:text-[#2D6A8E]">
                    <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <p class="font-bold text-lg capitalize group-hover:text-yellow-400">{{ Auth::user()->name }}</p>
                <span class="text-[10px] text-[#94B3C1] italic group-hover:text-white transition-colors">Klik untuk Edit</span>
            </a>
        </div>
        <nav class="flex-grow py-4">
            <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('dashboard') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Beranda</a>
            <a href="{{ route('balita') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition">Kelola Data Balita</a>
           <a href="{{ route('remaja') }}"
class="block py-3 px-6 hover:bg-[#3479A1] transition
{{ request()->is('remaja*') ? 'bg-[#D9D9D9] text-black font-bold border-l-4 border-yellow-400' : '' }}">
    Kelola Data Remaja
</a>

<a href="{{ route('dewasa') }}"
class="block py-3 px-6 hover:bg-[#3479A1] transition
{{ request()->is('dewasa*') ? 'bg-[#D9D9D9] text-black font-bold border-l-4 border-yellow-400' : '' }}">
    Kelola Data Dewasa
</a>
            <a href="{{ route('ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition">Kelola Data Ibu Hamil</a>
            <a href="{{ route('lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition">Kelola Data Lansia</a>
            <a href="{{ route('laporan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition">Kelola Laporan</a>
            @if(auth()->user()->role == 'superadmin')
                <a href="{{ route('kelola.akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition {{ request()->is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50 font-bold' : '' }}">Kelola Akun Kader</a>
            @endif
            <a href="{{ route('akun-warga.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] transition">Kelola Akun Warga</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col ml-64" x-data="{ 
        openAdd: false, 
        openEdit: false,
        activeTab: 'identitas',
        editData: {
            id: '', nama: '', nik: '', tanggal_lahir: '', jenis_kelamin: '', nama_orangtua: '', alamat: '', 
            tanggal_posyandu: '', berat_badan: '', tinggi_badan: '', lingkar_perut: '', tekanan_darah: '',
            _tb: {}, tbc: {}, riwayat_keluarga: {}, wawancara_faktor_resiko: ''
        }
    }">
        <header class="bg-[#94B3C1] h-14 flex items-center justify-end px-10 shadow-sm">
            <a href="{{ route('logout') }}" class="text-red-800 font-extrabold text-sm hover:text-red-600 transition tracking-wider">Logout</a>
        </header>

        <main class="p-10">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-500 text-white rounded-md shadow-lg font-bold italic">{{ session('success') }}</div>
            @endif

            <div class="mb-10">
                <h1 class="text-4xl font-bold text-black mb-1">Kelola Data Dewasa</h1>
                <p class="text-gray-400 text-xl font-medium">Kelola data disini!</p>
            </div>

            <div class="bg-white rounded-lg shadow-md border border-gray-100 p-8">
                <div class="flex justify-end mb-6">
                    <button @click="openAdd = true; activeTab = 'identitas'; $nextTick(() => $refs.addForm.reset())" class="bg-[#007BFF] hover:bg-blue-600 text-white px-5 py-2 rounded-md font-bold flex items-center gap-2 transition text-xs shadow-sm">
                        <span>+</span> Tambah Data
                    </button>
                </div>

                <div x-show="openAdd" x-cloak class="fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 backdrop-blur-sm">
                    <div class="bg-white rounded-lg w-[95vw] max-w-5xl shadow-2xl overflow-hidden">
                        <div class="bg-[#2D6A8E] text-white px-6 py-4 flex justify-between items-center">
                            <h2 class="text-lg font-bold uppercase tracking-wide">Input Data Posyandu Dewasa</h2>
                            <button @click="openAdd = false" class="text-white hover:text-gray-200 text-2xl">&times;</button>
                        </div>
                        <div class="flex flex-wrap border-b border-gray-200 bg-gray-50">
                            <template x-for="tab in ['identitas', 'riwayat', 'skrining kesehatan', 'skrining indera', 'wawancara faktor resiko']">
                                <button type="button" @click="activeTab = tab" 
                                    :class="activeTab === tab ? 'text-[#007BFF] border-b-2 border-[#007BFF] bg-white' : 'text-gray-400'"
                                    class="px-6 py-3 font-bold text-xs uppercase tracking-wider transition-all whitespace-nowrap"
                                    x-text="tab"></button>
                            </template>
                        </div>
                        <form x-ref="addForm" action="{{ route('dewasa.store') }}" method="POST">
                            @csrf
                            <div class="p-8 max-h-[70vh] overflow-y-auto">
                                <div x-show="activeTab === 'identitas'" class="space-y-5">
                                    <div>
                                        <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">Nama Lengkap</label>
                                        <input type="text" name="nama" class="w-full border border-gray-300 p-2.5 rounded-md outline-none focus:ring-1 focus:ring-blue-500" required>
                                    </div>
                                    <div class="grid grid-cols-2 gap-6">
                                        <div>
                                            <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">NIK (16 Digit)</label>
                                            <input type="text" name="nik" class="w-full border border-gray-300 p-2.5 rounded-md outline-none focus:ring-1 focus:ring-blue-500" required>
                                        </div>
                                        <div>
                                            <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">Jenis Kelamin</label>
                                            <select name="jenis_kelamin" class="w-full border border-gray-300 p-2.5 rounded-md bg-gray-50 outline-none focus:ring-1 focus:ring-blue-500">
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">Status Menikah</label>
                                            <select name="status_menikah" class="w-full border border-gray-300 p-2.5 rounded-md bg-gray-50 outline-none focus:ring-1 focus:ring-blue-500">
                                                <option value="ya">Ya</option>
                                                <option value="tidak">Tidak</option>
                                                <option value="belum">Belum</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">No.Hp</label>
                                            <input type="text" name="no_hp" class="w-full border border-gray-300 p-2.5 rounded-md outline-none focus:ring-1 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-6">
                                        <div>
                                            <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">Tanggal Lahir</label>
                                            <input type="date" name="tanggal_lahir" class="w-full border border-gray-300 p-2.5 rounded-md outline-none focus:ring-1 focus:ring-blue-500" required>
                                        </div>
                                        <div>
                                            <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">Nama Orang Tua</label>
                                            <input type="text" name="nama_orangtua" class="w-full border border-gray-300 p-2.5 rounded-md outline-none focus:ring-1 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-[11px] font-bold text-gray-400 uppercase">Alamat Domisili</label>
                                        <textarea name="alamat" rows="3" class="w-full border border-gray-300 p-2.5 rounded-md outline-none resize-none focus:ring-1 focus:ring-blue-500"></textarea>
                                    </div>
                                </div>
                                <div x-show="activeTab === 'riwayat'" class="grid grid-cols-2 gap-4">
                                    <div class="col-span-2">
                                        <label class="text-[11px] font-bold text-gray-400 uppercase">Tanggal Posyandu</label>
                                        <input type="date" name="tanggal_posyandu" class="border p-2.5 w-full rounded-md outline-none focus:ring-1 focus:ring-blue-500">
                                    </div>
                                    <div><label class="text-[11px] font-bold text-gray-400 uppercase">Berat Badan (kg)</label><input type="text" name="berat_badan" class="border p-2.5 w-full rounded-md outline-none"></div>
                                    <div><label class="text-[11px] font-bold text-gray-400 uppercase">Tinggi Badan (cm)</label><input type="text" name="tinggi_badan" class="border p-2.5 w-full rounded-md outline-none"></div>
                                    <div><label class="text-[11px] font-bold text-gray-400 uppercase">Lingkar Perut (cm)</label><input type="text" name="lingkar_perut" class="border p-2.5 w-full rounded-md outline-none"></div>
                                    <div><label class="text-[11px] font-bold text-gray-400 uppercase">Tekanan Darah</label><input type="text" name="tekanan_darah" placeholder="120/80" class="border p-2.5 w-full rounded-md outline-none"></div>
                                </div> {{-- Penutup tab riwayat yang benar --}}

                                {{-- PENGAMAN: Definisikan array pertanyaan agar form Edit tidak Undefined --}}
                               @php
    // Ganti atau pastikan blok @php paling atas file berisi ini:
    
    if (!isset($pertanyaan)) {
        $pertanyaan = [
            'gula_darah' => 'Apakah kadar gula darah tinggi?',
            'kolesterol' => 'Apakah kadar kolesterol tinggi?',
            'asam_urat' => 'Apakah kadar asam urat tinggi?'
        ];
    }

    // Mengisi variabel $pertanyaan_kesehatan dengan data yang sama sebagai cadangan aman
    if (!isset($pertanyaan_kesehatan)) {
        $pertanyaan_kesehatan = $pertanyaan;
    }

    if (!isset($tbc_ques)) {
        $tbc_ques = [
            'batuk' => 'Apakah batuk terus menerus?', 
            'demam' => 'Apakah demam > 2 minggu?', 
            'kontak' => 'Apakah kontak erat pasien TB?', 
            'bb_turun' => 'Apakah berat badan tidak naik atau turun?'
        ]; 
    }

    if (!isset($penyakit)) {
        $penyakit = ['Hipertensi', 'DM', 'Stroke', 'Jantung', 'Asma', 'Kanker', 'Kolesterol'];
    }
@endphp
                            {{-- TAB SKRINING KESEHATAN --}}
<div x-show="activeTab === 'skrining kesehatan'" class="space-y-8">

    {{-- RIWAYAT KELUARGA --}}
    <div>
        <p class="text-[11px] font-bold text-[#2D6A8E] uppercase border-b-2 border-[#2D6A8E]/20 pb-2 mb-4">
            A. Riwayat Keluarga
        </p>

        <div class="space-y-3">
            @php
                $riwayatKeluarga = [
                    'hipertensi' => 'Hipertensi',
                    'dm' => 'DM',
                    'stroke' => 'Stroke',
                    'jantung' => 'Jantung',
                    'asma' => 'Asma',
                    'kanker' => 'Kanker',
                    'kolesterol' => 'Kolesterol Tinggi'
                ];
                
            @endphp

            @foreach($riwayatKeluarga as $key => $label)
            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <label class="text-xs font-semibold text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="riwayat_keluarga[{{ $key }}]"
                               value="Y"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Ya</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="riwayat_keluarga[{{ $key }}]"
                               value="T"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Tidak</span>
                    </label>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- PERILAKU BERESIKO --}}
    <div>
        <p class="text-[11px] font-bold text-[#2D6A8E] uppercase border-b-2 border-[#2D6A8E]/20 pb-2 mb-4">
            B. Perilaku Beresiko Diri
        </p>

        <div class="space-y-3">
            @php
                $perilakuResiko = [
                    'hipertensi' => 'Hipertensi',
                    'dm' => 'DM',
                    'stroke' => 'Stroke',
                    'jantung' => 'Jantung',
                    'asma' => 'Asma',
                    'kanker' => 'Kanker',
                    'kolesterol' => 'Kolesterol Tinggi'
                ];
            @endphp

            @foreach($perilakuResiko as $key => $label)
            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <label class="text-xs font-semibold text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="perilaku_resiko[{{ $key }}]"
                               value="Y"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Ya</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="perilaku_resiko[{{ $key }}]"
                               value="T"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Tidak</span>
                    </label>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- TAB SKRINING INDERA --}}
<div x-show="activeTab === 'skrining indera'" class="space-y-8">

    {{-- TES HITUNG JARI --}}
    <div>
        <p class="text-[11px] font-bold text-[#2D6A8E] uppercase border-b-2 border-[#2D6A8E]/20 pb-2 mb-4">
            A. Tes Hitung Jari
        </p>

        @php
            $tesMata = [
                'mata_kanan' => 'Mata Kanan',
                'mata_kiri' => 'Mata Kiri'
            ];
        @endphp

        <div class="space-y-3">
            @foreach($tesMata as $key => $label)
            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <label class="text-xs font-semibold text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex gap-6">

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="tes_hitung_jari[{{ $key }}]"
                               value="Normal"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Normal</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="tes_hitung_jari[{{ $key }}]"
                               value="Gangguan"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Gangguan</span>
                    </label>

                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- TES BERBISIK --}}
    <div>
        <p class="text-[11px] font-bold text-[#2D6A8E] uppercase border-b-2 border-[#2D6A8E]/20 pb-2 mb-4">
            B. Tes Berbisik
        </p>

        @php
            $tesTelinga = [
                'telinga_kanan' => 'Telinga Kanan',
                'telinga_kiri' => 'Telinga Kiri'
            ];
        @endphp

        <div class="space-y-3">
            @foreach($tesTelinga as $key => $label)
            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <label class="text-xs font-semibold text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex gap-6">

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="tes_berbisik[{{ $key }}]"
                               value="Normal"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Normal</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio"
                               name="tes_berbisik[{{ $key }}]"
                               value="Gangguan"
                               class="w-4 h-4">
                        <span class="text-xs font-bold text-gray-600">Gangguan</span>
                    </label>

                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
                               <div x-show="activeTab === 'wawancara faktor resiko'" class="space-y-8">

    {{-- FAKTOR RISIKO PENYAKIT --}}
    <div>

        <p class="text-[11px] font-bold text-[#2D6A8E] uppercase border-b-2 border-[#2D6A8E]/20 pb-2 mb-4">
            A. Faktor Risiko Penyakit
        </p>

        @php
            $faktorRisiko = [
                'merokok' => 'Merokok',
                'gula_tinggi' => 'Konsumsi Gula Tinggi',
                'garam_tinggi' => 'Konsumsi Garam Tinggi',
                'lemak_tinggi' => 'Konsumsi Lemak Tinggi',
                'sayur_harian' => 'Konsumsi Sayur Tiap Hari',
                'aktivitas_fisik' => 'Aktivitas Fisik'
            ];
        @endphp

        <div class="space-y-3">

            @foreach($faktorRisiko as $key => $label)

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">

                <label class="text-xs font-medium text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex gap-4">

                    <label class="flex items-center gap-1.5 cursor-pointer">

                        <input type="radio"
                               name="faktor_risiko[{{ $key }}]"
                               value="Y"
                               class="w-3.5 h-3.5">

                        <span class="text-[11px] font-bold text-gray-600">
                            Ya
                        </span>

                    </label>

                    <label class="flex items-center gap-1.5 cursor-pointer">

                        <input type="radio"
                               name="faktor_risiko[{{ $key }}]"
                               value="T"
                               class="w-3.5 h-3.5">

                        <span class="text-[11px] font-bold text-gray-600">
                            Tidak
                        </span>

                    </label>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    {{-- SKRINING TB --}}
    <div>

        <p class="text-[11px] font-bold text-[#2D6A8E] uppercase border-b-2 border-[#2D6A8E]/20 pb-2 mb-4">
            B. Skrining TB
        </p>

        @php
            $skriningTb = [
                'batuk' => 'Batuk terus menerus',
                'demam' => 'Demam lebih dari 2 minggu',
                'kontak' => 'Kontak erat pasien TB',
                'bb_turun' => 'Berat badan turun / tidak naik'
            ];
        @endphp

        <div class="space-y-3">

            @foreach($skriningTb as $key => $label)

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">

                <label class="text-xs font-medium text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex gap-4">

                    <label class="flex items-center gap-1.5 cursor-pointer">

                        <input type="radio"
                               name="skrining_tb[{{ $key }}]"
                               value="Y"
                               class="w-3.5 h-3.5">

                        <span class="text-[11px] font-bold text-gray-600">
                            Ya
                        </span>

                    </label>

                    <label class="flex items-center gap-1.5 cursor-pointer">

                        <input type="radio"
                               name="skrining_tb[{{ $key }}]"
                               value="T"
                               class="w-3.5 h-3.5">

                        <span class="text-[11px] font-bold text-gray-600">
                            Tidak
                        </span>

                    </label>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>
                            </div>
                            <div class="p-6 bg-gray-50 border-t flex flex-wrap justify-end gap-3">
                                <button type="button" @click="openAdd = false" class="px-8 py-2.5 rounded-md font-bold text-gray-500 border border-gray-300 text-xs uppercase">Batal</button>
                                <button type="submit" onclick="return confirm('Simpan data?')" class="bg-blue-600 px-8 py-2.5 rounded-md font-bold text-white hover:bg-blue-700 transition text-xs shadow-md">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div x-show="openEdit"
     x-cloak
     class="fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div class="bg-white rounded-2xl w-full max-w-6xl shadow-2xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-yellow-600 text-white px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-bold uppercase">
                Edit Data Dewasa
            </h2>

            <button @click="openEdit = false"
                    class="text-3xl leading-none hover:text-gray-200">
                &times;
            </button>
        </div>

        {{-- TAB --}}
        <div class="flex overflow-x-auto border-b bg-gray-50">

            <template x-for="tab in [
                'identitas',
                'riwayat',
                'skrining kesehatan',
                'skrining indera',
                'wawancara faktor risiko penyakit'
            ]">

                <button type="button"
                        @click="activeTab = tab"
                        x-text="tab"
                        class="px-5 py-3 text-xs font-bold uppercase whitespace-nowrap transition-all"
                        :class="
                            activeTab === tab
                            ? 'text-yellow-600 border-b-2 border-yellow-600 bg-white'
                            : 'text-gray-500'
                        ">
                </button>

            </template>

        </div>

        <form :action="'/dewasa/' + editData.id"
              method="POST">

            @csrf
            @method('PUT')

            {{-- BODY --}}
            <div class="p-6 max-h-[70vh] overflow-y-auto">

                {{-- IDENTITAS --}}
                <div x-show="activeTab === 'identitas'" class="space-y-5">

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="nama"
                               x-model="editData.nama"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                                NIK
                            </label>

                            <input type="text"
                                   name="nik"
                                   x-model="editData.nik"
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin"
                                    x-model="editData.jenis_kelamin"
                                    class="w-full border border-gray-300 rounded-lg p-3">

                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>

                            </select>
                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                                Status Menikah
                            </label>

                            <select name="status_menikah"
                                    x-model="editData.status_menikah"
                                    class="w-full border border-gray-300 rounded-lg p-3">

                                <option value="ya">Ya</option>
                                <option value="tidak">Tidak</option>
                                <option value="belum">Belum</option>

                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                                No HP
                            </label>

                            <input type="text"
                                   name="no_hp"
                                   x-model="editData.no_hp"
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                                Tanggal Lahir
                            </label>

                            <input type="date"
                                   name="tanggal_lahir"
                                   x-model="editData.tanggal_lahir"
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                                Nama Orangtua
                            </label>

                            <input type="text"
                                   name="nama_orangtua"
                                   x-model="editData.nama_orangtua"
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>

                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  x-model="editData.alamat"
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-lg p-3 resize-none"></textarea>
                    </div>

                </div>

                {{-- RIWAYAT --}}
                <div x-show="activeTab === 'riwayat'"
                     class="grid md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Tanggal Posyandu
                        </label>

                        <input type="date"
                               name="tanggal_posyandu"
                               x-model="editData.tanggal_posyandu"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Berat Badan
                        </label>

                        <input type="text"
                               name="berat_badan"
                               x-model="editData.berat_badan"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Tinggi Badan
                        </label>

                        <input type="text"
                               name="tinggi_badan"
                               x-model="editData.tinggi_badan"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Lingkar Perut
                        </label>

                        <input type="text"
                               name="lingkar_perut"
                               x-model="editData.lingkar_perut"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">
                            Tekanan Darah
                        </label>

                        <input type="text"
                               name="tekanan_darah"
                               x-model="editData.tekanan_darah"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>

                </div>
                {{-- SKRINING KESEHATAN --}}
<div x-show="activeTab === 'skrining kesehatan'"
     class="space-y-6">

    {{-- RIWAYAT KELUARGA --}}
    <div>
        <p class="text-sm font-bold text-yellow-700 border-b pb-2">
            Riwayat Keluarga
        </p>

        @php
            $riwayatKeluarga = [
                'hipertensi' => 'Hipertensi',
                'dm' => 'DM',
                'stroke' => 'Stroke',
                'jantung' => 'Jantung',
                'asma' => 'Asma',
                'kanker' => 'Kanker',
                'kolesterol' => 'Kolesterol Tinggi'
            ];
        @endphp

        <div class="space-y-3 mt-4">
            @foreach($riwayatKeluarga as $key => $label)

            <div class="flex items-center justify-between border rounded-xl p-4">

                <label class="font-medium text-sm text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex items-center gap-6">

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               :checked="editData.riwayat_keluarga?.['{{ $key }}'] === 'Y'"
                               name="riwayat_keluarga[{{ $key }}]"
                               value="Y">

                        <span class="text-sm">Ya</span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               :checked="editData.riwayat_keluarga?.['{{ $key }}'] === 'T'"
                               name="riwayat_keluarga[{{ $key }}]"
                               value="T">

                        <span class="text-sm">Tidak</span>
                    </label>

                </div>

            </div>

            @endforeach
        </div>
    </div>

    {{-- PERILAKU BERISIKO DIRI --}}
    <div>
        <p class="text-sm font-bold text-yellow-700 border-b pb-2">
            Perilaku Berisiko Diri
        </p>

        @php
            $perilakuResiko = [
                'hipertensi' => 'Hipertensi',
                'dm' => 'DM',
                'stroke' => 'Stroke',
                'jantung' => 'Jantung',
                'asma' => 'Asma',
                'kanker' => 'Kanker',
                'kolesterol' => 'Kolesterol Tinggi'
            ];
        @endphp

        <div class="space-y-3 mt-4">

            @foreach($perilakuResiko as $key => $label)

            <div class="flex items-center justify-between border rounded-xl p-4">

                <label class="font-medium text-sm text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex items-center gap-6">

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               :checked="editData.perilaku_resiko?.['{{ $key }}'] === 'Y'"
                               name="perilaku_resiko[{{ $key }}]"
                               value="Y">

                        <span class="text-sm">
                            Ya
                        </span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               :checked="editData.perilaku_resiko?.['{{ $key }}'] === 'T'"
                               name="perilaku_resiko[{{ $key }}]"
                               value="T">

                        <span class="text-sm">
                            Tidak
                        </span>
                    </label>

                </div>

            </div>

            @endforeach

        </div>
    </div>

</div>



{{-- SKRINING INDERA --}}
<div x-show="activeTab === 'skrining indera'"
     class="space-y-6">

    <div>
        <p class="text-sm font-bold text-yellow-700 border-b pb-2">
            Tes Hitung Jari
        </p>

        @php
            $tesMata = [
                'mata_kanan' => 'Mata Kanan',
                'mata_kiri' => 'Mata Kiri'
            ];
        @endphp

        <div class="space-y-3 mt-4">

            @foreach($tesMata as $key => $label)

            <div class="flex items-center justify-between border rounded-xl p-4">

                <label class="font-medium text-sm text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex items-center gap-6">

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               name="tes_hitung_jari[{{ $key }}]"
                               value="Normal">

                        <span class="text-sm">Normal</span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               name="tes_hitung_jari[{{ $key }}]"
                               value="Gangguan">

                        <span class="text-sm">Gangguan</span>
                    </label>

                </div>

            </div>

            @endforeach

        </div>
    </div>

    <div>
        <p class="text-sm font-bold text-yellow-700 border-b pb-2">
            Tes Berbisik
        </p>

        @php
            $tesTelinga = [
                'telinga_kanan' => 'Telinga Kanan',
                'telinga_kiri' => 'Telinga Kiri'
            ];
        @endphp

        <div class="space-y-3 mt-4">

            @foreach($tesTelinga as $key => $label)

            <div class="flex items-center justify-between border rounded-xl p-4">

                <label class="font-medium text-sm text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex items-center gap-6">

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               name="tes_berbisik[{{ $key }}]"
                               value="Normal">

                        <span class="text-sm">Normal</span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               name="tes_berbisik[{{ $key }}]"
                               value="Gangguan">

                        <span class="text-sm">Gangguan</span>
                    </label>

                </div>

            </div>

            @endforeach

        </div>
    </div>

</div>

{{-- WAWANCARA FAKTOR RISIKO --}}
<div x-show="activeTab === 'wawancara faktor risiko penyakit'"
     class="space-y-8">

    {{-- FAKTOR RISIKO PENYAKIT --}}
    <div>

        <p class="text-sm font-bold text-yellow-700 border-b pb-2">
            Faktor Risiko Penyakit
        </p>

        @php
            $faktorRisiko = [
                'merokok' => 'Merokok',
                'gula_tinggi' => 'Konsumsi Gula Tinggi',
                'garam_tinggi' => 'Konsumsi Garam Tinggi',
                'lemak_tinggi' => 'Konsumsi Lemak Tinggi',
                'sayur_harian' => 'Konsumsi Sayur Tiap Hari',
                'aktivitas_fisik' => 'Aktivitas Fisik'
            ];
        @endphp

        <div class="space-y-3 mt-4">

            @foreach($faktorRisiko as $key => $label)

            <div class="flex items-center justify-between border rounded-xl p-4">

                <label class="font-medium text-sm text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex items-center gap-6">

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               :checked="editData.faktor_risiko?.['{{ $key }}'] === 'Y'"
                               name="faktor_risiko[{{ $key }}]"
                               value="Y">

                        <span class="text-sm">
                            Ya
                        </span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio"
                               :checked="editData.faktor_risiko?.['{{ $key }}'] === 'T'"
                               name="faktor_risiko[{{ $key }}]"
                               value="T">

                        <span class="text-sm">
                            Tidak
                        </span>
                    </label>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    {{-- SKRINING TB --}}
    <div>

        <p class="text-sm font-bold text-yellow-700 border-b pb-2">
            Skrining TB
        </p>

        @php
            $skriningTb = [
                'batuk' => 'Batuk terus menerus',
                'demam' => 'Demam lebih dari 2 minggu',
                'kontak' => 'Kontak erat pasien TB',
                'bb_turun' => 'Berat badan turun / tidak naik'
            ];
        @endphp

        <div class="space-y-3 mt-4">

            @foreach($skriningTb as $key => $label)

            <div class="flex items-center justify-between border rounded-xl p-4">

                <label class="font-medium text-sm text-gray-700">
                    {{ $label }}
                </label>

                <div class="flex items-center gap-6">

                    <label class="flex items-center gap-2">

                        <input type="radio"
                               :checked="editData.skrining_tb?.['{{ $key }}'] === 'Y'"
                               name="skrining_tb[{{ $key }}]"
                               value="Y">

                        <span class="text-sm">
                            Ya
                        </span>

                    </label>

                    <label class="flex items-center gap-2">

                        <input type="radio"
                               :checked="editData.skrining_tb?.['{{ $key }}'] === 'T'"
                               name="skrining_tb[{{ $key }}]"
                               value="T">

                        <span class="text-sm">
                            Tidak
                        </span>

                    </label>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>
            </div>

            {{-- FOOTER --}}
            <div class="border-t bg-gray-50 px-6 py-4 flex flex-wrap justify-end gap-3">

                <button type="button"
                        @click="openEdit = false"
                        class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 font-bold text-sm hover:bg-gray-100">
                    Batal
                </button>

                <a :href="'/dewasa/' + editData.nik + '/tambah-riwayat'"
                   class="px-6 py-3 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white font-bold text-sm">
                    Tambah Data Baru
                </a>

                <button type="submit"
                        class="px-6 py-3 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white font-bold text-sm">
                    Update Data
                </button>

            </div>

        </form>

    </div>

</div>

                <div class="overflow-x-auto mt-4">
    <table class="w-full border-collapse border border-black text-center text-sm">
        <thead>
            <tr class="bg-gray-200">
                <th class="border border-black p-3">Tanggal Posyandu</th>
                <th class="border border-black p-3">Nama</th>
                <th class="border border-black p-3">NIK</th>
                <th class="border border-black p-3">Alamat</th>
                <th class="border border-black p-3">Jenis Kelamin</th>
                <th class="border border-black p-3">Nama Orangtua</th>
                <th class="border border-black p-3">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($dewasa as $item)
                <tr>
                    <td class="border border-black p-2">
                        {{ $item->tanggal_posyandu }}
                    </td>

                    <td class="border border-black p-2 font-bold">
    <a href="{{ route('dewasa.detail', $item->nik) }}"
       class="text-blue-600 hover:underline">
        {{ $item->nama }}
    </a>
</td>

                    <td class="border border-black p-2">
                        {{ $item->nik }}
                    </td>

                    <td class="border border-black p-2">
                        {{ $item->alamat }}
                    </td>

                    <td class="border border-black p-2 font-bold">
                        {{ strtoupper($item->jenis_kelamin ?? '-') }}
                    </td>

                    <td class="border border-black p-2">
                        {{ $item->nama_orangtua }}
                    </td>

                    <td class="border border-black p-2">
                        <div class="flex justify-center items-center gap-3">

                            <a href="{{ route('dewasa.detail', $item->nik) }}"
                               class="text-blue-500 hover:text-blue-700"
                               title="Detail">
                                
                            </a>

                            <button
                                @click="
                                    openEdit = true;
                                    activeTab = 'identitas';
                                    editData = {
                                        id: '{{ $item->id }}',
                                        nama: '{{ $item->nama }}',
                                        nik: '{{ $item->nik }}',
                                        jenis_kelamin: '{{ $item->jenis_kelamin }}',
                                        tanggal_lahir: '{{ $item->tanggal_lahir }}',
                                        nama_orangtua: '{{ $item->nama_orangtua }}',
                                        alamat: '{{ $item->alamat }}',
                                        tanggal_posyandu: '{{ $item->tanggal_posyandu }}',
                                        berat_badan: '{{ $item->berat_badan }}',
                                        tinggi_badan: '{{ $item->tinggi_badan }}',
                                        lingkar_perut: '{{ $item->lingkar_perut }}',
                                        tekanan_darah: '{{ $item->tekanan_darah }}',
                                        wawancara_faktor_resiko: '{{ $item->wawancara_faktor_resiko }}',
                                        skrining: {{ json_encode($item->skrining ?? (object)[]) }},
                                        riwayat_keluarga: {{ json_encode($item->riwayat_keluarga ?? (object)[]) }}
                                    }
                                "
                                class="text-yellow-500 hover:text-yellow-700"
                                title="Edit">
                                ✏️
                            </button>

                            <form action="{{ route('dewasa.destroy', $item->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Yakin hapus data?')"
                                        class="text-red-500 hover:text-red-700"
                                        title="Hapus">
                                    🗑️
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-4 italic text-gray-500">
                        Belum ada data  Dewasa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
            </div>
        </main>
    </div>
</body>
</html>