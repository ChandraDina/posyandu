<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep MP-ASI - Posyandu ILP 1 Sukosari</title>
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
                   <a href="{{ url('/') }}" class="px-4 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 transition shadow-md">Home</a>

                  <a href="{{ route('tumbuh_kembang.index') }}" class="px-4 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 transition shadow-md">
    Data Masyarakat
</a>
                 
                    <!-- Menu MP-ASI Aktif -->
                    <a href="{{ route('mpasi.index') }}" class="px-4 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 transition shadow-md font-semibold">MP-ASI</a>
                </div>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Halaman MP-ASI -->
    <main class="flex-grow w-full max-w-2xl mx-auto px-4 py-6">

        <!-- Pencarian -->
        <div class="relative mb-5">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <i class="fa fa-search text-gray-400"></i>
            </div>
            <input type="text" placeholder="Cari Artikel, Resep, ..." class="w-full pl-10 pr-4 py-2.5 rounded-full border border-pink-200 bg-white focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-transparent shadow-sm">
        </div>

        <!-- Tab Menu - SUDAH DIPERBAIKI, ARTIKEL BISA DIKLIK -->
        <div class="flex border-b border-pink-100 mb-5 overflow-x-auto scrollbar-hide">
            <a href="{{ route('mpasi.index') }}" class="px-4 py-2 border-b-2 border-pink-500 text-pink-600 font-semibold whitespace-nowrap">MPASI</a>
            <a href="{{ route('artikel.index') }}" class="px-4 py-2 text-gray-500 hover:text-pink-500 whitespace-nowrap">Artikel</a>
            
        </div>

        <!-- Filter Kategori -->
        <div class="flex gap-3 mb-6 overflow-x-auto scrollbar-hide">
            <button class="px-4 py-1.5 bg-pink-50 text-pink-600 rounded-full text-sm font-medium border border-pink-100 hover:bg-pink-100 transition">Semua</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-full text-sm font-medium border border-pink-100 hover:bg-pink-50 transition">6 - 8 Bulan</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-full text-sm font-medium border border-pink-100 hover:bg-pink-100 transition">9 - 11 Bulan</button>
            <button class="px-4 py-1.5 bg-white text-gray-600 rounded-full text-sm font-medium border border-pink-100 hover:bg-pink-100 transition">12 Bulan ke atas</button>
        </div>

        <!-- Daftar Resep -->
        <div class="space-y-5">

            <!-- Kartu Resep 1 -->
            <a href="{{ route('mpasi.detail', 'bubur-nasi-telur') }}" class="block bg-white rounded-2xl shadow-md border border-pink-100 overflow-hidden hover:shadow-lg transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544510808-91bcbee1df55?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Bubur Nasi Telur" class="w-full h-40 object-cover">
                    <span class="absolute top-3 left-3 bg-white/80 backdrop-blur-sm text-pink-600 text-xs font-semibold px-2 py-1 rounded">MPASI 6+ Bulan</span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800">Bubur Nasi Telur</h3>
                    <p class="text-gray-500 text-sm mt-1">Tekstur lembut, kaya protein dan karbohidrat</p>
                </div>
            </a>

            <!-- Kartu Resep 2 -->
            <a href="{{ route('mpasi.detail', 'nasi-tim-tuna') }}" class="block bg-white rounded-2xl shadow-md border border-pink-100 overflow-hidden hover:shadow-lg transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1604909052743-94e838986d24?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Tim Tuna" class="w-full h-40 object-cover">
                    <span class="absolute top-3 left-3 bg-white/80 backdrop-blur-sm text-pink-600 text-xs font-semibold px-2 py-1 rounded">MPASI 9+ Bulan</span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800">Nasi Tim Tuna</h3>
                    <p class="text-gray-500 text-sm mt-1">Kaya Omega-3, tekstur agak kasar</p>
                </div>
            </a>

            <!-- Kartu Resep 3 -->
            <a href="{{ route('mpasi.detail', 'bubur-telur-pepaya') }}" class="block bg-white rounded-2xl shadow-md border border-pink-100 overflow-hidden hover:shadow-lg transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1625398407796-8265f8f5f518?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Bubur Telur Pepaya" class="w-full h-40 object-cover">
                    <span class="absolute top-3 left-3 bg-white/80 backdrop-blur-sm text-pink-600 text-xs font-semibold px-2 py-1 rounded">MPASI 6+ Bulan</span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800">Bubur Telur Pepaya</h3>
                    <p class="text-gray-500 text-sm mt-1">Lembut, manis alami dari buah</p>
                </div>
            </a>

            <!-- Kartu Resep 4 -->
            <a href="{{ route('mpasi.detail', 'pepes-ayam-tahu') }}" class="block bg-white rounded-2xl shadow-md border border-pink-100 overflow-hidden hover:shadow-lg transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1563245372-f21724e3856a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Pepes Ayam Tahu" class="w-full h-40 object-cover">
                    <span class="absolute top-3 left-3 bg-white/80 backdrop-blur-sm text-pink-600 text-xs font-semibold px-2 py-1 rounded">MPASI 8+ Bulan</span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800">Pepes Ayam Tahu</h3>
                    <p class="text-gray-500 text-sm mt-1">Kukus, sehat, tinggi protein</p>
                </div>
            </a>

        </div>

    </main>

   
</body>
</html>