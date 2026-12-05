@extends('layouts.app')

@section('content')

<style>
    /* ===== SERVICE HERO (TEMA BIRU) ===== */
    .service-hero {
        background: linear-gradient(135deg, #0d233a, #1b3b6f 55%, #1d70b8);
        border-radius: 24px;
        padding: 60px 35px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .service-hero::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        background: rgba(77, 168, 218, 0.15);
        border-radius: 50%;
        top: -100px;
        right: -50px;
    }

    .service-label {
        display: inline-block;
        background: rgba(255,255,255,0.12);
        color: #90e0ef;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
        border: 1px solid rgba(77, 168, 218, 0.3);
    }

    .service-card {
        background: #fff;
        border: 1px solid #e1eaf2;
        border-radius: 20px;
        padding: 35px 28px;
        height: 100%;
        transition: all 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(13, 35, 58, 0.12);
        border-color: #4da8da;
    }

    .service-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #eaf3f9;
        color: #1d70b8;
        font-size: 32px;
        margin-bottom: 24px;
    }

    .service-img-wrap {
        margin: -35px -28px 22px;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
        background: #eaf3f9;
    }

    .service-img-wrap img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }

    .service-card h4 {
        color: #0d233a;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .service-card p {
        color: #68756d;
        line-height: 1.8;
    }

    .service-list {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }

    .service-list li {
        margin-bottom: 12px;
        color: #46564b;
    }

    .service-list i {
        color: #4da8da;
        margin-right: 8px;
    }

    .process-section {
        background: #f4f8fb;
        border-radius: 24px;
        padding: 45px 30px;
    }

    .process-number {
        width: 48px;
        height: 48px;
        background: #1d70b8;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        margin: 0 auto 18px;
    }

    .service-cta {
        background: linear-gradient(110deg, #0d233a, #1d70b8);
        color: white;
        border-radius: 22px;
        padding: 45px 25px;
    }

    .btn-gold {
        background: linear-gradient(135deg, #4da8da, #1d70b8);
        color: #ffffff;
        border: none;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-gold:hover {
        background: #ffffff;
        color: #0d233a;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-outline-custom {
        color: #1d70b8;
        border-color: #1d70b8;
        transition: all 0.3s ease;
    }

    .btn-outline-custom:hover {
        background-color: #1d70b8;
        color: #ffffff;
        border-color: #1d70b8;
    }

    .section-title {
        color: #0d233a;
        font-weight: 800;
    }

    /* Styling tambahan modal kontak */
    .contact-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eaf3f9;
        color: #1d70b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .contact-icon.whatsapp-icon {
        background: #e6f7ee;
        color: #25d366;
    }

    .social-contact {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background: #f4f8fb;
        color: #0d233a;
        border: 1px solid #e1eaf2;
        transition: all 0.3s ease;
    }

    .social-contact:hover {
        background: #1d70b8;
        color: #fff;
        border-color: #1d70b8;
    }
</style>

<div class="container py-5">

    {{-- HERO SECTION --}}
    <section class="service-hero mb-5">
        <div class="row align-items-center position-relative">
            <div class="col-lg-8">
                <span class="service-label">
                    <i class="bi bi-briefcase-fill me-2"></i>
                    Layanan Sumber Daya Manusia
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Membangun Tim Hebat,<br>
                    Mengembangkan Potensi.
                </h1>

                <p class="lead mb-4" style="color: rgba(255, 255, 255, 0.85); max-width: 650px;">
                    Berkah Lestari Solusi membantu perusahaan menemukan
                    kandidat terbaik dan meningkatkan kompetensi karyawan
                    melalui proses rekrutmen serta program pelatihan yang terarah.
                </p>

                <a href="#daftar-layanan" class="btn btn-gold">
                    Jelajahi Layanan
                    <i class="bi bi-arrow-down ms-2"></i>
                </a>
            </div>

            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <i class="bi bi-people-fill" style="font-size: 150px; color: #90e0ef;"></i>
            </div>
        </div>
    </section>

    {{-- DAFTAR LAYANAN UTAMA --}}
    <section id="daftar-layanan" class="mb-5 py-3">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold" style="color: #1d70b8; letter-spacing: 2px;">
                Layanan Kami
            </span>

            <h2 class="section-title mt-2">
                Solusi SDM untuk Perusahaan Anda
            </h2>

            <p class="text-secondary mx-auto mt-3" style="max-width: 650px;">
                Kami menyediakan layanan untuk membantu perusahaan
                mendapatkan tenaga kerja berkualitas dan mengembangkan
                kemampuan karyawan secara berkelanjutan.
            </p>
        </div>

        <div class="row g-4">

            {{-- LAYANAN 1 --}}
            <div class="col-lg-6">
                <div class="service-card d-flex flex-column h-100">
                    <div class="service-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <h4>Penerimaan Karyawan Baru</h4>

                    <p>
                        Membantu perusahaan dalam proses pencarian,
                        seleksi, dan penerimaan kandidat yang sesuai
                        dengan kebutuhan serta kualifikasi pekerjaan.
                    </p>

                    <ul class="service-list mb-4">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Publikasi dan penyebaran informasi lowongan
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Seleksi administrasi dan CV kandidat
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Tes kemampuan dan wawancara
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Rekomendasi kandidat sesuai kebutuhan
                        </li>
                    </ul>

                    {{-- Tombol Pemicu Modal Layanan 1 --}}
                    <button type="button"
                            class="btn btn-outline-custom rounded-pill px-4 mt-auto align-self-start"
                            data-bs-toggle="modal"
                            data-bs-target="#modalLayanan1">
                        Pelajari Lebih Lanjut
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            {{-- LAYANAN 2 --}}
            <div class="col-lg-6">
                <div class="service-card d-flex flex-column h-100">
                    <div class="service-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h4>Pelatihan Karyawan</h4>

                    <p>
                        Mengembangkan keterampilan, pengetahuan, dan
                        profesionalisme karyawan agar mampu bekerja
                        lebih efektif dan siap menghadapi tantangan.
                    </p>

                    <ul class="service-list mb-4">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Pelatihan orientasi karyawan baru
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Pengembangan keterampilan kerja
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Pelatihan komunikasi dan kerja sama tim
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Evaluasi hasil dan perkembangan pelatihan
                        </li>
                    </ul>

                    {{-- Tombol Pemicu Modal Layanan 2 --}}
                    <button type="button"
                            class="btn btn-outline-custom rounded-pill px-4 mt-auto align-self-start"
                            data-bs-toggle="modal"
                            data-bs-target="#modalLayanan2">
                        Pelajari Lebih Lanjut
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

        </div>
    </section>

    {{-- PRODUK & LAYANAN DARI PANEL ADMIN --}}
    <section id="produk-layanan" class="mb-5 py-3">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold" style="color: #1d70b8; letter-spacing: 2px;">
                Katalog Layanan
            </span>

            <h2 class="section-title mt-2">
                Produk &amp; Layanan Terbaru
            </h2>

            <p class="text-secondary mx-auto mt-3" style="max-width: 650px;">
                Daftar layanan dan program yang dikelola langsung melalui panel admin.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($services ?? [] as $service)
                @php
                    $serviceGambarUrl = null;
                    if (!empty($service->gambar)) {
                        $serviceGambarUrl = \Illuminate\Support\Str::startsWith($service->gambar, ['http://', 'https://'])
                            ? $service->gambar
                            : asset('storage/' . ltrim($service->gambar, '/'));
                    }
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="service-card d-flex flex-column h-100">
                        @if ($serviceGambarUrl)
                            <div class="service-img-wrap">
                                <img src="{{ $serviceGambarUrl }}"
                                     alt="{{ $service->nama_layanan }}">
                            </div>
                        @else
                            <div class="service-icon">
                                <i class="bi bi-briefcase-fill"></i>
                            </div>
                        @endif

                        <div class="mb-2">
                            <span class="badge text-bg-primary">{{ $service->status ?? 'Aktif' }}</span>
                        </div>

                        <h4>{{ $service->nama_layanan }}</h4>

                        <p class="mb-4">
                            {{ \Illuminate\Support\Str::limit(strip_tags($service->deskripsi ?? ''), 150) }}
                        </p>

                        <button type="button"
                                class="btn btn-outline-custom rounded-pill px-4 mt-auto align-self-start btn-detail-service"
                                data-bs-toggle="modal"
                                data-bs-target="#modalDetailService"
                                data-nama="{{ $service->nama_layanan }}"
                                data-status="{{ $service->status ?? 'Aktif' }}"
                                data-deskripsi="{{ $service->deskripsi }}"
                                data-gambar="{{ $serviceGambarUrl ?? '' }}">
                            Lihat Detail
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center text-muted py-4">
                        Belum ada produk atau layanan tambahan yang ditambahkan di panel admin.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ALUR LAYANAN --}}
    <section class="process-section mb-5">
        <div class="text-center mb-5">
            <h2 class="section-title">Bagaimana Kami Bekerja?</h2>
            <p class="text-secondary mt-2">
                Proses terstruktur untuk memberikan layanan yang tepat.
            </p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="process-number">1</div>
                <h5 class="fw-bold" style="color: #0d233a;">Identifikasi Kebutuhan</h5>
                <p class="text-secondary">
                    Memahami kebutuhan tenaga kerja dan tujuan
                    pengembangan SDM perusahaan.
                </p>
            </div>

            <div class="col-md-4">
                <div class="process-number">2</div>
                <h5 class="fw-bold" style="color: #0d233a;">Pelaksanaan Program</h5>
                <p class="text-secondary">
                    Menjalankan proses rekrutmen atau pelatihan
                    sesuai rencana yang telah disepakati.
                </p>
            </div>

            <div class="col-md-4">
                <div class="process-number">3</div>
                <h5 class="fw-bold" style="color: #0d233a;">Evaluasi dan Pengembangan</h5>
                <p class="text-secondary">
                    Mengevaluasi hasil untuk mendukung peningkatan
                    kualitas dan kinerja karyawan.
                </p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="service-cta text-center">
        <i class="bi bi-chat-dots-fill mb-3 d-inline-block" style="font-size: 45px; color: #90e0ef;"></i>

        <h2 class="fw-bold mb-3">
            Siap Mengembangkan Tim Anda?
        </h2>

        <p class="mb-4" style="color: rgba(255, 255, 255, 0.85);">
            Mari diskusikan kebutuhan rekrutmen dan pelatihan
            karyawan bersama Berkah Lestari Solusi.
        </p>

        <button type="button"
                class="btn btn-gold"
                data-bs-toggle="modal"
                data-bs-target="#contactModal">
            Hubungi Kami
            <i class="bi bi-arrow-right ms-2"></i>
        </button>
    </section>

</div>

{{-- MODAL DETAIL LAYANAN DINAMIS --}}
<div class="modal fade" id="modalDetailService" tabindex="-1" aria-labelledby="modalDetailServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0d233a, #1d70b8);">
                <h5 class="modal-title fw-bold" id="modalDetailServiceLabel">
                    <i class="bi bi-briefcase-fill me-2" style="color: #90e0ef;"></i>
                    <span id="detailServiceTitle">Detail Layanan</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="detailServiceImageWrap" class="mb-3 d-none">
                    <img id="detailServiceImage"
                         src=""
                         alt=""
                         style="width: 100%; max-height: 260px; object-fit: cover; border-radius: 14px;">
                </div>
                <div class="mb-2">
                    <span class="badge text-bg-primary" id="detailServiceStatus">Aktif</span>
                </div>
                <p class="text-secondary mb-0" id="detailServiceDescription" style="white-space: pre-line; line-height: 1.8;"></p>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-gold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#contactModal">Konsultasikan Layanan Ini</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DETAIL LAYANAN 1 --}}
<div class="modal fade" id="modalLayanan1" tabindex="-1" aria-labelledby="modalLayanan1Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0d233a, #1d70b8);">
                <h5 class="modal-title fw-bold" id="modalLayanan1Label">
                    <i class="bi bi-person-plus-fill me-2" style="color: #90e0ef;"></i>
                    Detail Layanan: Penerimaan Karyawan Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary">
                    Layanan Penerimaan Karyawan Baru kami dirancang untuk mempermudah perusahaan Anda mendapatkan talenta berkualitas tanpa membuang banyak waktu dan energi. Kami mengelola seluruh rantai rekrutmen dari awal hingga akhir.
                </p>
                <h6 class="fw-bold mt-4" style="color: #1d70b8;">Tahapan Rekrutmen Kami:</h6>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Penyusunan Kriteria:</strong> Mendefinisikan profil kandidat ideal bersama tim HR Anda.</li>
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Sourcing &amp; Screening:</strong> Menjaring calon karyawan terbaik melalui jaringan luas kami.</li>
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Assessment &amp; Psikotes:</strong> Menguji kemampuan teknis dan kepribadian calon pekerja.</li>
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>User Interview Support:</strong> Mendampingi proses wawancara akhir hingga tahap penawaran kerja (offering letter).</li>
                </ul>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-gold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#contactModal">Konsultasikan Layanan Ini</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DETAIL LAYANAN 2 --}}
<div class="modal fade" id="modalLayanan2" tabindex="-1" aria-labelledby="modalLayanan2Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0d233a, #1d70b8);">
                <h5 class="modal-title fw-bold" id="modalLayanan2Label">
                    <i class="bi bi-mortarboard-fill me-2" style="color: #90e0ef;"></i>
                    Detail Layanan: Pelatihan Karyawan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary">
                    Program Pelatihan Karyawan Berkah Lestari Solusi disesuaikan khusus (<em>customized</em>) dengan tantangan dan budaya perusahaan Anda guna mengoptimalkan produktivitas serta performa kerja tim.
                </p>
                <h6 class="fw-bold mt-4" style="color: #1d70b8;">Program Modul Unggulan:</h6>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Onboarding &amp; Culture Alignment:</strong> Penyesuaian cepat bagi karyawan baru.</li>
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Soft-Skill Mastery:</strong> Pelatihan komunikasi, kepemimpinan (leadership), dan kerja sama tim.</li>
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Technical Upskilling:</strong> Pelatihan teknis sesuai bidang industri perusahaan.</li>
                    <li class="list-group-item bg-transparent"><i class="bi bi-check2-circle me-2" style="color: #4da8da;"></i> <strong>Post-Training Evaluation:</strong> Laporan perkembangan hasil belajar karyawan pasca-pelatihan.</li>
                </ul>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-gold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#contactModal">Konsultasikan Layanan Ini</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL KONTAK --}}
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 22px; overflow: hidden;">
            <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #0d233a, #1d70b8);">
                <div>
                    <h5 class="modal-title fw-bold" id="contactModalLabel">
                        <i class="bi bi-headset me-2" style="color: #90e0ef;"></i>
                        Hubungi Kami
                    </h5>
                    <small style="color: rgba(255, 255, 255, 0.8);">Berkah Lestari Solusi</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary mb-4">
                    Silakan hubungi kami melalui informasi berikut untuk konsultasi layanan rekrutmen dan pelatihan karyawan.
                </p>

                <a href="tel:+622177205620" class="contact-item d-flex align-items-center text-decoration-none mb-3">
                    <div class="contact-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold text-dark">Nomor Telepon</div>
                        <div class="text-secondary">+62 2177-2056-20</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto text-secondary"></i>
                </a>

                <a href="https://wa.me/628119199923" target="_blank" rel="noopener noreferrer" class="contact-item d-flex align-items-center text-decoration-none mb-3">
                    <div class="contact-icon whatsapp-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold text-dark">WhatsApp</div>
                        <div class="text-secondary">Chat dengan kami</div>
                    </div>
                    <i class="bi bi-box-arrow-up-right ms-auto text-secondary"></i>
                </a>

                <a href="mailto:berkahlestarisolusi@gmail.com" class="contact-item d-flex align-items-center text-decoration-none mb-3">
                    <div class="contact-icon">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div class="ms-3">
                        <div class="fw-bold text-dark">Email</div>
                        <div class="text-secondary">berkahlestarisolusi@gmail.com</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto text-secondary"></i>
                </a>

                <hr class="my-4">

                <h6 class="fw-bold mb-3" style="color: #0d233a;">
                    <i class="bi bi-globe me-2"></i>
                    Ikuti Media Sosial Kami
                </h6>

                <div class="d-flex flex-wrap gap-2">
                    <a href="https://www.instagram.com/yshgroup.recruitment/" target="_blank" rel="noopener noreferrer" class="social-contact instagram" aria-label="Instagram">
                        <i class="bi bi-instagram"></i> Instagram
                    </a>
                    <a href="https://www.linkedin.com/company/english-1-ysh-group/home/" target="_blank" rel="noopener noreferrer" class="social-contact linkedin" aria-label="LinkedIn">
                        <i class="bi bi-linkedin"></i> LinkedIn
                    </a>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailModal = document.getElementById('modalDetailService');
        if (!detailModal) return;

        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const nama = button.getAttribute('data-nama') || 'Detail Layanan';
            const status = button.getAttribute('data-status') || 'Aktif';
            const deskripsi = button.getAttribute('data-deskripsi') || '';
            const gambar = button.getAttribute('data-gambar') || '';

            document.getElementById('detailServiceTitle').textContent = nama;
            document.getElementById('detailServiceStatus').textContent = status;
            document.getElementById('detailServiceDescription').textContent = deskripsi;

            const imgWrap = document.getElementById('detailServiceImageWrap');
            const imgEl = document.getElementById('detailServiceImage');
            if (gambar) {
                imgEl.src = gambar;
                imgEl.alt = nama;
                imgWrap.classList.remove('d-none');
            } else {
                imgEl.src = '';
                imgWrap.classList.add('d-none');
            }
        });
    });
</script>

@endsection