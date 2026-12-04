<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kandidat &amp; Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .gallery-img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }
        .thumb-img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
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
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <a href="{{ route('admin.candidates.index') }}" class="btn btn-sm btn-primary">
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

        <!-- Header & Aksi -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-0">Kandidat Karyawan Direkrut &amp; Galeri</h4>
                <small class="text-muted">Kelola data rekrutmen, galeri foto, dan laporan PDF</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.candidates.exportPdf') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                </a>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Kandidat
                </button>
            </div>
        </div>

        <!-- Pencarian -->
        <form method="GET" action="{{ route('admin.candidates.index') }}" class="row g-2 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama, posisi, atau departemen...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                @if (request('search'))
                    <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>

        <!-- Tabel CRUD -->
        <div class="card border-0 shadow-sm mb-5">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Posisi</th>
                            <th>Departemen</th>
                            <th>Tgl Direkrut</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($candidates as $index => $item)
                            @php
                                $fotoUrl = null;
                                if (!empty($item->foto)) {
                                    $fotoUrl = \Illuminate\Support\Str::startsWith($item->foto, ['http://', 'https://'])
                                        ? $item->foto
                                        : asset('storage/' . ltrim($item->foto, '/'));
                                }
                            @endphp
                            <tr>
                                <td>{{ $candidates->firstItem() + $index }}</td>
                                <td>
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $item->nama_lengkap }}" class="thumb-img">
                                    @else
                                        <span class="badge text-bg-secondary">No Foto</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->nama_lengkap }}</td>
                                <td>{{ $item->posisi }}</td>
                                <td>{{ $item->departemen ?? '-' }}</td>
                                <td>{{ $item->tanggal_direkrut ? $item->tanggal_direkrut->format('d/m/Y') : '-' }}</td>
                                <td><span class="badge text-bg-primary">{{ $item->status }}</span></td>
                                <td class="text-end">
                                    <button type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-update-url="{{ route('admin.candidates.update', $item) }}"
                                            data-nama="{{ $item->nama_lengkap }}"
                                            data-posisi="{{ $item->posisi }}"
                                            data-departemen="{{ $item->departemen }}"
                                            data-tanggal="{{ $item->tanggal_direkrut ? $item->tanggal_direkrut->format('Y-m-d') : '' }}"
                                            data-status="{{ $item->status }}"
                                            data-catatan="{{ $item->catatan }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.candidates.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kandidat ini?')">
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
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data kandidat direkrut.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($candidates->hasPages())
                <div class="card-footer bg-white">
                    {{ $candidates->links() }}
                </div>
            @endif
        </div>

        <!-- Galeri Foto Kandidat -->
        <h5 class="fw-bold mb-3"><i class="bi bi-images me-2"></i>Galeri Foto Kandidat</h5>
        <div class="row g-3">
            @forelse ($galleryCandidates as $gallery)
                @php
                    $galleryUrl = null;
                    if (!empty($gallery->foto)) {
                        $galleryUrl = \Illuminate\Support\Str::startsWith($gallery->foto, ['http://', 'https://'])
                            ? $gallery->foto
                            : asset('storage/' . ltrim($gallery->foto, '/'));
                    }
                @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                        @if ($galleryUrl)
                            <img src="{{ $galleryUrl }}" alt="{{ $gallery->nama_lengkap }}" class="gallery-img">
                        @else
                            <div class="gallery-img d-flex align-items-center justify-content-center bg-secondary-subtle text-muted small">
                                Tidak ada foto
                            </div>
                        @endif
                        <div class="card-body p-2">
                            <div class="fw-semibold small text-truncate">{{ $gallery->nama_lengkap }}</div>
                            <div class="text-muted small text-truncate">{{ $gallery->posisi }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-4 text-center text-muted small">
                        Belum ada foto kandidat yang diunggah ke galeri.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editCandidateForm" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kandidat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Posisi</label>
                        <input type="text" name="posisi" id="edit_posisi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Departemen</label>
                        <input type="text" name="departemen" id="edit_departemen" class="form-control">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Direkrut</label>
                            <input type="date" name="tanggal_direkrut" id="edit_tanggal_direkrut" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <input type="text" name="status" id="edit_status" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="catatan" id="edit_catatan" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.candidates.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kandidat Direkrut</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Posisi</label>
                        <input type="text" name="posisi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Departemen</label>
                        <input type="text" name="departemen" class="form-control">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Direkrut</label>
                            <input type="date" name="tanggal_direkrut" value="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <input type="text" name="status" value="Direkrut" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Foto Kandidat (Masuk Galeri)</label>
                        <input type="file" name="foto" accept="image/*" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="catatan" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editModal = document.getElementById('editModal');
            const editForm = document.getElementById('editCandidateForm');

            if (editModal && editForm) {
                editModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    editForm.action = button.getAttribute('data-update-url');
                    document.getElementById('edit_nama_lengkap').value = button.getAttribute('data-nama') || '';
                    document.getElementById('edit_posisi').value = button.getAttribute('data-posisi') || '';
                    document.getElementById('edit_departemen').value = button.getAttribute('data-departemen') || '';
                    document.getElementById('edit_tanggal_direkrut').value = button.getAttribute('data-tanggal') || '';
                    document.getElementById('edit_status').value = button.getAttribute('data-status') || '';
                    document.getElementById('edit_catatan').value = button.getAttribute('data-catatan') || '';
                });
            }
        });
    </script>
</body>
</html>