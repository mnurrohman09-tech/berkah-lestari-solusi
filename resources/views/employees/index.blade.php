@extends('layouts.app')

@section('content')
<div class="container px-3 px-md-4">
    <!-- Header Section -->
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill mb-3">OUR TEAM - CV. BERKAH LESTARI SOLUSI</span>
        <h2 class="fw-bold text-dark display-6 mb-2">Daftar Tim & Profesional Kami</h2>
        <p class="text-muted fs-6">Mengenal lebih dekat para ahli yang berdedikasi membangun solusi teknologi terbaik.</p>
    </div>

    <!-- Grid Card Employees -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($employees as $employee)
            @php
                $words = preg_split('/\s+/', trim((string) $employee->name), -1, PREG_SPLIT_NO_EMPTY);
                $initials = strtoupper(
                    collect($words)
                        ->take(2)
                        ->map(fn ($word) => mb_substr($word, 0, 1))
                        ->implode('')
                ) ?: 'BL';

                $avatarGradients = [
                    'linear-gradient(135deg, #1d4ed8 0%, #0ea5e9 100%)',
                    'linear-gradient(135deg, #0f172a 0%, #2563eb 100%)',
                    'linear-gradient(135deg, #1e3a8a 0%, #38bdf8 100%)',
                    'linear-gradient(135deg, #0369a1 0%, #2563eb 100%)',
                ];
                $gradient = $avatarGradients[$employee->id % count($avatarGradients)];

                $photoValue = trim((string) $employee->photo);
                $hasPhoto = $photoValue !== '' && strtolower($photoValue) !== 'initials';
                $photoUrl = $hasPhoto
                    ? (\Illuminate\Support\Str::startsWith($photoValue, ['http://', 'https://'])
                        ? $photoValue
                        : asset(ltrim($photoValue, '/')))
                    : null;
            @endphp

            <div class="col">
                <div class="card card-employee h-100 border-0 shadow-sm">
                    <!-- Avatar Inisial / Foto Karyawan -->
                    <div class="img-container position-relative overflow-hidden" style="height: 220px;">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}"
                                 class="w-100 h-100 object-fit-cover"
                                 alt="{{ $employee->name }}">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white user-select-none"
                                 style="background: {{ $gradient }};">
                                <span class="fw-bold display-4 letter-spacing-1">{{ $initials }}</span>
                            </div>
                        @endif

                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 px-2 py-1 small">{{ $employee->department }}</span>
                        </div>
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark mb-1">{{ $employee->name }}</h5>
                        <p class="text-primary small fw-semibold mb-3">{{ $employee->position }}</p>

                        <div class="border-top pt-3 mt-auto">
                            <div class="d-flex justify-content-between text-muted small mb-1">
                                <span>NIP:</span>
                                <span class="fw-medium text-dark">{{ $employee->nip }}</span>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mb-3">
                                <span>Email:</span>
                                <span class="text-dark fw-medium text-truncate" style="max-width: 175px;" title="{{ $employee->email }}">{{ $employee->email }}</span>
                            </div>

                            <!-- Tombol Detail (Memicu Modal) -->
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $employee->id }}">
                                Lihat Detail Profil
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Karyawan -->
            <div class="modal fade" id="detailModal{{ $employee->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $employee->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="modal-header bg-dark text-white border-0 py-3">
                            <h5 class="modal-title fw-bold" id="detailModalLabel{{ $employee->id }}">Detail Karyawan</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4 text-center">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}"
                                     class="rounded-circle shadow-sm mb-3"
                                     alt="{{ $employee->name }}"
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                                <div class="rounded-circle shadow-sm mb-3 mx-auto d-flex align-items-center justify-content-center text-white fw-bold fs-2 user-select-none"
                                     style="width: 120px; height: 120px; background: {{ $gradient }};">
                                    {{ $initials }}
                                </div>
                            @endif

                            <h4 class="fw-bold text-dark mb-1">{{ $employee->name }}</h4>
                            <p class="text-primary fw-semibold mb-3">{{ $employee->position }}</p>

                            <div class="bg-light p-3 rounded-3 text-start small mb-3">
                                <div class="row mb-2">
                                    <div class="col-4 text-muted fw-semibold">Nomor Induk</div>
                                    <div class="col-8 text-dark fw-medium">: {{ $employee->nip }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4 text-muted fw-semibold">Departemen</div>
                                    <div class="col-8 text-dark fw-medium">: <span class="badge bg-primary-subtle text-primary">{{ $employee->department }}</span></div>
                                </div>
                                <div class="row mb-0">
                                    <div class="col-4 text-muted fw-semibold">Email Resmi</div>
                                    <div class="col-8 text-dark fw-medium">: {{ $employee->email }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 bg-light px-4 py-3">
                            <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-4 text-muted">
                    Belum ada data karyawan yang tersedia.
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .card-employee {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 16px;
    }
    .card-employee:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
    }
    .img-container img {
        transition: transform 0.5s ease;
    }
    .card-employee:hover .img-container img {
        transform: scale(1.05);
    }
</style>
@endsection