<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Balita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto">

    <div class="bg-white rounded-lg shadow-sm mb-8">

    <div class="p-8 border-b">
        <h1 class="text-2xl font-bold text-gray-900">
            Detail Data Balita
        </h1>
    </div>

    <div class="p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-20 text-gray-800">

            <div>
                <p class="mb-6">
                    <strong>Nama:</strong>
                    {{ $balita->nama_balita }}
                </p>

                <p class="mb-6">
                    <strong>Jenis Kelamin:</strong>
                    {{ $balita->jenis_kelamin == 'L' ? 'L' : 'P' }}
                </p>

                <p>
                    <strong>Nama Orang Tua:</strong>
                    {{ $balita->nama_orangtua ?? '-' }}
                </p>

                 <p>
        <strong>Panjang Badan Lahir:</strong>
        {{ $balita->panjang_badan_lahir ?? '-' }} cm
    </p>
            </div>

            <div>
                <p class="mb-6">
                    <strong>NIK:</strong>
                    {{ $balita->nik }}
                </p>

                <p class="mb-6">
                    <strong>Tanggal Lahir:</strong>
                    {{ $balita->tanggal_lahir }}
                </p>

                <p>
                    <strong>Alamat:</strong>
                    {{ $balita->alamat ?? '-' }}
                </p>

                <p class="mb-6">
        <strong>Berat Badan Lahir:</strong>
        {{ $balita->berat_badan_lahir ?? '-' }} kg
    </p>
            </div>

        </div>
    </div>

</div>

    <div class="bg-white p-8 rounded-lg shadow-sm mb-8">
        <h2 class="text-xl font-bold mb-4 text-gray-900">Rekap Pemeriksaan Per Tahun</h2>
        
        @forelse($perTahun as $item)
            <div class="grid grid-cols-2 gap-4 py-2">
                <p class="text-sm">
                    <strong>Tahun :</strong> {{ $item->tahun }}
                </p>
                <p class="text-sm">
                    <strong>Jumlah Pemeriksaan :</strong> {{ $item->jumlah }} kali
                </p>
            </div>
            @if(!$loop->last)
                <hr class="my-2 border-gray-100">
            @endif
        @empty
            <p class="text-gray-500 text-sm">Belum ada data pemeriksaan</p>
        @endforelse
    </div>

    <div class="bg-white p-8 rounded-lg shadow-sm mb-8">
        <h2 class="text-xl font-bold mb-6 text-gray-900">Rekap Pemeriksaan Per Bulan</h2>

        <div class="space-y-4">
            @forelse($perBulan as $bulan)
            <div x-data="{ open: false }" class="border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                
                <button @click="open = !open" class="w-full p-5 text-left bg-gray-50 hover:bg-gray-100 transition flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-blue-600 text-lg">
                            {{ \Carbon\Carbon::create()->month((int)$bulan->bulan)->translatedFormat('F') }}
                        </h3>
                        <p class="text-sm text-gray-500">Tahun {{ $bulan->tahun }}</p>
                    </div>
                </button>

                <div x-show="open" x-transition class="p-5 bg-white border-t border-gray-200">
                    @foreach($riwayat as $item)
                        @if(date('Y', strtotime($item->tanggal_posyandu)) == $bulan->tahun && date('n', strtotime($item->tanggal_posyandu)) == $bulan->bulan)
                        
                        <div class="border border-gray-100 rounded-lg p-4 mb-4 bg-gray-50 last:mb-0">
                            <h4 class="font-bold text-gray-700 mb-3 border-b pb-1 border-gray-200">
                                {{ \Carbon\Carbon::parse($item->tanggal_posyandu)->format('d/m/Y') }}
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm text-gray-600">

    <p><strong>Berat :</strong> {{ $item->berat_badan }} kg</p>
    <p><strong>Tinggi :</strong> {{ $item->tinggi_badan }} cm</p>

    <p><strong>Lingkar Kepala :</strong> {{ $item->lingkar_kepala ?? '-' }} cm</p>
    <p><strong>Lingkar Lengan :</strong> {{ $item->lingkar_lengan ?? '-' }} cm</p>

    <p><strong>Gejala :</strong> {{ $item->gejala_sakit ?? '-' }}</p>
    <p><strong>Skrining TBC :</strong> {{ $item->skrining_tbc ?? '-' }}</p>

    <p><strong>Batuk Terus Menerus :</strong> {{ $item->batuk_terus_menerus ?? '-' }}</p>
    <p><strong>Demam > 2 Minggu :</strong> {{ $item->demam_lebih_2_minggu ?? '-' }}</p>

    <p><strong>BB Tidak Naik :</strong> {{ $item->bb_tidak_naik ?? '-' }}</p>
    <p><strong>Kontak Erat TB :</strong> {{ $item->kontak_erat_tb ?? '-' }}</p>

    <p><strong>ASI :</strong> {{ $item->asi ?? '-' }}</p>
    <p><strong>MPASI :</strong> {{ $item->mpasi ?? '-' }}</p>

    <p><strong>Imunisasi :</strong> {{ $item->imunisasi ?? '-' }}</p>
    <p><strong>Vitamin A :</strong> {{ $item->vitamin_a ?? '-' }}</p>

    <p><strong>Obat Cacing :</strong> {{ $item->obat_cacing ?? '-' }}</p>
    <p><strong>MT Pangan Lokal :</strong> {{ $item->mt_pangan_lokal ?? '-' }}</p>

</div>
                        </div>

                        @endif
                    @endforeach
                </div>
            </div>
            @empty
                <p class="text-gray-500 text-sm">Belum ada data pemeriksaan</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-sm mb-8">
    <h2 class="text-xl font-bold mb-4 text-gray-900">
        Grafik IMT Balita
    </h2>

    <div class="relative h-[450px]">
    <canvas id="grafikIMT"></canvas>
</div>
</div>
    </div>

    <div class="mb-10">
        <a href="{{ request('from') === 'tumbuh_kembang' || session('asal_halaman') === 'tumbuh_kembang' ? route('tumbuh_kembang.index') : '/balita' }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow transition inline-block text-sm">
            ← Kembali
        </a>
    </div>

</div>

<script>
const labels = [
    @foreach(array_reverse($grafikIMT->toArray()) as $item)
        "{{ $item['tanggal'] }}",
    @endforeach
];

const dataIMT = [
    @foreach(array_reverse($grafikIMT->toArray()) as $item)
        {{ $item['imt'] }},
    @endforeach
];

const ctx = document.getElementById('grafikIMT');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'IMT Balita',
            data: dataIMT,
            borderColor: 'rgb(37, 99, 235)',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

</body>
</html>