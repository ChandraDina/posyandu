<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Superadmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar { background-color: #337ab7; }
        .nav-item:hover { background-color: #286090; }
        .active-menu { background-color: #d9edf7; color: #31708f !important; font-weight: bold; }
    </style>
</head>
<body class="bg-gray-100 flex h-screen">

    <div class="sidebar w-64 text-white flex flex-col">
        <div class="p-6 text-center border-b border-blue-400">
            <div class="w-20 h-20 bg-gray-200 rounded-full mx-auto mb-2 overflow-hidden">
                <img src="https://via.placeholder.com/150" alt="Profile">
            </div>
            <p class="font-bold">SuperAdmin</p>
        </div>
        
        <nav class="flex-1 mt-4">
            <a href="{{ route('dashboard') }}" class="block px-6 py-3 nav-item {{ request()->is('/') ? 'active-menu' : '' }}">Beranda</a>
            <a href="{{ route('kader') }}" class="block px-6 py-3 nav-item {{ request()->is('kader') ? 'active-menu' : '' }}">Kelola Akun Kader</a>
            <a href="{{ route('balita') }}" class="block px-6 py-3 nav-item {{ request()->is('balita') ? 'active-menu' : '' }}">Kelola Data Balita</a>
            <a href="{{ route('remaja') }}" class="block px-6 py-3 nav-item {{ request()->is('remaja') ? 'active-menu' : '' }}">Kelola Data Remaja & Dewasa</a>
            <a href="{{ route('ibu_hamil') }}" class="block px-6 py-3 nav-item {{ request()->is('ibu-hamil') ? 'active-menu' : '' }}">Kelola Data Ibu Hamil</a>
            <a href="{{ route('lansia') }}" class="block px-6 py-3 nav-item {{ request()->is('lansia') ? 'active-menu' : '' }}">Kelola Data Lansia</a>
            <a href="{{ route('laporan') }}" class="block px-6 py-3 nav-item {{ request()->is('laporan') ? 'active-menu' : '' }}">Kelola Laporan</a>
        </nav>
    </div>

    <div class="flex-1 flex flex-col">
        <header class="bg-[#9bbec3] p-4 flex justify-end items-center">
            <a href="#" class="text-red-800 font-bold hover:underline">Logout</a>
        </header>

        <main class="p-10 bg-white flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>