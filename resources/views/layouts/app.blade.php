<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f0f8ff; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
        .navbar-brand { font-size: 1.4rem; font-weight: 700; letter-spacing: 1px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .btn { border-radius: 8px; }
        .table thead { background: linear-gradient(135deg, #0d6efd, #0a58ca); color: white; }
        .badge { font-size: 0.85rem; padding: 6px 12px; border-radius: 20px; }
        footer { background: linear-gradient(135deg, #0d6efd, #0a58ca); color: white; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark px-4 py-3">
        <a class="navbar-brand fw-bold" href="/"><i class="bi bi-hospital me-2"></i>Klinik Sehat</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a href="/" class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}">🏠 Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="/dokter" class="nav-link {{ request()->is('dokter') ? 'active fw-bold' : '' }}">👨‍⚕️ Dokter</a>
                </li>
                <li class="nav-item">
                    <a href="/layanan" class="nav-link {{ request()->is('layanan') ? 'active fw-bold' : '' }}">🏥 Layanan</a>
                </li>
                <li class="nav-item">
                    <a href="/kontak" class="nav-link {{ request()->is('kontak') ? 'active fw-bold' : '' }}">📞 Kontak</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('antrian.index') }}" class="nav-link {{ request()->is('antrian*') ? 'active fw-bold' : '' }}">📋 Antrian</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('antrian.create') }}" class="btn btn-warning btn-sm px-3 ms-2">+ Daftar</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="py-3 text-center mt-5">
        <small><i class="bi bi-heart-fill text-danger"></i> Klinik Sehat &copy; {{ date('Y') }}</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>