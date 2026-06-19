<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tumbuh Kembang - Posyandu ILP Sukosari</title>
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
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 4px solid #94d0f7; }
        .tab-active { background-color: #3b82f6 !important; color: white !important; transform: scale(1.05); }
    </style>
</head>
<body class="py-10">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="mb-6">
            <a href="javascript:history.back()" class="bg-orange-500 text-white px-6 py-2 rounded-full font-bold shadow-md hover:bg-orange-600 transition">
                ⬅ Kembali ke Menu
            </a>
        </div>

        <div class="glass-card rounded-[2.5rem] p-8 shadow-2xl text-center">
            <div class="mb-6">
                <div class="text-7xl mb-4">📏🥗</div>
                <h1 class="text-[#1a3a5d] text-3xl md:text-5xl title-font uppercase tracking-wide">Tumbuh Kembang & Gizi</h1>
                <p class="text-blue-800 font-bold mt-2">Informasi Kesehatan Masyarakat Sukosari</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-10">
                <button onclick="openTab('balita')" id="btn-balita" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] transition-all tab-active">
                    👶<br>Balita
                </button>
                <button onclick="openTab('bumil')" id="btn-bumil" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] transition-all">
                    🤰<br>Ibu Hamil
                </button>
                <button onclick="openTab('remaja')" id="btn-remaja" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] transition-all">
                    🧑‍🦱<br>Remaja/Dewasa
                </button>
                <button onclick="openTab('lansia')" id="btn-lansia" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] transition-all">
                    👴<br>Lansia
                </button>
            </div>

            <div class="bg-white/80 rounded-[2rem] p-6 md:p-10 border-2 border-blue-100 text-left shadow-inner">
                <div id="balita" class="tab-content">
                    <h2 class="text-2xl font-bold text-blue-800 mb-4 border-b-2 border-blue-200 pb-2">Kebutuhan Gizi Balita Usia 1-3 Tahun</h2>
                    <p class="mb-4">Status kebutuhan gizi mikro harian balita usia 1-3 tahun meliputi: 
                    <ul class="list-disc ml-6 space-y-2 text-gray-700">
                        <li><b>0-6 Bulan:</b> ASI Eksklusif tanpa makanan tambahan.</li>
                        <li><b>6-24 Bulan:</b> MP-ASI bergizi kaya protein hewani.</li>
                        <li><b>Pantau:</b> Tinggi badan, berat badan, dan lingkar kepala secara rutin di Posyandu.</li>
                    </ul>
                    <h2 class="text-2xl font-bold text-blue-800 mb-4 border-b-2 border-blue-200 pb-2">Fase Tumbuh Kembang Balita</h2>
                    <p class="mb-4">Pastikan si kecil mendapatkan asupan gizi seimbang untuk mencegah <b>Stunting</b>.</p>
                    <ul class="list-disc ml-6 space-y-2 text-gray-700">
                </div>

                <div id="bumil" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-pink-700 mb-4 border-b-2 border-pink-200 pb-2">Gizi & Kesehatan Ibu Hamil</h2>
                    <ul class="list-disc ml-6 space-y-2 text-gray-700">
                        <li>Konsumsi Tablet Tambah Darah (TTD) secara rutin.</li>
                        <li>Penuhi asupan Asam Folat dan Kalsium untuk perkembangan janin.</li>
                        <li>Lakukan USG dan pemeriksaan rutin minimal 6 kali selama hamil.</li>
                    </ul>
                </div>

                <div id="remaja" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-green-700 mb-4 border-b-2 border-green-200 pb-2">Gizi Remaja & Dewasa</h2>
                    <ul class="list-disc ml-6 space-y-2 text-gray-700">
                        <li>Terapkan pola makan "Isi Piringku" (Karbohidrat, Protein, Sayur, Buah).</li>
                        <li>Aktivitas fisik minimal 30 menit sehari.</li>
                        <li>Bagi remaja putri, penting mengonsumsi TTD untuk mencegah anemia.</li>
                    </ul>
                </div>

                <div id="lansia" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-orange-700 mb-4 border-b-2 border-orange-200 pb-2">Kesehatan Lansia Terpadu</h2>
                    <ul class="list-disc ml-6 space-y-2 text-gray-700">
                        <li>Batasi konsumsi Gula, Garam, dan Lemak (GGL).</li>
                        <li>Perbanyak konsumsi makanan berserat dan kalsium.</li>
                        <li>Lakukan skrining Penyakit Tidak Menular (Cek Tensi & Gula Darah).</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <p class="text-center mt-10 text-white font-bold opacity-80">
            © 2026 Posyandu ILP 1 Sukosari Kota Madiun
        </p>
    </div>

    <script>
        function openTab(tabName) {
            // Sembunyikan semua konten
            document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
            // Tampilkan konten yang dipilih
            document.getElementById(tabName).classList.remove('hidden');
            
            // Atur status aktif tombol
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('tab-active'));
            document.getElementById('btn-' + tabName).classList.add('tab-active');
        }
    </script>
</body>
</html>