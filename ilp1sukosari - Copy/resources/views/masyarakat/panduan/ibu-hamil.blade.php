<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Gizi Balita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#fff5f7] font-['Nunito'] p-4 md:p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-[2rem] shadow-xl overflow-hidden">
        <div class="bg-[#f48fb1] p-8 text-white text-center">
            <div class="text-6xl mb-4">👶</div>
            <h1 class="text-3xl font-bold">Panduan Gizi Ibu Hamil</h1>
            <p class="opacity-90">Mendukung tumbuh kembang optimal si kecil</p>
        </div>
        <div class="p-8 space-y-6">
            <section>
                <h2 class="text-xl font-bold text-[#d81b60] mb-3">🥦 Menu Sehat Harian</h2>
                <ul class="list-disc ml-5 text-gray-700 space-y-2">
                    <li>Karbohidrat: Nasi, bubur, atau kentang.</li>
                    <li>Protein Hewani: Ikan, telur, atau ayam (Sangat penting untuk cegah stunting).</li>
                    <li>Sayuran: Bayam, wortel, atau labu siam.</li>
                </ul>
            </section>
            <div class="bg-pink-50 p-4 rounded-xl border-l-4 border-pink-400">
                <p class="text-sm text-pink-700"><strong>Tips:</strong> Batasi pemberian gula dan garam berlebih pada makanan pendamping ASI (MPASI).</p>
            </div>
            <a href="{{ route('layanan.index') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded-full transition">
                ← Kembali
            </a>
        </div>
    </div>
</body>
</html>