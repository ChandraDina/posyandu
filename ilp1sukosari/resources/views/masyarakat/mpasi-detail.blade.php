<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Resep - Nasi Tim Tuna</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#F472B6',
                        secondary: '#EC4899',
                        soft: '#FDF2F8',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-pink-50/50 min-h-screen">

    <!-- Navigasi Atas -->
    <nav class="bg-gradient-to-r from-pink-400 via-pink-300 to-rose-300 text-white shadow-md sticky top-0 z-50">
        <div class="w-full px-4">
            <div class="flex items-center h-16">
                <a href="{{ route('mpasi.index') }}" class="mr-3">
                    <i class="fa fa-arrow-left text-xl"></i>
                </a>
                <span class="font-bold text-lg">Resep Detail</span>
                <div class="ml-auto text-sm opacity-90">15 Jun 2026</div>
            </div>
        </div>
    </nav>

    <!-- Konten Detail -->
    <main class="px-4 py-6 max-w-lg mx-auto">

        <!-- Judul Resep -->
        <h1 class="text-[22px] font-bold text-gray-800 mb-1">Nasi Tim Tuna</h1>
        <p class="text-sm text-gray-500 mb-5">Ditulis oleh Tim PrimaKu</p>

        <!-- Info Resep -->
        <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-white rounded-xl p-3 shadow-sm border border-pink-100">
                <div class="flex items-center gap-2 text-pink-500 mb-1">
                    <i class="fa fa-tag"></i>
                    <span class="text-xs font-medium">Kategori</span>
                </div>
                <p class="text-sm font-semibold">Makanan Utama</p>
            </div>
            <div class="bg-white rounded-xl p-3 shadow-sm border border-pink-100">
                <div class="flex items-center gap-2 text-pink-500 mb-1">
                    <i class="fa fa-clock-o"></i>
                    <span class="text-xs font-medium">Waktu Memasak</span>
                </div>
                <p class="text-sm font-semibold">20 - 30 menit</p>
            </div>
            <div class="bg-white rounded-xl p-3 shadow-sm border border-pink-100">
                <div class="flex items-center gap-2 text-pink-500 mb-1">
                    <i class="fa fa-child"></i>
                    <span class="text-xs font-medium">Usia</span>
                </div>
                <p class="text-sm font-semibold">9 - 11 bulan</p>
            </div>
            <div class="bg-white rounded-xl p-3 shadow-sm border border-pink-100">
                <div class="flex items-center gap-2 text-pink-500 mb-1">
                    <i class="fa fa-cutlery"></i>
                    <span class="text-xs font-medium">Porsi</span>
                </div>
                <p class="text-sm font-semibold">3 porsi</p>
            </div>
        </div>

        <!-- Bahan -->
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800 mb-3">Bahan:</h2>
            <ul class="list-disc pl-5 space-y-1 text-gray-700 text-sm">
                <li>90 gr nasi putih</li>
                <li>90 gr tuna fillet segar, cincang kecil</li>
                <li>1½ sdm wortel parut</li>
                <li>6 lembar daun kemangi, iris halus</li>
                <li>1 batang daun bawang, iris tipis</li>
                <li>1 siung bawang putih</li>
                <li>1 siung bawang merah</li>
                <li>½ ruas jahe, memarkan</li>
                <li>Sejumput lada bubuk</li>
                <li>½ sdm kaldu ayam khusus MPASI atau kaldu ayam homemade</li>
                <li>1 sdm margarin atau butter</li>
            </ul>
        </div>

        <!-- Cara Membuat -->
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800 mb-3">Cara membuat:</h2>
            <ol class="list-decimal pl-5 space-y-2 text-gray-700 text-sm">
                <li>Potong atau cincang tuna menjadi potongan kecil. Haluskan bawang merah dan bawang putih, lalu sisihkan.</li>
                <li>Panaskan margarin dalam wajan, kemudian tumis bawang merah, bawang putih, dan jahe hingga harum dan matang.</li>
                <li>Masukkan tuna, daun bawang, dan wortel parut. Tambahkan sedikit air, lalu masak hingga tuna matang dan semua bahan tercampur rata.</li>
                <li>Masukkan nasi putih, daun kemangi, lada, dan kaldu ayam. Aduk hingga seluruh bahan tercampur merata, lalu matikan api.</li>
                <li>Bagi adonan ke dalam 3 wadah atau cetakan tahan panas. Tambahkan 2–3 sdm air matang ke masing-masing wadah agar tekstur nasi lebih lembut saat dikukus.</li>
                <li>Kukus ±20–25 menit hingga nasi tim matang dan teksturnya lembut.</li>
                <li>Angkat dan sajikan hangat untuk si Kecil.</li>
            </ol>
        </div>

        <!-- Fun Facts -->
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5">
            <div class="flex items-start gap-2">
                <i class="fa fa-lightbulb-o text-blue-500 text-xl mt-1"></i>
                <div>
                    <h3 class="font-semibold text-blue-800 mb-1">Fun facts</h3>
                    <p class="text-sm text-blue-700">Ikan tuna mengandung protein yang mudah dicerna oleh bayi.</p>
                </div>
            </div>
        </div>

        <!-- Kandungan Gizi -->
        <div>
            <h2 class="text-lg font-bold text-gray-800 mb-3">Kandungan per Porsi</h2>
            <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-hidden">
                <table class="w-full text-sm">
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-2.5 text-gray-600">Energi</td>
                        <td class="px-4 py-2.5 text-right font-semibold">125 kkal</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-2.5 text-gray-600">Karbohidrat</td>
                        <td class="px-4 py-2.5 text-right font-semibold">9,3 gr</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-2.5 text-gray-600">Lemak</td>
                        <td class="px-4 py-2.5 text-right font-semibold">6 gr</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-2.5 text-gray-600">Protein</td>
                        <td class="px-4 py-2.5 text-right font-semibold">8,6 gr</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2.5 text-gray-600">Zat Besi</td>
                        <td class="px-4 py-2.5 text-right font-semibold">0,7 mg</td>
                    </tr>
                </table>
            </div>
        </div>

    </main>

</body>
</html>