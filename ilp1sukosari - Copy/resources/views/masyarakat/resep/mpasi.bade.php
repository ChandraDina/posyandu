<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep MPASI Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5 bg-white p-4 rounded shadow-sm">
            <div>
                <h1 class="fw-bold text-dark m-0">Koleksi Resep MPASI Sehat</h1>
                <p class="text-muted m-0 mt-1">Inspirasi menu bergizi harian untuk buah hati Anda</p>
            </div>
            <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary">
                ← Kembali ke Dashboard
            </a>
        </div>

        <div class="row">
            @foreach($reseps as $resep)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-success mb-2">{{ $resep['judul'] }}</h5>
                            <p class="card-text text-muted small mb-4">{{ $resep['deskripsi'] }}</p>
                            
                            <h6 class="fw-bold text-dark mb-2">Bahan-bahan:</h6>
                            <ul class="text-muted ps-3">
                                @foreach($resep['bahan'] as $bahan)
                                    <li>{{ $bahan }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="card-footer bg-light border-0 px-4 py-3 d-flex justify-content-between align-items-center">
                            <small class="text-secondary">⏱ {{ $resep['waktu'] }}</small>
                            <span class="badge bg-warning text-dark fw-bold">Mudah & Bergizi</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>