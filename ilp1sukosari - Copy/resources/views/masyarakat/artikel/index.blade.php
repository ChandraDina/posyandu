<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Kesehatan & Gizi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5 bg-white p-4 rounded shadow-sm">
            <div>
                <h1 class="fw-bold text-dark m-0">Edukasi & Artikel Gizi</h1>
                <p class="text-muted m-0 mt-1">Informasi terpercaya untuk kesehatan keluarga Anda</p>
            </div>
            <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary">
                ← Kembali ke Dashboard
            </a>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-3">MPASI</span>
                        <h3 class="card-title h4 fw-bold">Pentingnya Mengenalkan MPASI Secara Bertahap</h3>
                        <p class="card-text text-muted">Menginjak usia 6 bulan, ASI saja tidak cukup untuk memenuhi kebutuhan energi dan nutrisi bayi. Proses pengenalan makanan pendamping harus dilakukan dengan sabar, mulai dari tekstur super lembut hingga padat.</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <hr>
                        <small class="text-muted">Ditinjau oleh: Tim Ahli Gizi Posyandu</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <span class="badge bg-success mb-3">Gizi Anak</span>
                        <h3 class="card-title h4 fw-bold">Mencegah Stunting dengan Protein Hewani</h3>
                        <p class="card-text text-muted">Penelitian menunjukkan bahwa konsumsi protein hewani seperti telur, ikan, dan daging ayam secara rutin pada 1000 hari pertama kehidupan sangat efektif dalam menurunkan risiko stunting pada anak.</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <hr>
                        <small class="text-muted">Ditinjau oleh: Bidan Desa</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>