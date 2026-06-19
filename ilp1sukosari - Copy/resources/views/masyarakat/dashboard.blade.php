<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Posyandu - Top Nav</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-pink-50 via-white to-rose-100">

    <nav class="bg-gradient-to-r from-pink-400 via-pink-300 to-rose-300 text-white shadow-md sticky top-0 z-50">
    <div class="w-full px-6">

        <div class="flex items-center justify-between h-16">

            <!-- Logo dan Nama Posyandu -->
            <div class="flex items-center space-x-2">
                <span class="text-2xl">🏥</span>
                <span class="font-bold text-xl">
                    Posyandu ILP 1 Sukosari
                </span>
            </div>

            <!-- Menu -->
            <div class="flex items-center gap-4">

                <!-- Home -->
                <a href="{{ url('/masyarakat') }}"
                   class="px-4 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 transition shadow-md">
                    Home
                </a>

                <!-- Dropdown Menu -->
                <div class="relative">

                    <button id="dropdownBtn"
                        class="flex items-center gap-1 px-4 py-2 rounded-lg hover:bg-pink-500 transition">

                        <span>Menu Utama</span>

                        <svg class="w-4 h-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 9l-7 7-7-7">
                            </path>
                        </svg>

                    </button>

                    <!-- Isi Dropdown -->
                    <div id="dropdownMenu"
                         class="hidden absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl border border-pink-100 text-gray-800 overflow-hidden z-50">

                        <!-- Data Masyarakat -->
                        <a href="{{ route('tumbuh_kembang.index') }}"
                           class="flex items-center space-x-3 px-4 py-3 hover:bg-pink-50 transition border-b border-gray-100">

                            <span class="text-2xl">👨‍👩‍👧‍👦</span>

                            <div>
                                <p class="text-sm font-semibold">
                                    Data Masyarakat
                                </p>

                                <p class="text-xs text-gray-500">
                                    Data Balita, Remaja, Lansia dan Ibu Hamil
                                </p>
                            </div>

                        </a>

                        <!-- Layanan Kesehatan -->
                        <a href="{{ route('layanan.index') }}"
                           class="flex items-center space-x-3 px-4 py-3 hover:bg-pink-50 transition border-b border-gray-100">

                            <span class="text-2xl">🏥</span>

                            <div>
                                <p class="text-sm font-semibold">
                                    Layanan Kesehatan
                                </p>

                                <p class="text-xs text-gray-500">
                                    Pemeriksaan, konsultasi dan pelayanan kesehatan
                                </p>
                            </div>

                        </a>

                       
                       
                    </div>
                    

                </div>


            </div>

            <!-- Spacer -->
            <!-- Logout -->
<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit"
        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
        Logout
    </button>
</form>

        </div>

    </div>
</nav>
<main class="flex-grow flex items-center justify-center px-6">

    <div class="bg-gradient-to-br from-pink-50 via-white to-rose-50 rounded-3xl shadow-lg border border-pink-100 p-10 text-center max-w-4xl w-full">

        <div class="text-7xl mb-4">
            👩‍🍼
        </div>

        <h1 class="text-4xl md:text-5xl font-bold text-pink-600 mb-4">
            Selamat Datang 
        </h1>

        <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 mb-4">
            Di Sistem Informasi Posyandu ILP 1 Sukosari
        </h2>

        <p class="text-gray-600 text-lg max-w-3xl mx-auto">
            Silakan gunakan menu utama pada bagian atas untuk mengakses
            data masyarakat, layanan kesehatan, serta informasi MP-ASI.
        </p>

    </div>

</main>
<script>
const dropdownBtn = document.getElementById('dropdownBtn');
const dropdownMenu = document.getElementById('dropdownMenu');

dropdownBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdownMenu.classList.toggle('hidden');
});

document.addEventListener('click', function(e) {
    if (!dropdownBtn.contains(e.target) &&
        !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.add('hidden');
    }
});
</script>

</body>
</html>