<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kesehatan - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-image: url('{{ asset("Logo-beground.png") }}'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }
        .title-font { font-family: 'Fredoka One', cursive; }
        
        /* Efek jahitan/stitch pada pinggiran kartu agar mirip gambar */
        .card-stitch {
            border: 4px dashed rgba(255,255,255,0.5);
            outline: 4px solid;
        }
        
        .card-shadow { 
            box-shadow: 0 8px 0px rgba(0,0,0,0.1); 
            transition: all 0.3s ease;
        }
        .card-shadow:hover {
            transform: translateY(-5px) scale(1.02);
            filter: brightness(0.95);
        }
    </style>
</head>
<body class="relative">

    <div class="bg-white/20 min-h-screen pb-10">
        <div class="container mx-auto px-4 py-6 text-center">
            
            <div class="text-left mb-2">
                <a href="{{ route('masyarakat.index') }}" class="inline-block bg-orange-500 text-white px-4 py-1 rounded-full font-bold shadow-md hover:bg-orange-600 transition text-sm">
                    ⬅ Kembali
                </a>
            </div>

            <div class="relative inline-block mb-8">
                <div class="bg-[#f3b54a] px-12 md:px-24 py-3 rounded-lg shadow-lg border-b-4 border-orange-600 relative z-10">
                    <h1 class="text-[#5d3a1a] text-2xl md:text-4xl title-font tracking-wide uppercase">LAYANAN KESEHATAN</h1>
                </div>
                <div class="absolute -bottom-2 -left-4 -right-4 h-full bg-[#d99a2e] -z-10 rounded-lg"></div>
                <p class="text-[#5d3a1a] text-xl font-bold mt-2">Info Pelayanan Posyandu</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 max-w-5xl mx-auto mt-4">
                
                <a href="{{ route('pemeriksaan.index') }}" class="bg-[#ffeb99] p-4 rounded-[2rem] outline-[#f3d35d] card-stitch card-shadow cursor-pointer block">
    <div class="text-6xl mb-2 flex justify-center">🩺🌡️</div>
    <h3 class="text-[#5d3a1a] text-xl font-bold">Pemeriksaan</h3>
</a>

                <a href="{{ route('imunisasi.index') }}" class="bg-[#c2f0c2] p-4 rounded-[2rem] outline-[#94d694] card-stitch card-shadow cursor-pointer block">
    <div class="text-6xl mb-2 flex justify-center">🛡️💉</div>
    <h3 class="text-[#1e461e] text-xl font-bold">Imunisasi</h3>
</a>

               <a href="{{ route('vitamin.index') }}" class="bg-[#c2e9fb] p-4 rounded-[2rem] outline-[#94d0f7] card-stitch card-shadow cursor-pointer block">
    <div class="text-6xl mb-2 flex justify-center">💊🍎</div>
    <h3 class="text-[#1a3a5d] text-xl font-bold">Grafik Perkembangan</h3>
</a>
            </div>

        </div>

        <div class="fixed top-4 left-4 text-6xl opacity-80">☀️</div>
        <div class="fixed bottom-0 right-4 w-40 h-40 bg-white/40 rounded-t-full -z-10 border-t-4 border-green-300 flex items-end justify-center text-4xl">🏠</div>
    </div>

</body>
</html>