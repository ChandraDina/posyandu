<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Ibu Hamil</title>
    <script src="https://cdn.tailwindcss.com"></script>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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

  {{-- RIWAYAT PEMERIKSAAN BULANAN --}}
<div class="bg-white p-8 rounded-lg shadow-sm mb-8">

    <h2 class="text-xl font-bold mb-6 text-gray-900">
        Riwayat Pemeriksaan Bulanan
    </h2>

    <div class="space-y-4">

        @forelse($rekapBulanan as $bulan)

        <div
            x-data="{ open:false }"
            class="border border-gray-200 rounded-lg overflow-hidden shadow-sm"
        >

           <button
    @click="open=!open"
    class="w-full px-6 py-4 bg-pink-50 hover:bg-pink-100 transition flex justify-between items-center"
>
    <div>
        <h3 class="font-bold text-pink-700 text-lg">
            {{ \Carbon\Carbon::create()->month((int)$bulan->bulan)->translatedFormat('F') }}
        </h3>

        <p class="text-sm text-gray-500">
            Tahun {{ $bulan->tahun }}
        </p>
    </div>

    <div class="text-xl font-bold text-pink-700">
        <span x-show="!open">+</span>
        <span x-show="open">−</span>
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

                    <h4 class="font-bold text-gray-700 mb-3 border-b pb-1">
                        {{ \Carbon\Carbon::parse($item->tanggal_posyandu)->format('d/m/Y') }}
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm">

                        <p><strong>Berat Badan :</strong> {{ $item->berat_badan ?? '-' }} kg</p>

                        <p><strong>Tinggi Badan :</strong> {{ $item->tinggi_badan ?? '-' }} cm</p>

                        <p><strong>Lingkar Lengan :</strong> {{ $item->lingkar_lengan_atas ?? '-' }} cm</p>

                        <p><strong>Tekanan Darah :</strong> {{ $item->tekanan_darah ?? '-' }}</p>

                        <p><strong>Tablet Tambah Darah :</strong> {{ $item->tablet_tambah_darah ?? '-' }}</p>

                        <p><strong>Kelas Ibu Hamil :</strong> {{ $item->kelas_ibu ?? '-' }}</p>

                        <p><strong>Usia Kehamilan :</strong> {{ $item->usia_kehamilan ?? '-' }}</p>

                        <p><strong>MT Bumil KEK :</strong> {{ $item->bumil_kek ?? '-' }}</p>

                        <p><strong>Rujuk :</strong> {{ $item->rujuk ?? '-' }}</p>

                        <p><strong>Edukasi :</strong> {{ $item->edukasi ?? '-' }}</p>

                        <p class="md:col-span-2">
                            <strong>Skrining TB :</strong>

                            @php
                                $skrining = [];

                                if($item->skrining_tb){
                                    $skrining = is_array($item->skrining_tb)
                                        ? $item->skrining_tb
                                        : json_decode($item->skrining_tb, true);
                                }
                            @endphp

                            {{ !empty($skrining) ? implode(', ', $skrining) : '-' }}
                        </p>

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
            <a href="{{ request('from') === 'tumbuh_kembang' || session('asal_halaman') === 'tumbuh_kembang' ? route('tumbuh_kembang.index') : route('ibuhamil') }}"
               class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Kembali
            </a>
        </div>

    </div>

</div>

</body>
</html>