<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-white font-sans">

    <aside class="w-64 bg-[#2D6A8E] text-white flex flex-col min-h-screen shadow-xl fixed md:relative z-[9999]">
        
        <div class="p-8 text-center border-b border-[#3479A1]/30 relative z-50">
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

       <nav class="flex-grow">
    <a href="{{ url('/dashboard') }}" class="block py-3 px-6 hover:bg-[#3479A1] {{ Request::is('dashboard') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50' : '' }}">
        Beranda
    </a>
    
    {{-- MENU UNTUK SUPERADMIN DAN KADER --}}
    @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'kader')
        <a href="{{ url('/balita') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Data Balita</a>
        <a href="{{ url('/remaja') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Data Remaja </a>
        <a href="{{ url('/dewasa') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Data Dewasa</a>
        <a href="{{ url('/ibuhamil') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Data Ibu Hamil</a>
        <a href="{{ url('/lansia') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Data Lansia</a>
        <a href="{{ url('/laporan') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Laporan</a>
        
        {{-- PINDAHKAN KELOLA AKUN WARGA KE SINI AGAR KADER BISA LIHAT --}}
        <a href="{{ url('/akun-warga') }}" class="block py-3 px-6 hover:bg-[#3479A1]">Kelola Akun Warga</a>
    @endif

    {{-- MENU KHUSUS SUPERADMIN SAJA (Kader tidak bisa lihat ini) --}}
    @if(Auth::user()->role === 'superadmin')
        <a href="{{ url('/kelola-akun') }}" class="block py-3 px-6 hover:bg-[#3479A1] {{ Request::is('kelola-akun*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50' : '' }}">
            Kelola Akun Kader
        </a>
    @endif

    {{-- MENU KHUSUS MASYARAKAT --}}
    @if(Auth::user()->role === 'masyarakat' || Auth::user()->role === 'warga')
        <a href="{{ route('layanan.index') }}" class="block py-3 px-6 hover:bg-[#3479A1] {{ Request::is('layanan*') ? 'border-l-4 border-yellow-400 bg-[#3479A1]/50' : '' }}">
            Layanan Kesehatan
        </a>
        <a href="{{ route('riwayat.index') }}" class="block py-3 px-6 hover:bg-[#3479A1]">
            Riwayat Saya
        </a>
    @endif
</nav>
    </aside>

    <div class="flex-1 flex flex-col">
        <header class="bg-[#94B3C1] h-12 flex items-center justify-end px-8 shadow-sm">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-700 font-extrabold text-sm hover:text-red-900 transition duration-200">
                    Logout
                </button>
            </form>
        </header>

        <main class="flex-1 flex items-center justify-center">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm animate-bounce">
                    {{ session('success') }}
                </div>
            @endif

           <div class="text-center">
    <h1 class="text-5xl font-bold mb-4 text-gray-900 capitalize">
        Selamat Datang {{ Auth::user()->name }}
    </h1>

    <p class="text-gray-500 text-2xl italic font-medium">
        Kelola sistem dan data dengan mudah
    </p>
</div>

</div>

</body>
</html>