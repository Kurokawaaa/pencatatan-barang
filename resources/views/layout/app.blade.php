<!DOCTYPE html>
<html>
<head>
    <title>Tutup Buku Harian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Tutup Buku Harian</span>
        <div>
            <a href="{{ route('barang-harian.create') }}" class="btn btn-light btn-sm">Tambah Barang</a>
            <a href="{{ route('tutup-buku.create') }}" class="btn btn-light btn-sm">Tutup Buku</a>
            <a href="{{ route('tutup-buku.index') }}" class="btn btn-light btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container">

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

@yield('content')
</div>

</body>
</html>
