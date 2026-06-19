<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto space-y-8">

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

    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Rekap Pemeriksaan Per Tahun</h2>
        @forelse($perTahun as $item)
            <div class="grid grid-cols-2 gap-4 mb-4 border-b pb-4">
                <p><strong>Tahun :</strong> {{ $item->tahun }}</p>
                <p><strong>Jumlah Pemeriksaan :</strong> {{ $item->jumlah }} kali</p>
            </div>
        @empty
            <p class="text-gray-500">Belum ada data pemeriksaan</p>
        @endforelse
    </div>
    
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
                        <td class="border p-3">{{ \Carbon\Carbon::create()->month((int)$item->bulan)->translatedFormat('F') }}</td>
                        <td class="border p-3">{{ $item->jumlah }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="border p-3 text-center text-gray-500">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white p-8 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-6">Riwayat Pemeriksaan Bulanan</h2>

        <div class="space-y-4">
            @forelse($rekapBulanan as $bulan)
            <div x-data="{ open: false }" class="border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                <button @click="open = !open" class="w-full p-5 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-blue-600 text-lg">
                            {{ \Carbon\Carbon::create()->month((int)$bulan->bulan)->translatedFormat('F') }}
                        </h3>
                        <p class="text-sm text-gray-500">Tahun {{ $bulan->tahun }}</p>
                    </div>
                    <span x-text="open ? '▲' : '▼'"></span>
                </button>

                <div x-show="open" x-transition class="p-5 bg-white border-t">
                    @foreach($riwayat as $item)
                        @php
                            $tglPosyandu = \Carbon\Carbon::parse($item->tanggal_posyandu);
                            $tahunSama = ($tglPosyandu->format('Y') == $bulan->tahun) || ($tglPosyandu->format('y') == $bulan->tahun);
                            $bulanSama = $tglPosyandu->month == $bulan->bulan;
                        @endphp

                        @if($tahunSama && $bulanSama)
                        <div class="border rounded-lg p-4 mb-4 bg-gray-50">
                            <h4 class="font-bold text-gray-700 mb-3 border-b pb-2">
                                Pemeriksaan {{ $tglPosyandu->format('d/m/Y') }}
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm">
                                <p><strong>Berat Badan :</strong> {{ $item->berat_badan ?? '-' }} kg</p>
                                <p><strong>Tinggi Badan :</strong> {{ $item->tinggi_badan ?? '-' }} cm</p>
                                <p><strong>Lingkar Perut :</strong> {{ $item->lingkar_perut ?? '-' }} cm</p>
                                <p><strong>Tekanan Darah :</strong> {{ $item->tekanan_darah ?? $item->tensi ?? '-' }} mmHg</p>
                                
                                @if(isset($item->gds)) <p><strong>GDS :</strong> {{ $item->gds }} mg/dL</p> @endif
                                @if(isset($item->kolesterol)) <p><strong>Kolesterol :</strong> {{ $item->kolesterol }} mg/dL</p> @endif
                                @if(isset($item->asam_urat)) <p><strong>Asam Urat :</strong> {{ $item->asam_urat }} mg/dL</p> @endif
                                
                                <p class="md:col-span-2"><strong>Edukasi :</strong> {{ $item->edukasi ?? '-' }}</p>
                                
                                <div class="md:col-span-2 mt-2 p-3 bg-white border rounded">
                                    <strong class="text-gray-700 block mb-1">Wawancara Faktor Risiko Penyakit:</strong>
                                    <p class="text-gray-600 italic">
                                        {{ $item->wawancara_faktor_penyakit ?? $item->faktor_risiko ?? $item->keluhan ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @empty
                <p class="text-gray-500">Belum ada data pemeriksaan</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow mt-6">
        <h2 class="text-xl font-bold mb-4">Grafik IMT Lansia</h2>
        <canvas id="grafikIMT"></canvas>
    </div>

    <div class="mt-6">
        <a href="{{ request('from') === 'tumbuh_kembang' || session('asal_halaman') === 'tumbuh_kembang' ? route('tumbuh_kembang.index') : route('lansia') }}" class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            ← Kembali
        </a>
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
        {{ $item['imt'] ?? 0 }},
    @endforeach
];

const ctx = document.getElementById('grafikIMT');
if(ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'IMT',
                data: dataIMT,
                borderWidth: 2,
                tension: 0.3,
                borderColor: '#2563eb'
            }]
        },
        options: {
            responsive: true
        }
    });
}
</script>

</body>
</html>