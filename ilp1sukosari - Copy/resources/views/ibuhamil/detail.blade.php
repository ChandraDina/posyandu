<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Ibu Hamil</title>
    <script src="https://cdn.tailwindcss.com"></script>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto">

    <!-- IDENTITAS -->
    <div class="bg-white p-8 rounded-lg shadow-md mb-8">
        <h1 class="text-2xl font-bold mb-4">Detail Data Ibu Hamil</h1>
        <hr class="mb-4">

        <div class="grid grid-cols-2 gap-4">
            <p><strong>Nama Ibu:</strong> {{ $ibu->nama }}</p>
            <p><strong>NIK:</strong> {{ $ibu->nik }}</p>
            <p><strong>Nama Suami:</strong> {{ $ibu->nama_suami }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $ibu->tanggal_lahir }}</p>
            <p><strong>Alamat:</strong> {{ $ibu->alamat ?? '-' }}</p>
            <p><strong>No HP:</strong> {{ $ibu->no_hp ?? '-' }}</p>
        </div>
    </div>

    <!-- REKAP TAHUN -->
    {{-- REKAP TAHUNAN --}}
<div class="bg-white p-8 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">
        Rekap Pemeriksaan Per Tahun
    </h2>

    @forelse($rekapTahunan as $item)

        <div class="border rounded-lg p-4 mb-3 bg-gray-50">
            <div class="grid grid-cols-2 gap-4 text-sm">

                <p>
                    <strong>Tahun :</strong>
                    {{ $item->tahun }}
                </p>

                <p>
                    <strong>Jumlah Pemeriksaan :</strong>
                    {{ $item->jumlah }} kali
                </p>

            </div>
        </div>

    @empty

        <div class="text-gray-500">
            Belum ada data pemeriksaan
        </div>

    @endforelse
</div>
    
     <!-- REKAP BULAN -->
<div class="bg-white p-8 rounded-lg shadow-md mb-8">

    <h2 class="text-xl font-bold mb-4">
        Rekap Pemeriksaan Per Bulan
    </h2>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Tahun</th>
                <th class="border p-2">Bulan</th>
                <th class="border p-2">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rekapBulanan as $item)
            <tr>
                <td class="border p-2">{{ $item->tahun }}</td>
                <td class="border p-2">{{ $item->bulan }}</td>
                <td class="border p-2">{{ $item->jumlah }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="border p-3 text-center">
                    Belum ada data
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
   <!-- RIWAYAT -->
<div class="bg-white p-8 rounded-lg shadow-md mb-8">

    <h2 class="text-xl font-bold mb-4">
        Riwayat Pemeriksaan Bulanan
    </h2>

    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Tanggal Posyandu</th>
                    <th class="border p-2">Berat Badan</th>
                    <th class="border p-2">Tinggi Badan</th>
                    <th class="border p-2">Lingkar Lengan Atas</th>
                    <th class="border p-2">Tekanan Darah</th>
                    <th class="border p-2">Tablet Tambah Darah</th>
                    <th class="border p-2">Kelas Ibu Hamil</th>
                    <th class="border p-2">Usia Kehamilan</th>
                    <th class="border p-2">TFU</th>
                    <th class="border p-2">DJJ</th>
                    <th class="border p-2">Tablet FE</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $item)
                <tr>
                    <td class="border p-2">
                        {{ \Carbon\Carbon::parse($item->tanggal_posyandu)->format('d/m/Y') }}
                    </td>
                    <td class="border p-2">{{ $item->berat_badan ?? '-' }}</td>
                    <td class="border p-2">{{ $item->tinggi_badan ?? '-' }}</td>
                    <td class="border p-2">{{ $item->lingkar_lengan_atas ?? '-' }}</td>
                    <td class="border p-2">{{ $item->tekanan_darah ?? '-' }}</td>
                    <td class="border p-2">{{ $item->tablet_tambah_darah ?? '-' }}</td>
                    <td class="border p-2">{{ $item->kelas_ibu_hamil ?? '-' }}</td>
                    <td class="border p-2">{{ $item->usia_kehamilan ?? '-' }}</td>
                    <td class="border p-2">{{ $item->mt_bumil_kek ?? '-' }}</td>
                    <td class="border p-2">{{ $item->edukasi ?? '-' }}</td>
                    <td class="border p-2">{{ $item->rujuk ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="border p-3 text-center text-gray-500">
                        Belum ada data pemeriksaan
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
        {{-- GRAFIK IMT --}}
<div class="bg-white p-8 rounded-lg shadow-md mt-8 mb-8">

    <h2 class="text-xl font-bold mb-6">
        Grafik IMT Ibu Hamil
    </h2>

    <canvas id="grafikIMT" height="100"></canvas>

</div>

<script>

const dataIMT = @json($grafikIMT);

const labels = dataIMT.map(item => item.tanggal);
const data = dataIMT.map(item => item.imt);

new Chart(document.getElementById('grafikIMT'), {

    type: 'line',

    data: {
        labels: labels,

        datasets: [{
            label: 'IMT',
            data: data,
            tension: 0.3
        }]
    },

    options: {
        responsive: true,

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }

});

</script>

        <div class="mt-6">
            <a href="{{ route('ibuhamil') }}"
               class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Kembali
            </a>
        </div>

    </div>

</div>

</body>
</html>