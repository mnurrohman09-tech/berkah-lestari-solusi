<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">
                <i class="bi bi-shield-lock me-2"></i>Panel Admin • Berkah Lestari Solusi
            </span>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Lihat Website</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="mb-4">
            <h4 class="fw-bold mb-0">Dashboard Admin</h4>
            <small class="text-muted">Ringkasan jumlah data dan akses cepat menu pengelolaan sistem</small>
        </div>

        <!-- Menu Navigasi Pindah Halaman -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <a href="{{ route('admin.candidates.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-people me-1"></i>Kandidat &amp; Galeri
            </a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-newspaper me-1"></i>Artikel / Berita
            </a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-briefcase me-1"></i>Produk / Layanan
            </a>
            <a href="{{ route('admin.profile.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-building me-1"></i>Profil Perusahaan
            </a>
        </div>

        <!-- Ringkasan Jumlah Data -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="text-muted small">Kandidat Direkrut</div>
                    <div class="fs-4 fw-bold my-1">{{ $stats['candidates'] ?? 0 }}</div>
                    <a href="{{ route('admin.candidates.index') }}" class="small text-decoration-none">Kelola Kandidat →</a>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="text-muted small">Foto Galeri</div>
                    <div class="fs-4 fw-bold my-1">{{ $stats['gallery'] ?? 0 }}</div>
                    <a href="{{ route('admin.candidates.index') }}" class="small text-decoration-none">Lihat Galeri →</a>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="text-muted small">Artikel / Berita</div>
                    <div class="fs-4 fw-bold my-1">{{ $stats['articles'] ?? 0 }}</div>
                    <a href="{{ route('admin.articles.index') }}" class="small text-decoration-none">Kelola Artikel →</a>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="text-muted small">Produk / Layanan</div>
                    <div class="fs-4 fw-bold my-1">{{ $stats['services'] ?? 0 }}</div>
                    <a href="{{ route('admin.services.index') }}" class="small text-decoration-none">Kelola Layanan →</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>