<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Riwayat Balita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">

    <div class="bg-blue-700 text-white p-6">
        <h1 class="text-2xl font-bold">
            Tambah Riwayat Pemeriksaan
        </h1>
        <p class="text-sm opacity-90 mt-1">
            Tambahkan pemeriksaan bulan berikutnya
        </p>
    </div>

    <form action="{{ route('balita.storeRiwayat') }}" method="POST">
        @csrf

        <div class="p-8 space-y-8">

            <div>
                <h2 class="text-xl font-bold text-blue-700 mb-5">
                    Identitas Balita
                </h2>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="font-semibold block mb-2">
                            Nama Balita
                        </label>
                        <input type="text"
                               value="{{ $balita->nama_balita }}"
                               class="w-full border rounded-lg px-4 py-3 bg-gray-100 cursor-not-allowed"
                               readonly>
                        <input type="hidden"
                               name="nama_balita"
                               value="{{ $balita->nama_balita }}">
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            NIK
                        </label>
                        <input type="text"
                               value="{{ $balita->nik }}"
                               class="w-full border rounded-lg px-4 py-3 bg-gray-100 cursor-not-allowed"
                               readonly>
                        <input type="hidden"
                               name="nik"
                               value="{{ $balita->nik }}">
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-blue-700 mb-5">
                    Pemeriksaan Baru
                </h2>

                <div class="grid grid-cols-2 gap-5">
                    <div class="col-span-2">
                        <label class="font-semibold block mb-2">
                            Tanggal Posyandu
                        </label>
                        <input type="date"
                               name="tanggal_posyandu"
                               class="w-full border rounded-lg px-4 py-3"
                               required>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Berat Badan (kg)
                        </label>
                        <input type="number"
                               step="0.1"
                               name="berat_badan"
                               class="w-full border rounded-lg px-4 py-3"
                               required>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Panjang / Tinggi Badan (cm)
                        </label>
                        <input type="number"
                               step="0.1"
                               name="tinggi_badan"
                               class="w-full border rounded-lg px-4 py-3"
                               required>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Lingkar Kepala (cm)
                        </label>
                        <input type="number"
                               step="0.1"
                               name="lingkar_kepala"
                               class="w-full border rounded-lg px-4 py-3">
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Lingkar Lengan (cm)
                        </label>
                        <input type="number"
                               step="0.1"
                               name="lingkar_lengan"
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                </div>
            </div>

            <!-- BAGIAN SKRINING TBC -->
            <div>
                <h2 class="text-xl font-bold text-red-600 mb-5">
                    Skrining TBC
                </h2>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="font-semibold block mb-2">
                            Batuk Terus Menerus
                        </label>
                        <select name="batuk_terus_menerus" class="w-full border rounded-lg px-4 py-3">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Demam Lebih Dari 2 Minggu
                        </label>
                        <select name="demam_lebih_2_minggu" class="w-full border rounded-lg px-4 py-3">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Berat Badan Tidak Naik / Turun
                        </label>
                        <select name="bb_tidak_naik" class="w-full border rounded-lg px-4 py-3">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Kontak Erat Dengan Pasien TB
                        </label>
                        <select name="kontak_erat_tb" class="w-full border rounded-lg px-4 py-3">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- BAGIAN PELAYANAN KESEHATAN SESUAI GAMBAR -->
            <div>
                <h2 class="text-xl font-bold text-green-600 mb-5">
                    Pelayanan Kesehatan
                </h2>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="font-semibold block mb-2">
                            ASI
                        </label>
                        <select name="asi" class="w-full border rounded-lg px-4 py-3">
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            MPASI
                        </label>
                        <select name="mpasi" class="w-full border rounded-lg px-4 py-3">
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Imunisasi
                        </label>
                        <select name="imunisasi" class="w-full border rounded-lg px-4 py-3">
                            <option value="Lengkap">Lengkap</option>
                            <option value="Belum Lengkap">Belum Lengkap</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Vitamin A
                        </label>
                        <select name="vitamin_a" class="w-full border rounded-lg px-4 py-3">
                            <option value="Diberikan">Diberikan</option>
                            <option value="Belum Diberikan">Belum Diberikan</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            Obat Cacing
                        </label>
                        <select name="obat_cacing" class="w-full border rounded-lg px-4 py-3">
                            <option value="Diberikan">Diberikan</option>
                            <option value="Belum Diberikan">Belum Diberikan</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold block mb-2">
                            MT Pangan Lokal
                        </label>
                        <select name="mt_pangan_lokal" class="w-full border rounded-lg px-4 py-3">
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="bg-gray-50 px-8 py-5 flex justify-end gap-3">
            <a href="/balita" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg shadow transition duration-200 inline-block">
                Batal
            </a>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow transition duration-200">
                Simpan Data
            </button>
        </div>

    </form>
</div>

</body>
</html>