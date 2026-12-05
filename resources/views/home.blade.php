@extends('layouts.app')

@section('content')

<style>
    /* ===== HERO SECTION (TEMA BIRU) ===== */
    .hero-section {
        position: relative;
        overflow: hidden;
        padding: 90px 0 80px;
        background: linear-gradient(135deg, #0d233a, #1b3b6f 55%, #1d70b8);
        border-radius: 0 0 35px 35px;
        color: #fff;
    }

    .hero-section::before,
    .hero-section::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(77, 168, 218, .25);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-section::before {
        width: 400px;
        height: 400px;
        top: -180px;
        right: -80px;
    }

    .hero-section::after {
        width: 300px;
        height: 300px;
        bottom: -180px;
        left: -100px;
    }

    .hero-content,
    .hero-visual {
        position: relative;
        z-index: 2;
        animation: fadeUp .8s ease both;
    }

    .hero-badge {
        display: inline-block;
        padding: 9px 18px;
        margin-bottom: 24px;
        border: 1px solid rgba(77, 168, 218, .5);
        border-radius: 50px;
        background: rgba(255, 255, 255, .08);
        color: #90e0ef;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 4.2rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1.5px;
        margin-bottom: 24px;
    }

    .hero-title span {
        color: #90e0ef;
    }

    .hero-description {
        max-width: 580px;
        color: rgba(255, 255, 255, .85);
        font-size: 16px;
        line-height: 1.9;
        margin-bottom: 30px;
    }

    /* ===== BUTTON ===== */
    .btn-hero-primary,
    .btn-hero-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 23px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
    }

    .btn-hero-primary {
        background: linear-gradient(135deg, #4da8da, #1d70b8);
        color: #ffffff;
    }

    .btn-hero-primary:hover {
        background: #fff;
        color: #0d233a;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .2);
    }

    .btn-hero-secondary {
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .45);
    }

    .btn-hero-secondary:hover {
        border-color: #90e0ef;
        color: #90e0ef;
        background: rgba(255, 255, 255, .08);
    }

    /* ===== HERO VISUAL ===== */
    .hero-visual {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 370px;
        animation-delay: .2s;
    }

    .visual-circle {
        width: 300px;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(77, 168, 218, .2), rgba(255, 255, 255, .02) 70%);
        border: 1px solid rgba(77, 168, 218, .3);
    }

    .visual-circle::before {
        content: "";
        position: absolute;
        inset: 18px;
        border: 1px dashed rgba(77, 168, 218, .4);
        border-radius: 50%;
        animation: rotateCircle 30s linear infinite;
    }

    .visual-icon {
        width: 155px;
        height: 155px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 38px;
        background: linear-gradient(145deg, #4da8da, #1d70b8);
        color: #ffffff;
        font-size: 76px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
        transform: rotate(-5deg);
    }

    .floating-card {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 17px;
        background: #fff;
        color: #0d233a;
        border-radius: 14px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, .15);
        animation: float 4s ease-in-out infinite;
    }

    .floating-card i {
        color: #1d70b8;
        font-size: 27px;
    }

    .floating-card strong {
        display: block;
        font-size: 13px;
    }

    .floating-card small {
        display: block;
        color: #6b7280;
        font-size: 11px;
    }

    .floating-card-one {
        top: 35px;
        right: -5px;
    }

    .floating-card-two {
        bottom: 35px;
        left: -5px;
        animation-delay: 1s;
    }

    /* ===== GENERAL SECTION ===== */
    .content-section {
        padding: 75px 0;
        background: #f4f8fb;
    }

    .section-label {
        color: #1d70b8;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .section-heading {
        color: #0d233a;
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 800;
        margin: 12px 0 15px;
    }

    .section-description {
        max-width: 650px;
        margin: 0 auto;
        color: #6b7280;
        line-height: 1.9;
    }

    /* ===== SERVICE CARDS ===== */
    .service-card {
        height: 100%;
        padding: 32px 27px;
        background: #fff;
        border: 1px solid #e1eaf2;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(13, 35, 58, .04);
        transition: all .3s ease;
    }

    .service-card:hover {
        transform: translateY(-8px);
        border-color: #4da8da;
        box-shadow: 0 18px 40px rgba(13, 35, 58, .1);
    }

    .service-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        border-radius: 17px;
        background: #eaf3f9;
        color: #1d70b8;
        font-size: 29px;
        transition: all .3s ease;
    }

    .service-card:hover .service-icon {
        background: #1d70b8;
        color: #ffffff;
    }

    .service-card h4 {
        color: #0d233a;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 13px;
    }

    .service-card p {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.9;
    }

    .service-list {
        list-style: none;
        padding: 0;
        margin: 20px 0 0;
    }

    .service-list li {
        display: flex;
        gap: 10px;
        margin-bottom: 12px;
        color: #4a5568;
        font-size: 13px;
        line-height: 1.7;
    }

    .service-list i {
        color: #4da8da;
        margin-top: 3px;
    }

    .service-link {
        display: inline-flex;
        align-items: center;
        margin-top: 18px;
        color: #1d70b8;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
    }

    .service-link:hover {
        color: #0d233a;
    }

    /* ===== KEUNGGULAN ===== */
    .benefit-card {
        height: 100%;
        padding: 28px 22px;
        background: #fff;
        border: 1px solid #e1eaf2;
        border-radius: 17px;
        text-align: center;
        transition: all .3s ease;
    }

    .benefit-card:hover {
        transform: translateY(-6px);
        border-color: #4da8da;
        box-shadow: 0 12px 30px rgba(13, 35, 58, .07);
    }

    .benefit-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #eaf3f9;
        color: #1d70b8;
        font-size: 26px;
    }

    .benefit-card h5 {
        color: #0d233a;
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 12px;
    }

    .benefit-card p {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    /* ===== PROCESS ===== */
    .process-section {
        padding: 75px 0;
        background: #fff;
    }

    .process-card {
        padding: 25px 20px;
        text-align: center;
    }

    .process-number {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #1d70b8;
        color: #ffffff;
        font-size: 20px;
        font-weight: 800;
    }

    .process-card h5 {
        color: #0d233a;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .process-card p {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.8;
    }

    /* ===== ARTIKEL ===== */
    .media-card {
        background: #fff;
        border: 1px solid #e1eaf2;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 8px 24px rgba(13, 35, 58, .04);
        transition: all .3s ease;
    }

    .media-card:hover {
        transform: translateY(-6px);
        border-color: #4da8da;
        box-shadow: 0 16px 34px rgba(13, 35, 58, .09);
    }

    .media-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }

    .btn-article-detail {
        color: #1d70b8;
        border-color: #1d70b8;
        font-weight: 700;
        transition: all .25s ease;
    }

    .btn-article-detail:hover {
        background-color: #1d70b8;
        border-color: #1d70b8;
        color: #fff;
    }

    /* ===== CTA ===== */
    .cta-section {
        padding: 0 0 75px;
        background: #fff;
    }

    .cta-box {
        padding: 45px 35px;
        background: linear-gradient(110deg, #0d233a, #1d70b8);
        border-radius: 22px;
        color: #fff;
    }

    .cta-box h2 {
        font-weight: 800;
        margin-bottom: 12px;
    }

    .cta-box p {
        color: rgba(255, 255, 255, .8);
        margin-bottom: 0;
        line-height: 1.8;
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes rotateCircle {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 991.98px) {
        .hero-section {
            padding: 70px 0 55px;
        }

        .hero-visual {
            margin-top: 25px;
            min-height: 330px;
        }

        .visual-circle {
            width: 270px;
            height: 270px;
        }

        .visual-icon {
            width: 135px;
            height: 135px;
            font-size: 65px;
        }
    }

    @media (max-width: 575.98px) {
        .hero-section {
            padding: 55px 0 45px;
            border-radius: 0 0 24px 24px;
        }

        .hero-title {
            font-size: 2.45rem;
            letter-spacing: -1px;
        }

        .hero-description {
            font-size: 15px;
        }

        .hero-buttons {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .hero-buttons a {
            width: 100%;
        }

        .hero-visual {
            min-height: 280px;
        }

        .visual-circle {
            width: 220px;
            height: 220px;
        }

        .visual-icon {
            width: 110px;
            height: 110px;
            border-radius: 28px;
            font-size: 55px;
        }

        .floating-card {
            padding: 10px 12px;
        }

        .floating-card i {
            font-size: 22px;
        }

        .floating-card-one {
            top: 5px;
            right: 0;
        }

        .floating-card-two {
            bottom: 5px;
            left: 0;
        }

        .content-section,
        .process-section {
            padding: 50px 0;
        }

        .service-card {
            padding: 26px 22px;
        }

        .cta-box {
            padding: 30px 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-content,
        .hero-visual,
        .visual-circle::before,
        .floating-card {
            animation: none;
        }

        .service-card,
        .benefit-card,
        .media-card,
        .btn-hero-primary,
        .btn-hero-secondary {
            transition: none;
        }
    }
</style>

{{-- ===== HERO SECTION ===== --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-7">
                <div class="hero-content">

                    <div class="hero-badge">
                        <i class="bi bi-people-fill me-2"></i>
                        MITRA SUMBER DAYA MANUSIA
                    </div>

                    <h1 class="hero-title">
                        Temukan Talenta Terbaik,<br>
                        <span>Kembangkan Potensinya.</span>
                    </h1>

                    <p class="hero-description">
                        Berkah Lestari Solusi hadir membantu perusahaan
                        dalam penerimaan karyawan baru dan pelatihan
                        karyawan. Kami mendukung proses pencarian kandidat
                        yang sesuai serta pengembangan kompetensi untuk
                        membangun tim yang lebih siap dan profesional.
                    </p>

                    <div class="hero-buttons d-flex flex-wrap gap-3">

                        <a href="{{ route('services') }}"
                           class="btn-hero-primary">
                            Jelajahi Layanan
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        <a href="{{ route('about') }}"
                           class="btn-hero-secondary">
                            <i class="bi bi-building me-2"></i>
                            Tentang Kami
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual">

                    <div class="visual-circle">
                        <div class="visual-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>

                    <div class="floating-card floating-card-one">
                        <i class="bi bi-person-check-fill"></i>
                        <div>
                            <strong>Rekrutmen Karyawan</strong>
                            <small>Temukan kandidat yang sesuai</small>
                        </div>
                    </div>

                    <div class="floating-card floating-card-two">
                        <i class="bi bi-mortarboard-fill"></i>
                        <div>
                            <strong>Pelatihan Karyawan</strong>
                            <small>Kembangkan kompetensi</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== LAYANAN UTAMA ===== --}}
<section class="content-section">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Layanan Kami</span>

            <h2 class="section-heading">
                Solusi SDM untuk Perusahaan Anda
            </h2>

            <p class="section-description">
                Kami membantu perusahaan memperoleh tenaga kerja
                yang sesuai dan mendukung pengembangan karyawan
                melalui layanan yang berfokus pada kebutuhan SDM.
            </p>
        </div>

        <div class="row g-4">

            {{-- PENERIMAAN KARYAWAN --}}
            <div class="col-lg-6">
                <div class="service-card">

                    <div class="service-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <h4>Penerimaan Karyawan Baru</h4>

                    <p>
                        Mendukung perusahaan dalam proses pencarian
                        dan seleksi kandidat sesuai kualifikasi,
                        kebutuhan posisi, dan persyaratan pekerjaan.
                    </p>

                    <ul class="service-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Publikasi informasi lowongan kerja
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Seleksi administrasi dan CV kandidat
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Dukungan proses tes dan wawancara
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Rekomendasi kandidat sesuai kebutuhan
                        </li>
                    </ul>

                    <a href="{{ route('services') }}" class="service-link">
                        Pelajari Layanan
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                </div>
            </div>

            {{-- PELATIHAN KARYAWAN --}}
            <div class="col-lg-6">
                <div class="service-card">

                    <div class="service-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h4>Pelatihan Karyawan</h4>

                    <p>
                        Mendukung peningkatan keterampilan dan
                        pengetahuan karyawan agar dapat menjalankan
                        tugas secara lebih efektif dan profesional.
                    </p>

                    <ul class="service-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Orientasi karyawan baru
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Pengembangan keterampilan kerja
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Komunikasi dan kerja sama tim
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Evaluasi hasil pelatihan
                        </li>
                    </ul>

                    <a href="{{ route('services') }}" class="service-link">
                        Pelajari Layanan
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== KEUNGGULAN ===== --}}
<section class="content-section" style="background: #fff;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Keunggulan Kami</span>

            <h2 class="section-heading">
                Mendukung SDM yang Berkualitas
            </h2>

            <p class="section-description">
                Rekrutmen yang terarah dan pelatihan yang tepat
                dapat membantu perusahaan membangun tim yang
                kompeten dan siap berkembang.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>

                    <h5>Seleksi yang Terarah</h5>

                    <p>
                        Mendukung proses seleksi kandidat berdasarkan
                        kualifikasi dan kebutuhan posisi pekerjaan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-book-half"></i>
                    </div>

                    <h5>Pengembangan Kompetensi</h5>

                    <p>
                        Mendorong peningkatan keterampilan,
                        pengetahuan, dan kesiapan karyawan
                        melalui pelatihan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-handshake-fill"></i>
                    </div>

                    <h5>Kerja Sama Profesional</h5>

                    <p>
                        Membangun hubungan kerja sama yang baik
                        dengan perusahaan dan mendukung kebutuhan
                        pengelolaan SDM.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== ALUR LAYANAN ===== --}}
<section class="process-section">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Alur Layanan</span>

            <h2 class="section-heading">
                Langkah Menuju Tim yang Lebih Baik
            </h2>

            <p class="section-description">
                Pendekatan yang terarah untuk membantu memenuhi
                kebutuhan tenaga kerja dan pengembangan karyawan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-number">1</div>

                    <h5>Identifikasi Kebutuhan</h5>

                    <p>
                        Memahami kebutuhan posisi, kualifikasi
                        kandidat, atau kompetensi yang perlu
                        dikembangkan melalui pelatihan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-number">2</div>

                    <h5>Pelaksanaan Layanan</h5>

                    <p>
                        Mendukung proses pencarian kandidat atau
                        pelaksanaan program pelatihan sesuai
                        kebutuhan yang telah disepakati.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-number">3</div>

                    <h5>Evaluasi dan Pengembangan</h5>

                    <p>
                        Meninjau kesesuaian hasil rekrutmen atau
                        perkembangan kompetensi untuk mendukung
                        peningkatan kualitas SDM.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== ARTIKEL & BERITA ===== --}}
<section class="content-section">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Informasi Terbaru</span>

            <h2 class="section-heading">
                Artikel &amp; Berita
            </h2>

            <p class="section-description">
                Wawasan dan pembaruan informasi seputar rekrutmen dan pengembangan SDM.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($articles ?? [] as $article)
                @php
                    $formattedDate = !empty($article->tanggal_terbit)
                        ? \Illuminate\Support\Carbon::parse($article->tanggal_terbit)->format('d/m/Y')
                        : '';
                    $fullContent = $article->konten ?: ($article->ringkasan ?? '');
                    $articleGambarUrl = null;
                    if (!empty($article->gambar)) {
                        $articleGambarUrl = \Illuminate\Support\Str::startsWith($article->gambar, ['http://', 'https://'])
                            ? $article->gambar
                            : asset('storage/' . ltrim($article->gambar, '/'));
                    }
                @endphp
                <div class="col-md-4">
                    <div class="media-card">
                        @if ($articleGambarUrl)
                            <img src="{{ $articleGambarUrl }}"
                                 alt="{{ $article->judul }}">
                        @endif
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            @if ($formattedDate)
                                <div class="text-muted small mb-1">
                                    {{ $formattedDate }}
                                </div>
                            @endif
                            <h5 class="fw-bold text-dark mb-2">{{ $article->judul }}</h5>
                            <p class="text-muted small mb-4">
                                {{ $article->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($fullContent), 110) }}
                            </p>
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 mt-auto align-self-start btn-article-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetailArticle"
                                    data-judul="{{ $article->judul }}"
                                    data-tanggal="{{ $formattedDate }}"
                                    data-konten="{{ strip_tags($fullContent) }}"
                                    data-gambar="{{ $articleGambarUrl ?? '' }}">
                                Baca Selengkapnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center text-muted small py-3">
                        Belum ada artikel atau berita yang ditampilkan.
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>

{{-- ===== MODAL DETAIL ARTIKEL ===== --}}
<div class="modal fade" id="modalDetailArticle" tabindex="-1" aria-labelledby="modalDetailArticleLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0d233a, #1d70b8);">
                <h5 class="modal-title fw-bold" id="modalDetailArticleLabel">
                    <i class="bi bi-newspaper me-2" style="color: #90e0ef;"></i>
                    <span id="detailArticleTitle">Detail Artikel</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div id="detailArticleImageWrap" class="mb-3 d-none">
                    <img id="detailArticleImage"
                         src=""
                         alt=""
                         style="width: 100%; max-height: 280px; object-fit: cover; border-radius: 14px;">
                </div>
                <div id="detailArticleDate" class="text-muted small mb-2 d-none"></div>
                <div id="detailArticleContent" class="text-secondary" style="white-space: pre-line; line-height: 1.85;"></div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ===== CALL TO ACTION ===== --}}
<section class="cta-section">
    <div class="container">

        <div class="cta-box">
            <div class="row align-items-center g-4">

                <div class="col-lg-8">
                    <h2>
                        Bangun Tim yang Kompeten Bersama Kami
                    </h2>

                    <p>
                        Butuh dukungan penerimaan karyawan baru atau
                        ingin meningkatkan kompetensi tim Anda?
                        Berkah Lestari Solusi siap menjadi mitra
                        dalam pengembangan sumber daya manusia.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('services') }}"
                       class="btn-hero-primary">
                        Konsultasikan Kebutuhan
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const articleModal = document.getElementById('modalDetailArticle');
        if (!articleModal) return;

        articleModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const judul = button.getAttribute('data-judul') || 'Detail Artikel';
            const tanggal = button.getAttribute('data-tanggal') || '';
            const konten = button.getAttribute('data-konten') || '';
            const gambar = button.getAttribute('data-gambar') || '';

            document.getElementById('detailArticleTitle').textContent = judul;
            document.getElementById('detailArticleContent').textContent = konten;

            const dateEl = document.getElementById('detailArticleDate');
            if (tanggal) {
                dateEl.textContent = 'Tanggal Terbit: ' + tanggal;
                dateEl.classList.remove('d-none');
            } else {
                dateEl.textContent = '';
                dateEl.classList.add('d-none');
            }

            const imgWrap = document.getElementById('detailArticleImageWrap');
            const imgEl = document.getElementById('detailArticleImage');
            if (gambar) {
                imgEl.src = gambar;
                imgEl.alt = judul;
                imgWrap.classList.remove('d-none');
            } else {
                imgEl.src = '';
                imgWrap.classList.add('d-none');
            }
        });
    });
</script>

@endsection