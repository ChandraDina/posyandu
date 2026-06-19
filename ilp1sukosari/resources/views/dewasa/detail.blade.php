<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dewasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100 p-8">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- DETAIL IDENTITAS --}}
    <div class="bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Detail Data Dewasa</h1>
        <hr class="mb-5">

        <div class="grid grid-cols-2 gap-4 text-sm">
    <p><strong>Nama:</strong> {{ $dewasa->warga->nama ?? '-' }}</p>
    <p><strong>NIK:</strong> {{ $dewasa->nik ?? '-' }}</p>

    <p><strong>Jenis Kelamin:</strong> {{ $dewasa->warga->jenis_kelamin ?? '-' }}</p>
    <p><strong>Tanggal Lahir:</strong> {{ $dewasa->warga->tanggal_lahir ?? '-' }}</p>

    <p><strong>Status Nikah:</strong> {{ $dewasa->warga->status_nikah ?? '-' }}</p>

    <p><strong>Alamat:</strong> {{ $dewasa->warga->alamat ?? '-' }}</p>
</div>
    </div>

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


        </table>
    </div>

    {{-- RIWAYAT PEMERIKSAAN --}}
    <div class="bg-white p-8 rounded-lg shadow overflow-x-auto">

        <h2 class="text-xl font-bold mb-6">
            Riwayat Pemeriksaan Bulanan
        </h2>

       <div class="bg-white p-8 rounded-lg shadow-sm mb-8">

    <div class="space-y-4">

        @forelse($rekapBulanan as $bulan)

        <div
            x-data="{ open:false }"
            class="border border-gray-200 rounded-lg overflow-hidden shadow-sm"
        >

            <button
                @click="open=!open"
                class="w-full p-5 text-left bg-gray-50 hover:bg-gray-100 transition"
            >

                <div>
                    <h3 class="font-bold text-blue-600 text-lg">
                        {{ \Carbon\Carbon::create()->month((int)$bulan->bulan)->translatedFormat('F') }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        Tahun {{ $bulan->tahun }}
                    </p>
                </div>

            </button>

            <div
                x-show="open"
                x-transition
                class="p-5 bg-white border-t border-gray-200"
            >

                @foreach($riwayat as $item)

                @if(
                    date('Y', strtotime($item->tanggal_posyandu)) == $bulan->tahun
                    &&
                    date('n', strtotime($item->tanggal_posyandu)) == $bulan->bulan
                )

                <div class="border border-gray-100 rounded-lg p-4 mb-4 bg-gray-50">

                    <h4 class="font-bold text-gray-700 mb-3 border-b pb-1 border-gray-200">
                        {{ \Carbon\Carbon::parse($item->tanggal_posyandu)->format('d/m/Y') }}
                    </h4>

                   <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm text-gray-700">

    <p><strong>Berat Badan :</strong> {{ $item->berat_badan ?? '-' }} kg</p>

    <p><strong>Tinggi Badan :</strong> {{ $item->tinggi_badan ?? '-' }} cm</p>

    <p><strong>Lingkar Perut :</strong> {{ $item->lingkar_perut ?? '-' }} cm</p>

    <p><strong>Tekanan Darah :</strong> {{ $item->tekanan_darah ?? '-' }}</p>

    <div class="md:col-span-2 mt-2">
        <h5 class="font-bold text-blue-600">
            Faktor Risiko Penyakit Tidak Menular
        </h5>
    </div>

    <p><strong>Merokok :</strong> {{ $item->merokok ?? '-' }}</p>

    <p><strong>Konsumsi Gula Tinggi :</strong> {{ $item->konsumsi_gula_tinggi ?? '-' }}</p>

    <p><strong>Konsumsi Garam Tinggi :</strong> {{ $item->konsumsi_garam_tinggi ?? '-' }}</p>

    <p><strong>Konsumsi Lemak Tinggi :</strong> {{ $item->konsumsi_lemak_tinggi ?? '-' }}</p>

    <p><strong>Makan Sayur Tiap Hari :</strong> {{ $item->makan_sayur_harian ?? '-' }}</p>

    <p><strong>Aktivitas Fisik :</strong> {{ $item->aktivitas_fisik ?? '-' }}</p>

    <div class="md:col-span-2 mt-4">
        <h5 class="font-bold text-blue-600">
            Skrining TB
        </h5>
    </div>

    <p><strong>Batuk Terus Menerus :</strong> {{ $item->batuk_terus_menerus ?? '-' }}</p>

    <p><strong>Demam > 2 Minggu :</strong> {{ $item->demam_lebih_dua_minggu ?? '-' }}</p>

    <p><strong>Kontak Erat Pasien TB :</strong> {{ $item->kontak_erat_pasien_tb ?? '-' }}</p>

    <p><strong>Berat Badan Turun / Tidak Naik :</strong> {{ $item->bb_turun_tidak_naik ?? '-' }}</p>

</div>

                </div>

                @endif

                @endforeach

            </div>

        </div>

        @empty

        <p class="text-gray-500">
            Belum ada data pemeriksaan
        </p>

        @endforelse

    </div>

</div>
    </div>
    {{-- GRAFIK IMT --}}
<div class="bg-white p-8 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-6">
        Grafik IMT Dewasa
    </h2>

    <canvas id="grafikIMT"></canvas>

</div>

<script>
const dataIMT = @json($grafikIMT);

console.log(dataIMT);

const labels = dataIMT.map(item => item.tanggal);
const data = dataIMT.map(item => item.imt);

const ctx = document.getElementById('grafikIMT');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'IMT',
            data: data,
            borderWidth: 2,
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

    {{-- BUTTON --}}
    <a href="{{ request('from') === 'tumbuh_kembang' || session('asal_halaman') === 'tumbuh_kembang' ? route('tumbuh_kembang.index') : route('dewasa') }}"
       class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        ← Kembali
    </a>

</div>

</body>
</html>