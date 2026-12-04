<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Profil Perusahaan</title>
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

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Menu Navigasi Pindah Halaman -->
        <div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-sm {{ request()->routeIs('admin.dashboard') ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="bi bi-speedometer2 me-1"></i>Dashboard
    </a>
    <a href="{{ route('admin.candidates.index') }}"
       class="btn btn-sm {{ request()->routeIs('admin.candidates.*') ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="bi bi-people me-1"></i>Kandidat &amp; Galeri
    </a>
    <a href="{{ route('admin.articles.index') }}"
       class="btn btn-sm {{ request()->routeIs('admin.articles.*') ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="bi bi-newspaper me-1"></i>Artikel / Berita
    </a>
    <a href="{{ route('admin.services.index') }}"
       class="btn btn-sm {{ request()->routeIs('admin.services.*') ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="bi bi-briefcase me-1"></i>Produk / Layanan
    </a>
    <a href="{{ route('admin.profile.index') }}"
       class="btn btn-sm {{ request()->routeIs('admin.profile.*') ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="bi bi-building me-1"></i>Profil Perusahaan
    </a>
</div>
        <!-- Header -->
        <div class="mb-4">
            <h4 class="fw-bold mb-0">Profil Perusahaan</h4>
            <small class="text-muted">Perbarui informasi identitas, visi, misi, dan kontak perusahaan</small>
        </div>

        <!-- Form Profil Perusahaan -->
        <div class="card border-0 shadow-sm p-4">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $profile->nama_perusahaan ?? 'Berkah Lestari Solusi') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline ?? '') }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tentang Perusahaan</label>
                    <textarea name="tentang" rows="3" class="form-control" required>{{ old('tentang', $profile->tentang ?? '') }}</textarea>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Visi</label>
                        <textarea name="visi" rows="2" class="form-control">{{ old('visi', $profile->visi ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Misi</label>
                        <textarea name="misi" rows="2" class="form-control">{{ old('misi', $profile->misi ?? '') }}</textarea>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $profile->telepon ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat ?? '') }}" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Simpan Profil Perusahaan</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
