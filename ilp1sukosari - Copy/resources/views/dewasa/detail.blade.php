<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dewasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 p-8">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- DETAIL IDENTITAS --}}
    <div class="bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Detail Data Dewasa</h1>
        <hr class="mb-5">

        <div class="grid grid-cols-2 gap-4 text-sm">
            <p><strong>Nama:</strong> {{ $dewasa->nama ?? '-' }}</p>
            <p><strong>NIK:</strong> {{ $dewasa->nik ?? '-' }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $dewasa->jenis_kelamin ?? '-' }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $dewasa->tanggal_lahir ?? '-' }}</p>
            <p><strong>Status Menikah:</strong> {{ $dewasa->status_menikah ?? '_' }}</p>
            <p><strong>Nama Orang Tua:</strong> {{ $dewasa->nama_orangtua ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $dewasa->alamat ?? '-' }}</p>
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

    {{-- RIWAYAT PEMERIKSAAN --}}
    <div class="bg-white p-8 rounded-lg shadow overflow-x-auto">

        <h2 class="text-xl font-bold mb-6">
            Riwayat Pemeriksaan Bulanan
        </h2>

        <table class="w-full border border-gray-300 text-sm">

            <thead class="bg-gray-100">
                <tr>

                    {{-- RIWAYAT --}}
                    <th class="border p-3">Tanggal Posyandu</th>
                    <th class="border p-3">Berat Badan</th>
                    <th class="border p-3">Tinggi Badan</th>
                    <th class="border p-3">Lingkar Perut</th>
                    <th class="border p-3">Tekanan Darah</th>

                    {{-- SKRINING KESEHATAN --}}
                    <th class="border p-3">Nyaman Dirumah</th>
                    <th class="border p-3">Beban Disekolah</th>
                    <th class="border p-3">Masalah Tubuh</th>
                    <th class="border p-3">Punya Teman</th>
                    <th class="border p-3">Merokok / Alkohol</th>

                    {{-- SKRINING TBC --}}
                    <th class="border p-3">Batuk Terus</th>
                    <th class="border p-3">Demam > 2 Minggu</th>
                    <th class="border p-3">Kontak Pasien TB</th>
                    <th class="border p-3">BB Turun</th>

                    {{-- LAYANAN --}}
                    <th class="border p-3">Riwayat Hipertensi</th>
                    <th class="border p-3">Riwayat DM</th>
                    <th class="border p-3">Riwayat Stroke</th>
                    <th class="border p-3">Riwayat Jantung</th>
                    <th class="border p-3">Riwayat Asma</th>

                </tr>
            </thead>

            <tbody>

                @forelse($riwayat as $item)

                    <tr>

                        {{-- RIWAYAT --}}
                        <td class="border p-3">
                            {{ $item->tanggal_posyandu ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->berat_badan ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->tinggi_badan ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->lingkar_perut ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->tekanan_darah ?? '-' }}
                        </td>

                        {{-- SKRINING KESEHATAN --}}
                        <td class="border p-3">
                            {{ $item->nyaman_dirumah ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->beban_disekolah ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->masalah_tubuh ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->punya_teman ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->merokok_alkohol ?? '-' }}
                        </td>

                        {{-- SKRINING TBC --}}
                        <td class="border p-3">
                            {{ $item->batuk_terus ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->demam_dua_minggu ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->kontak_tb ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->bb_turun ?? '-' }}
                        </td>

                        {{-- LAYANAN --}}
                        <td class="border p-3">
                            {{ $item->riwayat_hipertensi ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->riwayat_dm ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->riwayat_stroke ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->riwayat_jantung ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $item->riwayat_asma ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="19"
                            class="border p-3 text-center text-gray-500">
                            Belum ada riwayat pemeriksaan
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>
    {{-- GRAFIK IMT --}}
<div class="bg-white p-8 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-6">
        Grafik IMT Dewasa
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

    {{-- BUTTON --}}
    <a href="{{ route('dewasa') }}"
       class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        ← Kembali
    </a>

</div>

</body>
</html>