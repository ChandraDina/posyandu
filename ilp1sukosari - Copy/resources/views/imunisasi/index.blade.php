<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Imunisasi - Posyandu</title>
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
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 4px solid #94d694; }
        .tab-active { background-color: #1e461e !important; color: white !important; }
    </style>
</head>
<body class="py-10">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="mb-6">
            <a href="javascript:history.back()" class="bg-green-600 text-white px-6 py-2 rounded-full font-bold shadow-md hover:bg-green-700 transition">
                ⬅ Kembali
            </a>
        </div>

        <div class="glass-card rounded-[2.5rem] p-8 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-[#1e461e] text-3xl md:text-4xl title-font uppercase mb-2">Informasi Imunisasi</h1>
                <p class="text-green-800 font-bold">Jadwal & Panduan Kesehatan Keluarga</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <button onclick="changeTab('balita')" id="btn-balita" class="tab-btn bg-white border-2 border-green-200 p-4 rounded-2xl font-bold text-[#1e461e] tab-active">
                    👶 Balita
                </button>
                <button onclick="changeTab('bumil')" id="btn-bumil" class="tab-btn bg-white border-2 border-green-200 p-4 rounded-2xl font-bold text-[#1e461e]">
                    🤰 Ibu Hamil
                </button>
                <button onclick="changeTab('remaja')" id="btn-remaja" class="tab-btn bg-white border-2 border-green-200 p-4 rounded-2xl font-bold text-[#1e461e]">
                    🧑‍🦱 Remaja
                </button>
                <button onclick="changeTab('lansia')" id="btn-lansia" class="tab-btn bg-white border-2 border-green-200 p-4 rounded-2xl font-bold text-[#1e461e]">
                    👴 Lansia
                </button>
            </div>

            <div id="content" class="bg-white/50 rounded-3xl p-6 border-2 border-green-100 min-h-[200px]">
                <div id="text-content" class="text-lg text-gray-800 leading-relaxed">
                    <h3 class="font-bold text-xl text-green-700 mb-3">Jadwal Imunisasi Balita</h3>
                    <ul class="list-disc ml-5 space-y-2">
                        <li>Hepatitis B (HB-0): Mencegah infeksi hati (0-24 jam setelah lahir)</li>
                        <li>BCG: Mencegah penyakit Tuberkulosis (TBC) berat (usia 1 bulan)</li>
                        <li>Polio (OPV/IPV): Mencegah kelumpuhan akibat virus polio (usia 1-4 bulan & booster)</li>
                        <li>DPT-HB-Hib: Mencegah difteri, pertusis,tetanus,hepatitis B,dan pneumia/meningtis (usia 2,3,4 bulan & booster)</li>
                        <li>Campak/MR (Measles Rubella): Mencegah penyakit campak dan rubella (usia 9 bulan & booster)</li>
                        <li>PCV: Mencegah pneumonia (radang paru), radang selaput otak, dan radang telinga</li>
                        <li>Rotavirus: Mencegah diare berat (usia 2,3,4 bulan)</li>
                        <li>Varisela: Mencegah cacar air (usia>12 bulan)</li>
                        <li>Influenza: Mencegah flu berat (mulai 6 bulan, diulang tiap tahun)</li>
                        <li>Hepatitis A: Mencegah infeksi hati tipe A (usia>1 tahun)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        const data = {
            balita: {
                title: "Jadwal Imunisasi Balita",
                info: "<li>Hepatitis B (HB-0): Mencegah infeksi hati (0-24 jam setelah lahir)</li><li>BCG: Mencegah penyakit Tuberkulosis (TBC) berat (usia 1 bulan)</li><li>Polio (OPV/IPV): Mencegah kelumpuhan akibat virus polio (usia 1-4 bulan & booster)</li><li>DPT-HB-Hib: Mencegah difteri, pertusis,tetanus,hepatitis B,dan pneumia/meningtis (usia 2,3,4 bulan & booster)</li><li>Campak/MR (Measles Rubella): Mencegah penyakit campak dan rubella (usia 9 bulan & booster)</li><li>PCV: Mencegah pneumonia (radang paru), radang selaput otak, dan radang telinga</li><li>Rotavirus: Mencegah diare berat (usia 2,3,4 bulan)</li><li>Varisela: Mencegah cacar air (usia>12 bulan)</li><li>Influenza: Mencegah flu berat (mulai 6 bulan, diulang tiap tahun)</li><li>Hepatitis A: Mencegah infeksi hati tipe A (usia>1 tahun)</li>"
            },
            bumil: {
                title: "Imunisasi Ibu Hamil",
                info: "<li>Vaksin Tdap (tetanus, difteri,pertusis): melindungi ibu dan janin dari tetanus difteri dan batuk rejan umumnya diberikan pada usia kehamilan 27-36 minggu</li><li>Vaksin influenza (flu): disarankan untuk mencegah komplikasi flu pada ibu hamil dan bayi aman diberikan pada trimester kehamilan berapa pun</li><li>Vaksin hepatitis B: aman diberikan jika ibu memiliki resiko tinggi seperti memiliki pasangan dengan hepatitis B atau faktor resiko lainnya</li><li>Vaksin COVID-19: aman dan dianjurkan untuk mencegah gejala berat sebaiknya diberikan sesuai jadwal dosis</li><li>Vaksin tetanus toksoid (TT): Penting untuk mmencegah tetanus neonatorum (tetanus pada bayi baru lahir)</li>"
            },
            remaja: {
                title: "Kesehatan Remaja & Dewasa",
                info: "<li>Imunisasi HPV (untuk remaja putri): Mencegah kanker serviks,anus,dan mulut sangat disarankan bagi remaja usia 10+ dan wanita dewasa yang belum mendapatkan vaksin</li><li>Tdap/Td (tetanus,Difteri,Pertusis): Booster diperlukan setiap 10 tahun untuk mencegah infeksi bakteri</li><li>Influenza: Diberikan setiap tahun untuk mencegah flu berat</li><li>Hepatitis B: Mencegah infeksi hati kronis disarankan bagi remaja dan dewasa yang belum pernah imunisasi</li><li>Hepatitis A: Diberikan dalam dua dosis terutama untuk resiko tinggi atau bepergian</li><li>MMR (Measles,Mumps,Rubella): Melindungi dari campak,gondongan, dan rubella penting terutama sebelum kehamilan</li><li>Pneumokokus (PCV): Melindungi dari bakteri penyebab radang paru (pneumonia) dan selaput otak</li><li>Varisela: Mencegah cacar air</li><li>Tifoid: Mencegah demam tifoid</li><li>Covid-19: Booster untuk menjaga imunitas dari virus SARS-CoV-2</li>"
            },
            lansia: {
                title: "Kesehatan Lansia",
                info: "<li>Vaksin influenza (Flu): Diberikan setiap tahun untuk melindungi dari virus flu yang bermutasi</li><li>Vaksin pneumokokus (Pneumonia): Melindungi dari infeksi paru-paru berat umumnya menggunakan PCV13 dan PPSV23</li><li>Vaksin herpes zoster (cacar ular): Mencegah nyeri saraf kronis akibat infeksi virus cacar air</li><li>Vaksin Tdap/Td: Booster diberian setiap 10 tahun sekali untuk melindungi dari batuk rejan dan tetanus</li><li>Vaksin Covid-19: Vaksinasi dan dosis booster diperlukan terutama untuk usia di atas 65 tahun</li><li>Vaksin RSV (Respiratory Syncytial Virus): Mencegah infeksi saluran pernapasan disarankan untuk  lansia dengan resiko tinggi</li><li>Vaksin hepatitis B: Direkomendasikan jika memiliki resiko infesi lebih tinggi</li>"
            }
        };

        function changeTab(category) {
            const content = document.getElementById('text-content');
            content.innerHTML = `<h3 class="font-bold text-xl text-green-700 mb-3">${data[category].title}</h3><ul class="list-disc ml-5 space-y-2">${data[category].info}</ul>`;
            
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('tab-active'));
            document.getElementById('btn-' + category).classList.add('tab-active');
        }
    </script>
</body>
</html>