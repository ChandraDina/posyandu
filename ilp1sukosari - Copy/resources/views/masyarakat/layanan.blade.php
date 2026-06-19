<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kesehatan - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            /* Background diganti ke Pink muda agar serasi dengan dashboard */
            background: #fff5f7;
            background-image: radial-gradient(#f48fb1 0.5px, transparent 0.5px);
            background-size: 30px 30px;
        }
        .title-font { font-family: 'Fredoka One', cursive; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid #fce4ec;
            box-shadow: 0 10px 25px -5px rgba(244, 143, 177, 0.1);
        }
        /* Animasi tambahan untuk kartu layanan */
        .service-link {
            transition: all 0.3s ease;
        }
        .service-link:hover {
            transform: translateY(-5px);
            background-color: #fff0f3;
            border-color: #f48fb1;
        }
    </style>
</head>
<body class="p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4 text-center md:text-left">
            <div>
                <h1 class="text-4xl font-bold text-[#d81b60] title-font tracking-wide">Layanan Kesehatan</h1>
                <p class="text-pink-700 italic mt-2">Informasi jadwal dan jenis pelayanan Posyandu ILP 1</p>
            </div>
            <a href="{{ route('masyarakat.index') }}" class="bg-[#f48fb1] hover:bg-[#f06292] text-white font-bold py-3 px-8 rounded-full shadow-lg transition transform hover:scale-105">
                ← Kembali ke Beranda
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="glass-card rounded-[2.5rem] p-8 text-center transition hover:-translate-y-2 duration-300">
                <div class="text-5xl mb-4">🗓️</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Hari Pelayanan</h3>
                <p class="text-[#f48fb1] font-extrabold text-2xl uppercase">Setiap Jumat</p>
                <p class="text-gray-500 text-sm mt-2">Minggu ke-1 setiap bulan</p>
            </div>

            <div class="glass-card rounded-[2.5rem] p-8 text-center border-[#f48fb1] bg-pink-50/50 shadow-pink-100 shadow-xl transition hover:-translate-y-2 duration-300">
                <div class="text-5xl mb-4">⏰</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Jam Operasional</h3>
                <p class="text-[#d81b60] font-extrabold text-2xl">08:00 - 12:00</p>
                <p class="text-gray-500 text-sm mt-2">Waktu Indonesia Barat</p>
            </div>

            <div class="glass-card rounded-[2.5rem] p-8 text-center transition hover:-translate-y-2 duration-300">
                <div class="text-5xl mb-4">📍</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Lokasi</h3>
                <p class="text-[#f48fb1] font-extrabold text-xl">Balai Kelurahan Sukosari</p>
                <p class="text-gray-500 text-sm mt-2">Kota Madiun</p>
            </div>
        </div>

        <div class="glass-card rounded-[3rem] p-8 md:p-12 shadow-xl mb-10">
            <h2 class="text-2xl font-bold text-gray-800 title-font mb-8 flex items-center gap-3">
                <span class="bg-pink-100 p-2 rounded-lg text-pink-600">✨</span> Jenis Layanan Tersedia
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <a href="{{ route('panduan.balita') }}" class="service-link flex items-start gap-4 p-5 rounded-2xl border border-transparent hover:border-pink-200 group">
                    <div class="bg-white shadow-md p-3 rounded-xl text-2xl border border-pink-50 group-hover:scale-110 transition">👶</div>
                    <div>
                        <h4 class="font-bold text-gray-800 group-hover:text-[#d81b60]">Pemeriksaan Balita</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">Penimbangan berat badan, ukur tinggi, dan imunisasi rutin secara berkala.</p>
                        <span class="text-xs text-pink-500 font-bold mt-2 inline-block">Lihat Panduan Gizi →</span>
                    </div>
                </a>

                <a href="{{ route('panduan.ibu-hamil') }}" class="service-link flex items-start gap-4 p-5 rounded-2xl border border-transparent hover:border-pink-200 group">
                    <div class="bg-white shadow-md p-3 rounded-xl text-2xl border border-pink-50 group-hover:scale-110 transition">🤰</div>
                    <div>
                        <h4 class="font-bold text-gray-800 group-hover:text-[#d81b60]">Kesehatan Ibu Hamil</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">Konsultasi gizi, pemeriksaan tekanan darah, dan pemberian tablet tambah darah.</p>
                        <span class="text-xs text-pink-500 font-bold mt-2 inline-block">Lihat Panduan Gizi →</span>
                    </div>
                </a>

                <a href="{{ route('panduan.lansia') }}" class="service-link flex items-start gap-4 p-5 rounded-2xl border border-transparent hover:border-pink-200 group">
                    <div class="bg-white shadow-md p-3 rounded-xl text-2xl border border-pink-50 group-hover:scale-110 transition">👴</div>
                    <div>
                        <h4 class="font-bold text-gray-800 group-hover:text-[#d81b60]">Cek Kesehatan Lansia</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">Pemeriksaan gula darah, kolesterol, dan asam urat untuk menjaga kesehatan lansia.</p>
                        <span class="text-xs text-pink-500 font-bold mt-2 inline-block">Lihat Panduan Gizi →</span>
                    </div>
                </a>

                <a href="{{ route('panduan.remaja') }}" class="service-link flex items-start gap-4 p-5 rounded-2xl border border-transparent hover:border-pink-200 group">
                    <div class="bg-white shadow-md p-3 rounded-xl text-2xl border border-pink-50 group-hover:scale-110 transition">🧒</div>
                    <div>
                        <h4 class="font-bold text-gray-800 group-hover:text-[#d81b60]">Kesehatan Remaja</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">Pemeriksaan HB untuk remaja putri dan edukasi gizi seimbang harian.</p>
                        <span class="text-xs text-pink-500 font-bold mt-2 inline-block">Lihat Panduan Gizi →</span>
                    </div>
                </a>

               
            </div>
        </div>

        <div class="text-center text-pink-400 text-sm italic font-medium">
            *Harap membawa buku KIA/KMS saat datang ke pelayanan Posyandu.
        </div>
    </div>

</body>
</html>