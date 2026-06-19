<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto space-y-8">

    <!-- IDENTITAS -->
    <div class="bg-white p-8 rounded-lg shadow-md mb-8">
        <h1 class="text-2xl font-bold mb-4">Detail Data Lansia</h1>
        <hr class="mb-4">

        <div class="grid grid-cols-2 gap-4 text-sm">
            <p><strong>Nama:</strong> {{ $lansia->nama }}</p>
            <p><strong>NIK:</strong> {{ $lansia->nik }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $lansia->jenis_kelamin ?? '-' }}</p>
            <p><strong>Tanggal Lahir:</strong>{{ \Carbon\Carbon::parse($lansia->tanggal_lahir)->format('d/m/Y') }}</p>
            <p><strong>Status Nikah:</strong> {{ $lansia->status_nikah ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $lansia->alamat ?? '-' }}</p>
        </div>
    </div>

    <!-- REKAP TAHUN -->
    <div class="bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4">
        Rekap Pemeriksaan Per Tahun
    </h2>

    @forelse($perTahun as $item)

        <div class="grid grid-cols-2 gap-4 mb-4 border-b pb-4">

            <p>
                <strong>Tahun :</strong>
                {{ $item->tahun }}
            </p>

            <p>
                <strong>Jumlah Pemeriksaan :</strong>
                {{ $item->jumlah }} kali
            </p>

        </div>

    @empty

        <p class="text-gray-500">
            Belum ada data pemeriksaan
        </p>

    @endforelse
</div>
    
      {{-- REKAP BULANAN --}}
    <div class="bg-white p-8 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Rekap Pemeriksaan Per Bulan</h2>

        <table class="w-full border border-gray-300 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-3">Tahun</th>
                    <th class="border p-3">Bulan</th>
                    <th class="border p-3">Jumlah</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rekapBulanan as $item)
                    <tr>
                        <td class="border p-3">{{ $item->tahun }}</td>
                        <td class="border p-3">{{ $item->bulan }}</td>
                        <td class="border p-3">{{ $item->jumlah }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="border p-3 text-center text-gray-500">
                            Belum ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
     <!-- RIWAYAT -->
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Riwayat Pemeriksaan Lansia</h2>

        <div class="overflow-x-auto">
            <table class="w-full border text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Tanggal Posyandu</th>
                        <th class="border p-2">BB</th>
                        <th class="border p-2">TB</th>
                        <th class="border p-2">IMT</th>
                        <th class="border p-2">Lingkar Perut</th>
                        <th class="border p-2">Tensi</th>
                        <th class="border p-2">GDS</th>
                        <th class="border p-2">Kolesterol</th>
                        <th class="border p-2">Asam Urat</th>
                        <th class="border p-2">KB</th>
                        <th class="border p-2">Edukasi</th>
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
                        <td class="border p-2">{{ $item->imt ?? '-' }}</td>
                        <td class="border p-2">{{ $item->lingkar_perut ?? '-' }}</td>
                        <td class="border p-2">{{ $item->tensi ?? '-' }}</td>
                        <td class="border p-2">{{ $item->gds ?? '-' }}</td>
                        <td class="border p-2">{{ $item->kolesterol ?? '-' }}</td>
                        <td class="border p-2">{{ $item->asam_urat ?? '-' }}</td>
                        <td class="border p-2">{{ $item->kb ?? '-' }}</td>
                        <td class="border p-2">{{ $item->edukasi ?? '-' }}</td>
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

    <div class="bg-white p-6 rounded shadow mt-6">
    <h2 class="text-xl font-bold mb-4">Grafik IMT Lansia</h2>

    <canvas id="grafikIMT"></canvas>
    <script>
const labels = [
    @foreach($grafikIMT as $item)
        "{{ $item['tanggal'] }}",
    @endforeach
];

const dataIMT = [
    @foreach($grafikIMT as $item)
        {{ $item['imt'] }},
    @endforeach
];

const ctx = document.getElementById('grafikIMT');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'IMT',
            data: dataIMT,
            borderWidth: 2,
            tension: 0.3
        }]
    },
    options: {
        responsive: true
    }
});
</script>
</div>


       

   
         <script>
const labels = [
    @foreach($grafikIMT as $item)
        "{{ $item['tanggal'] }}",
    @endforeach
];

const dataIMT = [
    @foreach($grafikIMT as $item)
        {{ $item['imt'] }},
    @endforeach
];

const ctx = document.getElementById('grafikIMT');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'IMT',
            data: dataIMT,
            borderWidth: 2,
            tension: 0.3
        }]
    },
    options: {
        responsive: true
    }
});
</script>

        <div class="mt-6">
            <a href="{{ route('lansia') }}"
               class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Kembali
            </a>
        </div>

    </div>

</div>
<script>
const labels = [
    @foreach($grafikIMT as $item)
        "{{ $item['tanggal'] }}",
    @endforeach
];

const dataIMT = [
    @foreach($grafikIMT as $item)
        {{ $item['imt'] }},
    @endforeach
];
</script>

</body>
</html>