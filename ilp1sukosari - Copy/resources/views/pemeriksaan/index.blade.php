<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pemeriksaan - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-image: url('{{ asset("Logo-beground.png") }}'); 
            background-size: cover; background-position: center; background-attachment: fixed;
            min-height: 100vh;
        }
        .title-font { font-family: 'Fredoka One', cursive; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 4px solid #f3b54a; }
    </style>
</head>
<body class="py-10">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="mb-6">
            <a href="{{ route('layanan.index') }}" class="bg-orange-500 text-white px-6 py-2 rounded-full font-bold shadow-md hover:bg-orange-600 transition">
                ⬅ Kembali
            </a>
        </div>

        <div class="glass-card rounded-[2.5rem] p-8 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-[#5d3a1a] text-3xl md:text-4xl title-font uppercase mb-2">Cek Data Pemeriksaan</h1>
                <p class="text-orange-700 font-bold">Pilih kategori dan masukkan nama lengkap Anda</p>
            </div>

            <form action="{{ route('pemeriksaan.cari') }}" method="GET" class="space-y-6">
                <div>
                    <label class="block text-[#5d3a1a] font-bold mb-3 text-lg text-center">Kategori Posyandu:</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="balita" class="hidden peer" required>
                            <div class="peer-checked:bg-orange-500 peer-checked:text-white bg-white border-2 border-orange-200 p-4 rounded-2xl text-center font-bold text-[#5d3a1a] hover:border-orange-500 transition">
                                👶<br>Balita
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="bumil" class="hidden peer">
                            <div class="peer-checked:bg-orange-500 peer-checked:text-white bg-white border-2 border-orange-200 p-4 rounded-2xl text-center font-bold text-[#5d3a1a] hover:border-orange-500 transition">
                                🤰<br>Ibu Hamil
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="remaja_dewasa" class="hidden peer">
                            <div class="peer-checked:bg-orange-500 peer-checked:text-white bg-white border-2 border-orange-200 p-4 rounded-2xl text-center font-bold text-[#5d3a1a] hover:border-orange-500 transition">
                                🧑‍🦱<br>Remaja/Dewasa
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="lansia" class="hidden peer">
                            <div class="peer-checked:bg-orange-500 peer-checked:text-white bg-white border-2 border-orange-200 p-4 rounded-2xl text-center font-bold text-[#5d3a1a] hover:border-orange-500 transition">
                                👴<br>Lansia
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-[#5d3a1a] font-bold mb-2">Nama Lengkap:</label>
                    <input type="text" name="nama" required placeholder="Contoh: Budi Santoso" 
                        class="w-full p-4 rounded-2xl border-2 border-orange-200 focus:border-orange-500 outline-none text-lg">
                </div>

                <button type="submit" class="w-full bg-[#f3b54a] hover:bg-orange-600 text-[#5d3a1a] hover:text-white font-bold py-4 rounded-2xl shadow-lg transition-all text-xl title-font uppercase">
                    🔍 Cari Data
                </button>
            </form>
        </div>
    </div>
</body>
</html>