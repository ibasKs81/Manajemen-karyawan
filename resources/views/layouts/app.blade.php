<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penggajian Karyawan</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Penggajian App</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('karyawan.index') }}">Karyawan</a>
            <a class="nav-link" href="{{ route('jabatan.index') }}">Jabatan</a>
            <a class="nav-link" href="{{ route('tunjangan.index') }}">Tunjangan</a>
            <a class="nav-link" href="{{ route('potongan.index') }}">Potongan</a>
        </div>
    </div>
</nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>