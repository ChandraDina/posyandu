<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Masyarakat Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-image: url('{{ asset("Logo-chil.png") }}'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .overlay-bg {
            background: rgba(255, 255, 255, 0.2); 
            min-height: 100vh;
            width: 100%;
        }

        .title-font { font-family: 'Fredoka One', cursive; }
        
        .card-shadow { 
            box-shadow: 0 6px 0px rgba(0,0,0,0.1); 
            transition: all 0.3s ease;
        }
        .card-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.15);
            filter: brightness(0.95);
        }

        .card-stitch {
            border: 4px dashed rgba(255,255,255,0.4);
            outline: 4px solid;
        }

        /* --- ANIMASI TEKS BERJALAN --- */
        .marquee-container {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
            padding: 10px 0;
        }

        .marquee-text {
            display: inline-block;
            padding-left: 100%;
            animation: scroll-text 20s linear infinite; /* Durasi 20 detik agar pelan */
        }

        @keyframes scroll-text {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body class="relative">
    

    <div class="overlay-bg relative">
        <div class="container mx-auto px-4 py-6 relative z-10 text-center">
            
            <div class="relative inline-block mb-10">
                <div class="bg-white px-8 py-4 rounded-full shadow-lg border-4 border-orange-100 relative z-10">
                    <h2 class="text-blue-500 text-base tracking-widest uppercase title-font">Halaman Masyarakat</h2>
                    <h1 class="text-orange-500 text-5xl md:text-6xl title-font mt-1 italic drop-shadow-sm leading-tight">POSYANDU</h1>
                </div>
                <div class="absolute -top-6 -left-6 text-5xl drop-shadow-md">☀️</div>
            </div>

            <div class="flex flex-wrap justify-center gap-6 max-w-4xl mx-auto mt-4">
                <a href="{{ route('layanan.index') }}" class="w-full md:w-72 bg-[#fff9e6]/90 backdrop-blur-sm p-6 rounded-[2rem] border-4 border-orange-200 card-stitch outline-[#f3d35d] card-shadow block cursor-pointer">
                    <div class="text-5xl mb-2 flex justify-center">🏥</div>
                    <h3 class="text-orange-900 text-xl font-bold mb-1">Layanan Kesehatan</h3>
                    <p class="text-orange-700 text-sm font-semibold">Info Pelayanan Posyandu</p>
                </a>

                <a href="{{ route('tumbuh_kembang.index') }}" class="w-full md:w-72 bg-[#e6f9ff]/90 backdrop-blur-sm p-6 rounded-[2rem] border-4 border-blue-200 card-stitch outline-[#94d0f7] card-shadow block cursor-pointer">
                    <div class="text-5xl mb-2 flex justify-center">📊</div>
                    <h3 class="text-blue-900 text-xl font-bold mb-1">Data Masyarakat</h3>
                    <p class="text-blue-700 text-sm font-semibold">Lihat Informasi Berdasarkan Nama</p>
                </a>

                <a href="{{ route('mpasi.index') }}" class="w-full md:w-72 bg-[#fff2f2]/90 backdrop-blur-sm p-6 rounded-[2rem] border-4 border-pink-200 card-stitch outline-[#f48fb1] card-shadow block cursor-pointer">
                    <div class="text-5xl mb-2 flex justify-center">🍲</div>
                    <h3 class="text-pink-900 text-xl font-bold mb-1">Edukasi Gizi & MPASI</h3>
                    <p class="text-pink-700 text-sm font-semibold">Resep MP-ASI & Artikel Sehat</p>
                </a>
            </div>

            
            <div class="mt-12 marquee-container">
                <h2 class="marquee-text text-orange-900 text-2xl md:text-3xl italic font-bold opacity-95 drop-shadow-md" style="font-family: 'Fredoka One', cursive;">
                    Sehat, Sejahtera, Bahagia Bersama Posyandu ILP 1 Sukosari Kota Madiun
                </h2>
            </div>

            <div class="mt-10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-block bg-red-500 hover:bg-red-700 text-white font-bold py-3 px-10 rounded-full shadow-lg text-sm transition duration-300 ease-in-out transform hover:scale-105">
                        KELUAR SISTEM
                    </button>
                </form>
            </div>
        </div>

        <div class="fixed bottom-0 left-0 w-full h-24 bg-green-400/20 -z-10 rounded-t-[100%]"></div>
    </div>

</body>
</html>