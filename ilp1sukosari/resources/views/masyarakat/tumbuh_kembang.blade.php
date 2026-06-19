<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Masyarakat - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            /* Perbaikan Background: Menggunakan Gradien Lembut Pink ke Biru */
            background: linear-gradient(135deg, #fce4ec 0%, #e0f2fe 100%);
            background-attachment: fixed;
            min-height: screen;
        }
        
        /* Pola dot halus di atas gradien */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(#d1d5db 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            opacity: 0.3;
            z-index: -1;
        }

        .title-font { font-family: 'Fredoka One', cursive; }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }

        /* Style untuk tombol kategori */
        .category-btn {
            @apply flex flex-col items-center justify-center p-3 rounded-2xl transition-all duration-300 border-2 border-transparent bg-white shadow-sm hover:shadow-md hover:-translate-y-1;
        }

        .category-btn.active {
            border-color: #f48fb1;
            background-color: #fff1f2;
            transform: scale(1.05);
        }
        
        .category-btn.active span:first-child {
            color: #be185d;
        }
    </style>
</head>
<body class="p-4 md:p-8 relative">
    <div class="bg-pattern"></div>

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-bold text-gray-800 title-font tracking-wide">Data Masyarakat</h1>
                <p class="text-gray-500 italic mt-1 text-sm">Kelola dan cari data masyarakat berdasarkan kategori</p>
            </div>
           <!-- Cari bagian ini dan ganti href-nya -->
<div class="flex gap-3">
    <a href="{{ route('masyarakat.index') }}" class="bg-white hover:bg-gray-100 text-gray-700 font-bold py-2.5 px-6 rounded-xl transition shadow-sm border border-gray-200">
        Kembali
    </a>
</div>
        </div>

        <div class="glass-card rounded-3xl p-6 mb-8">
            <div class="relative mb-8">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" id="searchInput" 
                    class="block w-full pl-12 pr-4 py-4 border border-gray-100 rounded-2xl leading-5 bg-white/50 placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-pink-200 focus:bg-white transition-all shadow-inner" 
                    placeholder="Cari nama, NIK, atau no. telepon...">
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4" id="categoryFilters">
                <button data-category="all" class="category-btn active">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Semua</span>
                    <span class="text-2xl font-black text-pink-600">{{ $total_semua ?? '0' }}</span>
                </button>

                <button data-category="Balita" class="category-btn">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Balita</span>
                    <span class="text-2xl font-black text-gray-800">{{ $total_balita ?? '0' }}</span>
                </button>

                <button data-category="Remaja" class="category-btn">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Remaja</span>
                    <span class="text-2xl font-black text-gray-800">{{ $total_remaja ?? '0' }}</span>
                </button>

                <button data-category="Lansia" class="category-btn">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Lansia</span>
                    <span class="text-2xl font-black text-gray-800">{{ $total_lansia ?? '0' }}</span>
                </button>

                <button data-category="Ibu Hamil" class="category-btn">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Ibu Hamil</span>
                    <span class="text-2xl font-black text-gray-800">{{ $total_bumil ?? '0' }}</span>
                </button>
            </div>
        </div>

        <div class="glass-card rounded-3xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="dataTable">
                    <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-widest">
                        <tr>
                            <th class="px-8 py-5 font-bold">No</th>
                            <th class="px-8 py-5 font-bold">Nama</th>
                            <th class="px-8 py-5 font-bold">NIK</th>
                            <th class="px-8 py-5 font-bold">Kategori</th>
                            <th class="px-8 py-5 font-bold">Umur</th>
                            <th class="px-8 py-5 font-bold">No. Telepon</th>
                            <th class="px-8 py-5 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white/40">
    @forelse($masyarakat as $key => $person)
        <tr class="data-row hover:bg-white transition-all cursor-default" data-cat="{{ $person->kategori }}">
            <td class="px-8 py-5 text-gray-400 text-xs">{{ $key + 1 }}</td>
            <td class="px-8 py-5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-pink-100 flex items-center justify-center text-pink-600 font-black shadow-sm">
                        {{ strtoupper(substr($person->nama, 0, 1)) }}
                    </div>
                    <span class="font-bold text-gray-700">{{ $person->nama }}</span>
                </div>
            </td>
           <td class="px-8 py-5 text-gray-500 font-medium">
    @php
        $nik = $person->nik ?? '';
        $maskLength = max(0, strlen($nik) - 2);
    @endphp

    {{ substr($nik, 0, 1) . str_repeat('*', $maskLength) . substr($nik, -1) }}
</td>
            <td class="px-8 py-5">
                @php
                    // Logika warna label berdasarkan kategori
                    $colorClass = 'bg-gray-100 text-gray-700';
                    if($person->kategori == 'Balita') $colorClass = 'bg-green-100 text-green-700';
                    elseif($person->kategori == 'Remaja') $colorClass = 'bg-blue-100 text-blue-700';
                    elseif($person->kategori == 'Lansia') $colorClass = 'bg-orange-100 text-orange-700';
                    elseif($person->kategori == 'Ibu Hamil') $colorClass = 'bg-pink-100 text-pink-700';
                @endphp
                <span class="px-4 py-1.5 {{ $colorClass }} rounded-xl text-[10px] font-black uppercase tracking-tighter">
                    {{ $person->kategori }}
                </span>
            </td>
            <td class="px-8 py-5 text-gray-500">
                {{ \Carbon\Carbon::parse($person->tanggal_lahir)->age }} Tahun
            </td>
            <td class="px-8 py-5 text-gray-500 font-semibold">{{ $person->no_hp ?? '-' }}</td>
            <td class="px-8 py-5">
                <div class="flex justify-center gap-3">
                  <a href="{{ route('detail_masyarakat', [
    'nik' => $person->nik,
    'from' => 'tumbuh_kembang'
]) }}">

    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-5 h-5"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M2.458 12C3.732 7.943 7.523 5 12 5
                 c4.478 0 8.268 2.943 9.542 7
                 -1.274 4.057-5.064 7-9.542 7
                 -4.477 0-8.268-2.943-9.542-7z"/>
    </svg>
</a>
                    <a href="{{ route('edit_masyarakat', $person->nik) }}" class="p-2.5 text-orange-500 bg-orange-50 hover:bg-orange-100 rounded-xl transition shadow-sm">✏️</a>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="px-8 py-10 text-center text-gray-400 italic">
                Data tidak ditemukan atau masih kosong.
            </td>
        </tr>
    @endforelse
</tbody>
                </table>
            </div>
            
            <div class="px-8 py-6 bg-gray-50/50 flex justify-between items-center border-t border-gray-100">
                <span id="dataCount" class="text-sm text-gray-400 font-medium font-italic">Menampilkan 2 data</span>
                <div class="flex gap-2">
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 bg-white hover:bg-gray-100 transition shadow-sm" onclick="alert('Halaman sebelumnya')"> < </button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-pink-500 text-white font-black shadow-md shadow-pink-200">1</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 bg-white hover:bg-gray-100 transition shadow-sm" onclick="alert('Halaman selanjutnya')"> > </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.data-row');
    const categoryBtns = document.querySelectorAll('.category-btn');
    let currentCategory = 'all';

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const rowCat = row.getAttribute('data-cat');
            
            const matchesSearch = text.includes(searchTerm);
            const matchesCategory = (currentCategory === 'all' || rowCat === currentCategory);

            // Row tampil hanya jika memenuhi kriteria pencarian DAN kategori
            if (matchesSearch && matchesCategory) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        updateCount();
    }

    searchInput.addEventListener('keyup', filterTable);

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            currentCategory = this.getAttribute('data-category');
            filterTable();
        });
    });

    function updateCount() {
        const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none').length;
        document.getElementById('dataCount').innerText = `Menampilkan ${visibleRows} data`;
    }
    
    // Jalankan count saat pertama kali load
    updateCount();
</script>
</body>
</html>