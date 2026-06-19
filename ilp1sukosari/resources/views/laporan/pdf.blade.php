<!DOCTYPE html>
<html>
<head>
    <title>Laporan Posyandu</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMERIKSAAN IBU HAMIL</h2>
        <p>Bulan: {{ $bulan }} {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIK</th>
                <th>Berat Badan</th>
                <th>LILA</th>
                <th>TFU</th>
                <th>DJJ</th>
                <th>Tablet Fe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nik }}</td>
                <td>{{ $item->berat_badan }} kg</td>
                <td>{{ $item->lila }} cm</td>
                <td>{{ $item->tfu }} cm</td>
                <td>{{ $item->djj }}</td>
                <td>{{ $item->tablet_fe }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>