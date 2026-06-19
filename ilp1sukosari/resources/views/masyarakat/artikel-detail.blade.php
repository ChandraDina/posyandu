<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Detail - Posyandu ILP 1 Sukosari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#F472B6',
                        secondary: '#EC4899',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white min-h-screen">

    <!-- Navigasi Atas -->
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="w-full px-4">
            <div class="flex items-center h-16">
                <a href="{{ route('artikel.index') }}" class="mr-3">
                    <i class="fa fa-arrow-left text-xl text-gray-800"></i>
                </a>
                <span class="font-bold text-lg text-gray-800">Artikel</span>
            </div>
        </div>
    </nav>

    <!-- Konten Detail Artikel -->
    <main class="px-5 py-4 max-w-lg mx-auto">

        <!-- Gambar Header -->
        <div class="w-full h-32 bg-gradient-to-r from-orange-200 to-pink-200 rounded-xl mb-6"></div>

        <!-- Tanggal -->
        <p class="text-sm text-gray-500 mb-3">17 Jun 2026</p>

        <!-- Judul -->
        <h1 class="text-[22px] font-bold text-gray-900 leading-tight mb-4">Tak Hanya DBD, Ini 6 Penyakit yang Ditularkan Nyamuk pada Anak</h1>

        <!-- Penulis & Validasi -->
        <p class="text-gray-600 mb-2">Ditulis oleh Dhia Priyanka</p>
        <p class="text-gray-700 font-medium mb-6">Artikel ini telah divalidasi oleh dr. Lucyana Alim Santoso, Sp.A.</p>

        <!-- Isi Artikel -->
        <div class="text-gray-800 text-base leading-relaxed space-y-5 mb-8">
            <p>Penyakit yang ditularkan nyamuk pada anak sering disamakan dengan demam berdarah dengue (DBD) saja, padahal ada setidaknya enam penyakit serius lain yang juga ditularkan melalui gigitan nyamuk di Indonesia, mulai dari chikungunya hingga malaria yang masih endemis di Papua, NTT, dan beberapa wilayah timur Indonesia (Kemenkes RI, 2023). Beberapa di antaranya bahkan dapat menyerang otak dan menyebabkan kecacatan permanen.</p>

            <p>Panduan ini membahas 6 penyakit tular nyamuk yang perlu diwaspadai orang tua, perbedaan jenis nyamuk pembawa penyakit, vaksin yang tersedia, dan strategi 3M Plus untuk pencegahan menyeluruh.</p>
        </div>

        <!-- Sub Judul -->
        <h2 class="text-xl font-bold text-gray-900 mb-3">Mengapa Nyamuk Bisa Menularkan Banyak Penyakit Berbeda?</h2>

    </main>

</body>
</html>