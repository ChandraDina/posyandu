<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Kesehatan - Posyandu ILP 1 Sukosari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#F472B6',
                        secondary: '#EC4899',
                        soft: '#FDF2F8',
                        blue: '#3B82F6',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .scrollbar-hide {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-pink-50/50">

    <!-- Navigasi Atas -->
    <nav class="bg-gradient-to-r from-pink-400 via-pink-300 to-rose-300 text-white shadow-md sticky top-0 z-50">
        <div class="w-full px-6">
            <div class="flex items-center justify-between h-16">
                <!-- Logo dan Nama Posyandu -->
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">🏥</span>
                    <span class="font-bold text-xl">Posyandu ILP 1 Sukosari</span>
                </div>

                <!-- Menu -->
                <div class="flex items-center gap-4">
                    <a href="{{ url('/masyarakat') }}" class="px-4 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 transition shadow-md">Home</a>

                    <!-- Dropdown Menu Utama -->
                    <div class="relative">
                        <button id="dropdownBtn" class="flex items-center gap-1 px-4 py-2 rounded-lg hover:bg-pink-500 transition">
                            <span>Menu Utama</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl border border-pink-100 text-gray-800 overflow-hidden z-50">
                            <a href="{{ route('tumbuh_kembang.index') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-pink-50 transition border-b border-gray-100">
                                <span class="text-2xl">👨‍👩‍👧‍👦</span>
                                <div>
                                    <p class="text-sm font-semibold">Data Masyarakat</p>
                                    <p class="text-xs text-gray-500">Data Balita, Remaja, Lansia dan Ibu Hamil</p>
                                </div>
                            </a>
                            <a href="{{ route('layanan.index') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-pink-50 transition">
                                <span class="text-2xl">🏥</span>
                                <div>
                                    <p class="text-sm font-semibold">Layanan Kesehatan</p>
                                    <p class="text-xs text-gray-500">Pemeriksaan, konsultasi dan pelayanan kesehatan</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Menu MP-ASI -->
                    <a href="{{ route('mpasi.index') }}" class="px-4 py-2 rounded-lg hover:bg-pink-500 transition">MP-ASI</a>
                </div>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Halaman Artikel -->
    <main class="flex-grow w-full max-w-2xl mx-auto px-4 py-6">

        <!-- Pencarian -->
        <div class="relative mb-5">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <i class="fa fa-search text-gray-400"></i>
            </div>
            <input type="text" placeholder="Cari Artikel, Resep, ..." class="w-full pl-10 pr-10 py-2.5 rounded-full border border-pink-200 bg-white focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-transparent shadow-sm">
            <div class="absolute inset-y-0 right-3 flex items-center">
                <i class="fa fa-bookmark-o text-gray-400 text-lg"></i>
            </div>
        </div>

        <!-- Tab Menu -->
        <div class="flex border-b border-gray-200 mb-5 overflow-x-auto scrollbar-hide">
            <a href="{{ route('mpasi.index') }}" class="px-4 py-2 text-gray-500 hover:text-pink-500 whitespace-nowrap">MPASI</a>
            <button class="px-4 py-2 border-b-2 border-blue-500 text-blue-600 font-semibold whitespace-nowrap">Artikel</button>
        </div>

        <!-- Filter Kategori -->
        <div class="flex gap-3 mb-6 overflow-x-auto scrollbar-hide">
            <button class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-sm font-medium border border-blue-100 hover:bg-blue-100 transition">Semua</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-lg text-sm font-medium border border-gray-200 hover:bg-gray-100 transition">Nutrisi</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-lg text-sm font-medium border border-gray-200 hover:bg-gray-100 transition">Rekomendasi</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-lg text-sm font-medium border border-gray-200 hover:bg-gray-100 transition">ASI</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-lg text-sm font-medium border border-gray-200 hover:bg-gray-100 transition">Tips</button>
        </div>

        <!-- Daftar Artikel -->
        <div class="space-y-4">

            <!-- Artikel 1 - Besar -->
            <a href="{{ route('artikel.detail', 'anak-bapil-boleh-divaksin') }}" class="block bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden hover:shadow-md transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1596464716025-01cda7f3d17a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Anak Bapil" class="w-full h-48 object-cover">
                    <button class="absolute top-3 right-3 bg-white/80 backdrop-blur-sm p-2 rounded-full shadow">
                        <i class="fa fa-bookmark-o text-gray-700"></i>
                    </button>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800 leading-snug">Anak Bapil, Boleh Nggak Divaksin?</h3>
                </div>
            </a>

            <!-- Artikel 2 -->
            <a href="{{ route('artikel.detail', 'penyakit-tular-nyamuk') }}" class="block bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden hover:shadow-md transition">
                <div class="flex p-4 gap-3">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 mb-2 leading-snug">Tak Hanya DBD, Ini 6 Penyakit yang Ditularkan Nyamuk pada Anak</h3>
                        <p class="text-xs text-gray-500 mb-2">Penulis: Dhia Priyanka</p>
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span>17 Jun 2026</span>
                            <span><i class="fa fa-eye mr-1"></i> 101</span>
                            <span><i class="fa fa-heart-o mr-1"></i> 0</span>
                        </div>
                    </div>
                    <div class="relative w-24 h-24 flex-shrink-0">
                        <img src="https://images.unsplash.com/photo-1585428489862-098be727f5d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=60" alt="Nyamuk" class="w-full h-full object-cover rounded-lg">
                        <button class="absolute -top-2 -right-2 bg-white p-1.5 rounded-full shadow">
                            <i class="fa fa-bookmark-o text-gray-700 text-sm"></i>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Artikel 3 -->
            <a href="{{ route('artikel.detail', 'sarapan-anak') }}" class="block bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden hover:shadow-md transition">
                <div class="flex p-4 gap-3">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 mb-2 leading-snug">5 Jenis Sarapan Anak yang Sebaiknya Tidak Terlalu Sering Diberikan</h3>
                        <p class="text-xs text-gray-500 mb-2">Penulis: Dhia Priyanka</p>
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span>17 Jun 2026</span>
                            <span><i class="fa fa-eye mr-1"></i> 2.5K</span>
                            <span><i class="fa fa-heart-o mr-1"></i> 3</span>
                        </div>
                    </div>
                    <div class="relative w-24 h-24 flex-shrink-0">
                        <img src="https://images.unsplash.com/photo-1544510808-91bcbee1df55?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=60" alt="Sarapan" class="w-full h-full object-cover rounded-lg">
                        <button class="absolute -top-2 -right-2 bg-white p-1.5 rounded-full shadow">
                            <i class="fa fa-bookmark-o text-gray-700 text-sm"></i>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Artikel 4 -->
            <a href="{{ route('artikel.detail', 'vaksinasi-anak') }}" class="block bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden hover:shadow-md transition">
                <div class="flex p-4 gap-3">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 mb-2 leading-snug">Kapan Vaksinasi Anak Perlu Ditunda?</h3>
                        <p class="text-xs text-gray-500 mb-2">Penulis: Tim Kesehatan</p>
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span>16 Jun 2026</span>
                            <span><i class="fa fa-eye mr-1"></i> 1.2K</span>
                            <span><i class="fa fa-heart-o mr-1"></i> 12</span>
                        </div>
                    </div>
                    <div class="relative w-24 h-24 flex-shrink-0">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=60" alt="Vaksin" class="w-full h-full object-cover rounded-lg">
                        <button class="absolute -top-2 -right-2 bg-white p-1.5 rounded-full shadow">
                            <i class="fa fa-bookmark-o text-gray-700 text-sm"></i>
                        </button>
                    </div>
                </div>
            </a>

        </div>

    </main>

    <!-- Script Dropdown -->
    <script>
        const dropdownBtn = document.getElementById('dropdownBtn');
        const dropdownMenu = document.getElementById('dropdownMenu');

        dropdownBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });
    </script>

</body>
</html>