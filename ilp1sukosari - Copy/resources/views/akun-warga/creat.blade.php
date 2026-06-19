<!DOCTYPE html>
<html>
<head>
    <title>Tambah Warga</title>
</head>
<body>
    <h1>Form Tambah Akun Warga</h1>
    <form action="{{ route('akun-warga.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
        <input type="text" name="nik" placeholder="NIK (16 Digit)" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Simpan</button>
    </form>
    <a href="{{ route('akun-warga.index') }}">Kembali</a>
</body>
</html>