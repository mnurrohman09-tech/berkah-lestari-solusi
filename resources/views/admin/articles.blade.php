<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Artikel &amp; Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .media-thumb {
            width: 60px;
            height: 44px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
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
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-0">Artikel &amp; Berita</h4>
                <small class="text-muted">Kelola artikel dan berita perusahaan beserta gambarnya</small>
            </div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createArticleModal">
                <i class="bi bi-plus-lg me-1"></i>Tambah Artikel
            </button>
        </div>

        <!-- Tabel Artikel -->
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Tanggal Terbit</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $i => $article)
                            @php
                                $gambarSrc = null;
                                if (!empty($article->gambar)) {
                                    $gambarSrc = \Illuminate\Support\Str::startsWith($article->gambar, ['http://', 'https://'])
                                        ? $article->gambar
                                        : asset('storage/' . ltrim($article->gambar, '/'));
                                }
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    @if ($gambarSrc)
                                        <img src="{{ $gambarSrc }}" alt="{{ $article->judul }}" class="media-thumb">
                                    @else
                                        <span class="badge text-bg-secondary">No Gambar</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $article->judul }}</td>
                                <td>
                                    {{ $article->tanggal_terbit ? \Illuminate\Support\Carbon::parse($article->tanggal_terbit)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editArticleModal"
                                            data-update-url="{{ route('admin.articles.update', $article) }}"
                                            data-judul="{{ $article->judul }}"
                                            data-ringkasan="{{ $article->ringkasan }}"
                                            data-konten="{{ $article->konten }}"
                                            data-tanggal="{{ $article->tanggal_terbit }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada artikel atau berita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Artikel -->
    <div class="modal fade" id="createArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Artikel / Berita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" value="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Gambar Artikel</label>
                            <input type="file" name="gambar" accept="image/*" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ringkasan (Opsional)</label>
                        <input type="text" name="ringkasan" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Konten</label>
                        <textarea name="konten" rows="4" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Artikel -->
    <div class="modal fade" id="editArticleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="editArticleForm" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Artikel / Berita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul</label>
                        <input type="text" name="judul" id="edit_article_judul" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" id="edit_article_tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ganti Gambar (Opsional)</label>
                            <input type="file" name="gambar" accept="image/*" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ringkasan (Opsional)</label>
                        <input type="text" name="ringkasan" id="edit_article_ringkasan" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Konten</label>
                        <textarea name="konten" id="edit_article_konten" rows="4" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editArticleModal = document.getElementById('editArticleModal');
            const editArticleForm = document.getElementById('editArticleForm');

            if (editArticleModal && editArticleForm) {
                editArticleModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    editArticleForm.action = button.getAttribute('data-update-url');
                    document.getElementById('edit_article_judul').value = button.getAttribute('data-judul') || '';
                    document.getElementById('edit_article_ringkasan').value = button.getAttribute('data-ringkasan') || '';
                    document.getElementById('edit_article_konten').value = button.getAttribute('data-konten') || '';
                    document.getElementById('edit_article_tanggal').value = button.getAttribute('data-tanggal') || '';
                });
            }
        });
    </script>
</body>
</html>