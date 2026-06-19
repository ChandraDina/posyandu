<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Vitamin & Nutrisi - Posyandu</title>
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
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 4px solid #94d0f7; }
        .tab-active { background-color: #3b82f6 !important; color: white !important; transform: scale(1.05); }
    </style>
</head>
<body class="py-10">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="mb-6">
            <a href="javascript:history.back()" class="bg-blue-500 text-white px-6 py-2 rounded-full font-bold shadow-md hover:bg-blue-600 transition">
                ⬅ Kembali
            </a>
        </div>

        <div class="glass-card rounded-[2.5rem] p-6 md:p-10 shadow-2xl">
            <div class="text-center mb-8">
                <div class="text-6xl mb-2">🍎🥦</div>
                <h1 class="text-[#1a3a5d] text-3xl md:text-4xl title-font uppercase mb-2">Panduan Vitamin & Nutrisi</h1>
                <p class="text-blue-700 font-bold">Pilih kategori untuk melihat tips gizi keluarga</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-10">
                <button onclick="showTab('balita')" id="btn-balita" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] shadow-sm transition-all tab-active">
                    👶<br>Balita
                </button>
                <button onclick="showTab('bumil')" id="btn-bumil" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] shadow-sm transition-all">
                    🤰<br>Ibu Hamil
                </button>
                <button onclick="showTab('remaja')" id="btn-remaja" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] shadow-sm transition-all">
                    🧑‍🦱<br>Remaja/Dewasa
                </button>
                <button onclick="showTab('lansia')" id="btn-lansia" class="tab-btn bg-white border-2 border-blue-200 p-4 rounded-2xl font-bold text-[#1a3a5d] shadow-sm transition-all">
                    👴<br>Lansia
                </button>
            </div>

            <div id="content-area" class="bg-blue-50 rounded-3xl p-6 border-2 border-dashed border-blue-300">
                <div id="balita" class="tab-content">
                    <h2 class="text-2xl font-bold text-blue-800 mb-4">Nutrisi untuk Balita 👶</h2>
                    <ul class="space-y-3 text-blue-900">
                        <li>✅ <b>Vitamin A:</b> Penting untuk kesehatan mata dan daya tahan tubuh.</li>
                        <li>✅ <b>MP-ASI Bergizi:</b> Pastikan mengandung protein hewani (telur/ikan).</li>
                        <li>✅ <b>Zat Besi:</b> Untuk mencegah stunting dan anemia.</li>
                    </ul>
                </div>

                <div id="bumil" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-pink-700 mb-4">Nutrisi Ibu Hamil 🤰</h2>
                    <ul class="space-y-3 text-gray-800">
                        <li>✅ <b>Asam Folat:</b> Mencegah cacat tabung saraf pada bayi.</li>
                        <li>✅ <b>Tablet Tambah Darah (TTD):</b> Minimal 90 tablet selama kehamilan.</li>
                        <li>✅ <b>Kalsium:</b> Untuk pembentukan tulang janin dan gigi ibu.</li>
                    </ul>
                </div>

                <div id="remaja" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-green-700 mb-4">Nutrisi Remaja & Dewasa 🧑‍🦱</h2>
                    <ul class="space-y-3 text-gray-800">
                        <li>✅ <b>Gizi Seimbang:</b> Terapkan konsep "Isi Piringku".</li>
                        <li>✅ <b>Serat & Air:</b> Minimal 2 liter air dan banyak buah/sayur.</li>
                        <li>✅ <b>Protein:</b> Menunjang aktivitas fisik yang tinggi.</li>
                    </ul>
                </div>

                <div id="lansia" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-orange-700 mb-4">Nutrisi Lansia 👴</h2>
                    <ul class="space-y-3 text-gray-800">
                        <li>✅ <b>Rendah Garam & Gula:</b> Menjaga tekanan darah dan gula darah.</li>
                        <li>✅ <b>Vitamin D:</b> Sangat penting untuk kesehatan tulang.</li>
                        <li>✅ <b>Makanan Lunak:</b> Sesuaikan tekstur agar mudah dicerna.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(categoryId) {
            // Sembunyikan semua konten
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            // Tampilkan konten yang dipilih
            document.getElementById(categoryId).classList.remove('hidden');
            
            // Atur style tombol aktif
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('tab-active'));
            document.getElementById('btn-' + categoryId).classList.add('tab-active');
        }
    </script>
</body>
</html>