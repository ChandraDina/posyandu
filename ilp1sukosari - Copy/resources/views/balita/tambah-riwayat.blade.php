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