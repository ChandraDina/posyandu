<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Remaja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100 p-8">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- DETAIL IDENTITAS --}}
    <div class="bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Detail Data Remaja</h1>
        <hr class="mb-5">

        <div class="grid grid-cols-2 gap-4 text-sm">
            <p><strong>Nama:</strong> {{ $remaja->nama ?? '-' }}</p>
            <p><strong>NIK:</strong> {{ $remaja->nik ?? '-' }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $remaja->jenis_kelamin ?? '-' }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $remaja->tanggal_lahir ?? '-' }}</p>
            <p><strong>Nama Orang Tua:</strong> {{ $remaja->nama_orangtua ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $remaja->alamat ?? '-' }}</p>
        </div>
    </div>

    {{-- REKAP TAHUNAN --}}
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
<div class="bg-white p-8 rounded-lg shadow-sm mb-8">

    <h2 class="text-xl font-bold mb-6 text-gray-900">
        Rekap Pemeriksaan Per Bulan
    </h2>

    <div class="space-y-4">

        @forelse($rekapBulanan as $bulan)

        <div
            x-data="{ open:false }"
            class="border border-gray-200 rounded-lg overflow-hidden shadow-sm"
        >

            <button
                @click="open=!open"
                class="w-full p-5 text-left bg-gray-50 hover:bg-gray-100 transition flex justify-between items-center"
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

                @foreach($riwayatPemeriksaan as $item)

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

                        <p><strong>Lingkar Perut :</strong> {{ $item->lingkar_perut ?? '-' }}</p>

                        <p><strong>Tekanan Darah :</strong> {{ $item->tekanan_darah ?? '-' }}</p>

                        <p><strong>Nyaman Dirumah :</strong> {{ $item->nyaman_dirumah ?? '-' }}</p>

                        <p><strong>Beban Disekolah :</strong> {{ $item->beban_disekolah ?? '-' }}</p>

                        <p><strong>Masalah Tubuh :</strong> {{ $item->masalah_tubuh ?? '-' }}</p>

                        <p><strong>Punya Teman :</strong> {{ $item->punya_teman ?? '-' }}</p>

                        <p><strong>Merokok / Alkohol :</strong> {{ $item->merokok_alkohol ?? '-' }}</p>

                        <p><strong>Batuk Terus :</strong> {{ $item->batuk_terus ?? '-' }}</p>

                        <p><strong>Demam > 2 Minggu :</strong> {{ $item->demam_dua_minggu ?? '-' }}</p>

                        <p><strong>Kontak Pasien TB :</strong> {{ $item->kontak_tb ?? '-' }}</p>

                        <p><strong>BB Turun :</strong> {{ $item->bb_turun ?? '-' }}</p>

                        <p><strong>Riwayat Hipertensi :</strong> {{ $item->riwayat_hipertensi ?? '-' }}</p>

                        <p><strong>Riwayat DM :</strong> {{ $item->riwayat_dm ?? '-' }}</p>

                        <p><strong>Riwayat Stroke :</strong> {{ $item->riwayat_stroke ?? '-' }}</p>

                        <p><strong>Riwayat Jantung :</strong> {{ $item->riwayat_jantung ?? '-' }}</p>

                        <p><strong>Riwayat Asma :</strong> {{ $item->riwayat_asma ?? '-' }}</p>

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
<div class="bg-white p-8 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-6">
        Grafik IMT Remaja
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

<p>{{ request('from') }}</p>
    {{-- BUTTON --}}
   @if(session('asal_halaman') == 'tumbuh_kembang')

    <a href="{{ route('tumbuh_kembang.index') }}"
       class="bg-blue-500 text-white px-4 py-2 rounded">
        ← Kembali
    </a>

@else

    <a href="{{ route('remaja') }}"
       class="bg-blue-500 text-white px-4 py-2 rounded">
        ← Kembali
    </a>

@endif

</div>

</body>
</html>