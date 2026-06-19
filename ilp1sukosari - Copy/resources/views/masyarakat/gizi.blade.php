<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tips Gizi Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="mb-4">
            <h1>Tips Gizi & Kesehatan</h1>
            <a href="{{ route('masyarakat.index') }}" class="btn btn-secondary mt-2">Kembali ke Dashboard</a>
        </div>
        <div class="row">
            @foreach($tips as $t)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-start border-primary border-4">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">{{ $t['kategori'] }}</span>
                            <p class="card-text">{{ $t['konten'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>