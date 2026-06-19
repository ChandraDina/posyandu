<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Data Remaja & Dewasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-blue-600 p-4 text-white">
            <h2 class="text-2xl font-bold">Detail Data Remaja & Dewasa</h2>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-gray-50 p-4 rounded-md">
                <div>
                    <p class="text-sm text-gray-500">Nama Lengkap</p>
                    <p class="font-bold text-lg text-gray-800">{{ $remaja->nama }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">NIK</p>
                    <p class="font-bold text-lg text-gray-800">{{ $remaja->nik }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Lahir</p>
                    <p class="font-semibold">{{ $remaja->tgl_lahir }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jenis Kelamin</p>
                    <p class="font-semibold">{{ $remaja->jenis_kelamin }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Nama Orang Tua</p>
                    <p class="font-semibold">{{ $remaja->nama_ortu }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="font-semibold">{{ $remaja->alamat }}</p>
                </div>
            </div>

            <h3 class="text-xl font-bold mb-4 text-gray-700 border-b-2 border-blue-500 inline-block">Riwayat Pemeriksaan Bulanan</h3>
            
            <div class="overflow-x-auto mt-4">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="border border-gray-300 p-2">Tanggal</th>
                            <th class="border border-gray-300 p-2">JK</th>
                            <th class="border border-gray-300 p-2">Berat (kg)</th>
                            <th class="border border-gray-300 p-2">Tinggi (cm)</th>
                            <th class="border border-gray-300 p-2">Lingkar Perut (cm)</th>
                            <th class="border border-gray-300 p-2">Tekanan Darah</th>
                            <th class="border border-gray-300 p-2">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $item)
                        <tr class="text-center hover:bg-gray-50">
                            <td class="border border-gray-300 p-2">{{ $item->tgl_posyandu }}</td>
                            <td class="border border-gray-300 p-2">{{ $item->jenis_kelamin == 'Perempuan' ? 'P' : 'L' }}</td>
                            <td class="border border-gray-300 p-2">{{ $item->berat_badan }}</td>
                            <td class="border border-gray-300 p-2">{{ $item->tinggi_badan }}</td>
                            <td class="border border-gray-300 p-2">{{ $item->lingkar_perut ?? '-' }}</td>
                            <td class="border border-gray-300 p-2">{{ $item->tekanan_darah ?? '-' }}</td>
                            <td class="border border-gray-300 p-2 text-left text-sm">{{ $item->catatan_layanan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center p-4 text-gray-500 italic">Belum ada riwayat pemeriksaan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                <a href="{{ route('remaja') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

</body>
</html>