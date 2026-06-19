<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Gizi Balita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .tab-btn.active { background-color: #d81b60; color: white; border-color: #d81b60; }
    </style>
</head>
<body class="bg-[#fff5f7] font-['Nunito'] p-4 md:p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-[2rem] shadow-xl overflow-hidden">
        <div class="bg-[#f48fb1] p-8 text-white text-center">
            <div class="text-6xl mb-4">👶</div>
            <h1 class="text-3xl font-bold">Panduan Gizi Balita</h1>
            <p class="opacity-90">Mendukung tumbuh kembang optimal si kecil</p>
        </div>

        <div class="p-6 md:p-8">
            <div class="flex flex-wrap gap-2 mb-8 justify-center">
                <button onclick="openTab('membuat-mpasi')" class="tab-btn active border-2 border-[#f48fb1] text-[#d81b60] px-4 py-2 rounded-full text-sm font-bold transition-all">Membuat MPASI</button>
                <button onclick="openTab('gizi-2-5')" class="tab-btn border-2 border-[#f48fb1] text-[#d81b60] px-4 py-2 rounded-full text-sm font-bold transition-all">Usia 2-5 Tahun</button>
                <button onclick="openTab('gizi-29hari-3bulan')" class="tab-btn border-2 border-[#f48fb1] text-[#d81b60] px-4 py-2 rounded-full text-sm font-bold transition-all">29-3 Bulan</button>
                <button onclick="openTab('gizi-3-6bulan')" class="tab-btn border-2 border-[#f48fb1] text-[#d81b60] px-4 py-2 rounded-full text-sm font-bold transition-all">3-6 Bulan</button>
                <button onclick="openTab('gizi-6-9bulan')" class="tab-btn border-2 border-[#f48fb1] text-[#d81b60] px-4 py-2 rounded-full text-sm font-bold transition-all">6-9 Bulan</button>
            </div>

            <div id="membuat-mpasi" class="tab-content active space-y-8">
                <section>
                    <h2 class="text-xl font-bold text-[#d81b60] mb-4 flex items-center">
                        <span class="mr-2">🏠</span> Dari Makanan Keluarga
                    </h2>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Usia:</strong> Bayi 6-8 bulan.</li>
                                <li><strong>Contoh Bahan Matang:</strong> Nasi putih 30gr, Dadar telur 35gr, Sayur kare wortel tempe 20gr.</li>
                                <li><strong>Cara Membuat:</strong> Nasi, telur dadar, tempe dan wortel dilumatkan kemudian disaring. Ditambahkan kuah sayur (Santan Kare) sampai mendapatkan konsistensi bubur kental. Sajikan.</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Usia:</strong> Bayi 9-11 bulan.</li>
                                <li><strong>Contoh Bahan:</strong> Nasi putih 30gr, Ikan kembung bumbu kuning 30gr, Tumis buncis 25gr.</li>
                                <li><strong>Cara Membuat:</strong> Nasi, ikan kembung bumbu kuning dan tumis buncis dicincang. Sajikan dengan kuah sayur.</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Usia:</strong> Anak 12-23 bulan.</li>
                                <li><strong>Contoh Bahan:</strong> Nasi putih 55gr, Semur hati ayam 45gr, Bening/bobor bayam 20gr.</li>
                                <li><strong>Cara Membuat:</strong> Disajikan dalam bentuk makanan keluarga (dicincang agak besar jika diperlukan).</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-[#d81b60] mb-4 flex items-center">
                        <span class="mr-2">🥦</span> Dari Bahan Mentah
                    </h2>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Usia:</strong> Bayi 6-8 bulan.</li>
                                <li><strong>Contoh Bahan:</strong> Beras putih 10gr, Telur ayam 30gr, Tempe kedelai 10gr, Wortel 10gr, Santan 30gr.</li>
                                <li><strong>Cara Membuat:</strong> Masak beras, santan, dan bumbu tumis. Masukkan telur kocok, tempe, dan wortel cincang. Masak hingga jadi bubur kental.</li>
                            </ul>
                        </div>
                        <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Usia:</strong> Bayi 6-11 bulan.</li>
                                <li><strong>Contoh Bahan:</strong> Beras putih 15gr,Ikan kembung 30gr,Minak kelapa 10gr,Wortel 15gr,Tempe 10gr.</li>
                                <li><strong>Cara Membuat:</strong> Masak beras,tambahkan bumbu yang telah ditumis (bawang merah,daun salam,kunyit) dengan minyak kelapa,Setelah nasi masak,masukkan ikan kembung dan buncis yang telah dicincang,Aduk-aduk sampai mendapatkan konsistensi bubur kasar/cincang,Sajikan.</li>
                            </ul>
                        </div>
                        <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Usia:</strong> Anak 12-23 bulan.</li>
                                <li><strong>Contoh Bahan:</strong> Beras putih 25gr,Hati ayam 50gr,Minyak kelapa 5gr,Bayam 20gr,Santan 50gr.</li>
                                <li><strong>Cara Membuat:</strong> Masak beras sampai menjadi nasi,Membuat hati ayam goreng (goreng/mis hati ayam dengan minyak kelapa),Membuat sayur bayam,Sajikan .</li>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>

            <div id="gizi-2-5" class="tab-content space-y-6">
                <section>
                    <h2 class="text-xl font-bold text-[#d81b60] mb-4">Pemenuhan Gizi & Perawatan Anak Usia 2-5 Tahun</h2>
                    
                    <div class="bg-pink-50 p-5 rounded-2xl border border-pink-100 mb-6">
                        <h3 class="font-bold text-[#d81b60] mb-3 flex items-center">🥗 Pola Makan & Gizi Seimbang</h3>
                        <ul class="list-disc ml-5 text-gray-700 space-y-2 text-sm">
                            <li>Penuhi gizi dengan makanan keluarga yang bervariasi: makanan pokok, lauk-pauk, minyak, sayur, dan buah[cite: 3, 4, 5, 6, 7].</li>
                            <li>Biasakan anak makan 3 kali sehari (pagi, siang, malam) bersama keluarga[cite: 8].</li>
                            <li>Utamakan makanan kaya protein: ikan, telur, tempe, susu, dan tahu[cite: 9].</li>
                            <li>Gizi seimbang harus mengandung karbohidrat, protein, lemak, vitamin, dan mineral[cite: 33].</li>
                        </ul>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-blue-50 p-5 rounded-2xl border border-blue-100">
                            <h3 class="font-bold text-blue-700 mb-3 flex items-center">💧 Kebutuhan Cairan</h3>
                            <ul class="text-sm text-gray-700 space-y-2">
                                <li><strong>Umur 2-3 tahun:</strong> Sekitar 1.300 mL/hari (± 5 gelas belimbing).</li>
                                <li><strong>Umur > 3 tahun:</strong> Sekitar 1.700 mL/hari (± 7 gelas belimbing).</li>
                            </ul>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-blue-50 p-5 rounded-2xl border border-blue-100">
                            <h3 class="font-bold text-blue-700 mb-3 flex items-center">💧 Biasakan mencuci tangan</h3>
                            <ul class="text-sm text-gray-700 space-y-2">
                                <li>Biasakan cuci tangan dan kaki anak dengan air bersih dan sabun setiap habis bermain.</li>
                                <li>Gunting kuku tangan dan kaki secara teratur dan jaga kebersihan.</li>
                            </ul>
                        </div>

                        <div class="bg-purple-50 p-5 rounded-2xl border border-purple-100">
                            <h3 class="font-bold text-purple-700 mb-3 flex items-center">🪥 Perawatan Gigi</h3>
                            <ul class="text-sm text-gray-700 space-y-2">
                                <li>1. Mulai ajari menyikat gigi di depan cermin selama 2 menit, dampingi hingga usia 8 tahun.</li>
                                <li>2. Untuk anak usia 2-6 tahun pasta gigi seukuran 1 biji kacang polong.</li>
                                <li>3. Untuk mengurangi risiko gigi berlubang pada anak :.</li>
                                <li>a. Jangan biasakan anak minum susu dengan botol sambil tiduran.</li>
                                <li>b. jangan membiarkan anak melakukan kebiasaan menghisap ibu jari atau dot (mengempeng).</li>
                                <li>c. Hindari anak dari makan maanan manis yang bersifat lengket di antara waktu makan.</li>
                                <li>d. Biasakan teratur menyikat gigi sebelum tidur.</li>
                                <li>e. Jangan membiasakan anak mengemut makanan.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="bg-orange-50 p-5 rounded-2xl border border-orange-100">
                        <h3 class="font-bold text-orange-700 mb-3 flex items-center">⚠️ Kebiasaan Sehat</h3>
                        <ul class="list-disc ml-5 text-sm text-gray-700 space-y-2">
                            <li>Membiasakan anak makan 3 kali sehari (pagi,siang dan malam) bersama keluarga.</li>
                            <li>Penuhi gizi anak dengan maanan kaya protein seperti ikan,telur,tempe,susu,dan tahu.</li>
                            <li>Penuhi gizi anak dengan mengonsumsi sayuran dan buah-buahan.</li>
                            <li>Batasi anak mengonsumsi makanan selingan yang terlalu manis,asin,dan berlemak.</li>
                            <li>Pastikan anak minum air putih sesuai kebutuhan.</li>
                            <li>Biasakan bermain bersama anak dn melakukan aktivitas fisik setiap hari.</li>
                        </ul>
                    </div>
                </section>
            </div>

           <div id="gizi-29hari-3bulan" class="tab-content space-y-6">
                <section>
                    <h2 class="text-xl font-bold text-[#d81b60] mb-4">👶 Usia 29 Hari - 3 Bulan</h2>
                    
                    <div class="bg-blue-50 p-5 rounded-2xl border border-blue-100 mb-6">
                        <h3 class="font-bold text-blue-700 mb-3">🍼 Nutrisi Utama (ASI)</h3>
                        <p class="text-sm text-gray-700 mb-2">Tetap beri Air Susu Ibu (ASI) sampai usia 6 bulan untuk mencukupi gizi bayi</p>
                        <ul class="grid grid-cols-2 gap-2 text-xs text-gray-600 list-disc ml-5">
                            <li>Karbohidrat & Protein </li>
                            <li>DHA/ARA & Lemak </li>
                            <li>Vitamin & Mineral </li>
                            <li>Antibodi & Hormon </li>
                        </ul>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-pink-50 p-5 rounded-2xl border border-pink-100">
                            <h3 class="font-bold text-pink-700 mb-3">✨ Stimulasi Bayi</h3>
                            <ul class="text-sm text-gray-700 space-y-2">
                                <li>Ciptakan rasa nyaman,aman,senang.</li>
                                <li>Peluk,cium,ayun.</li>
                                <li>Senyum,tatap mata,ajak bicara.</li>
                                <li>Tirukan ocehan dan mimik bayi.</li>
                                <li>Interaksi langsung untuk mngenalkan berbagai suara,bunyi,atau nyanyian.</li>
                                <li>Gantung benda berwarna,berbunyi</li>
                                <li>Meraih,meraba,pegang mainan,angkat kepala</li>
                                <li>Gulingkan kanan-kiri,tengkurap-telentang</li>
                            </ul>
                        </div>

                        
                    </div>

                    <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-200">
                        <p class="text-xs text-yellow-800"><strong>Penting:</strong> Selalu cuci tangan dengan sabun sebelum dan sesudah merawat bayi. Bawa bayi ke Posyandu setiap bulan untuk imunisasi (BCG, Polio, DPT-HB-Hib, PCV, RV)[cite: 84, 86].</p>
                    </div>
                </section>
            </div>

<div id="gizi-3-6bulan" class="tab-content space-y-6">
                <section>
                    <h2 class="text-xl font-bold text-[#d81b60] mb-4">👶 Perawatan Bayi Usia 3 - 6 Bulan</h2>
                    
                    <div class="bg-blue-50 p-5 rounded-2xl border border-blue-100 mb-4">
                        <h3 class="font-bold text-blue-700 mb-2 text-sm">🍼 Nutrisi (Lanjutkan ASI)</h3>
                        <p class="text-sm text-gray-700">Kandungan gizi pada ASI mencukupi kebutuhan bayi hingga usia 6 bulan. Selalu cuci tangan dengan sabun sebelum memegang bayi.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-pink-50 p-5 rounded-2xl border border-pink-100">
                            <h3 class="font-bold text-pink-700 mb-3 text-sm">✨ Stimulasi Menyenangkan</h3>
                            <ul class="text-xs text-gray-700 space-y-2">
                                <li>Peluk,cium,pandang mata,senyum,bicara.</li>
                                <li>Mencari sumber suara.</li>
                                <li>Bermain cilukba,melihat wajah di cermin.</li>
                                <li>Memeluk,mengayun.</li>
                                <li>Melihat,meraih</li>
                                <li>Mengamati benda kecil,benda bergerak</li>
                                <li>Mengambil benda kecil</li>
                                <li>Berguling-guling,duduk</li>
                            </ul>
                        </div>


                    <div class="bg-purple-50 p-5 rounded-2xl border border-purple-100">
                        <h3 class="font-bold text-purple-700 mb-2 text-sm">🪥 Cara Membersihkan Gusi/Gigi Bayi</h3>
                        <ol class="text-xs text-gray-700 list-decimal ml-5 space-y-1">
                            <li>Gendong atau pangku anak dengan satu tangan.</li>
                            <li>Bersihkan gusi secara perlahan dengan kain atau lap basah yang dilingkarkan pada jari telunjuk ibu.</li>
                        </ol>
                    </div>

                    <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-200">
                        <p class="text-xs text-yellow-800"><strong>Penting:</strong> Bawa bayi ke Posyandu setiap bulan untuk pemantauan pertumbuhan, perkembangan, dan imunisasi dosis lengkap.</p>
                    </div>
                </section>
            </div>

            <div class="mt-8 text-center md:text-left">
                <a href="{{ route('layanan.index') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded-full transition">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    <script>
        function openTab(tabId) {
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.remove('active'));
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html>