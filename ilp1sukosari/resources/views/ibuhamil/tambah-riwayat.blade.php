<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Riwayat Ibu Hamil</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-10">

    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-[#2D6A8E] text-white px-8 py-5">
            <h1 class="text-2xl font-bold">
                Tambah Riwayat Pemeriksaan
            </h1>

            <p class="text-sm opacity-80 mt-1">
                Tambahkan pemeriksaan bulan berikutnya
            </p>
        </div>

        <form action="{{ route('ibuhamil.storeBulanan') }}" method="POST">
            @csrf

            <div class="p-8 space-y-8">

                <!-- IDENTITAS -->
                <div>
                    <h2 class="font-bold text-lg mb-5 text-[#2D6A8E]">
                        Identitas Remaja
                    </h2>

                    <div class="grid grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Nama
                            </label>

                            <input
                                type="text"
                                value="{{ $ibuhamil->nama }}"
                                class="w-full border rounded-lg p-3 bg-gray-100"
                                readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">
                                NIK
                            </label>

                            <input
                                type="text"
                                name="nik"
                                value="{{ $ibuhamil->nik }}"
                                class="w-full border rounded-lg p-3 bg-gray-100"
                                readonly>
                        </div>

                    </div>
                </div>

                <!-- RIWAYAT BARU -->
                <div>

                    <h2 class="font-bold text-lg mb-5 text-[#2D6A8E]">
                        Pemeriksaan Baru
                    </h2>

                    <div class="grid grid-cols-2 gap-6">

                        <div class="col-span-2">
                            <label class="block text-sm font-bold mb-2">
                                Tanggal Posyandu
                            </label>

                            <input
                                type="date"
                                name="tanggal_posyandu"
                                class="w-full border rounded-lg p-3"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Berat Badan
                            </label>

                            <input
                                type="text"
                                name="berat_badan"
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Tinggi Badan
                            </label>

                            <input
                                type="text"
                                name="tinggi_badan"
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Lingkar Perut
                            </label>

                            <input
                                type="text"
                                name="lingkar_perut"
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Tekanan Darah
                            </label>

                            <input
                                type="text"
                                name="tekanan_darah"
                                class="w-full border rounded-lg p-3"
                                placeholder="120/80">
                        </div>

                    </div>

                </div>

            </div>

            <div class="bg-gray-50 px-8 py-5 flex justify-end gap-3">

                <a href="{{ route('ibuhamil.detail', $ibuhamil->nik) }}"
                   class="px-6 py-3 border rounded-lg font-bold text-gray-600">
                    Batal
                </a>

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-bold">
                    Simpan Data
                </button>

            </div>

        </form>

    </div>

</body>
</html>