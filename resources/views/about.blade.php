@extends('layouts.app')

@section('content')

<style>
    /* ===== HERO (TEMA BIRU) ===== */
    .about-hero {
        position: relative;
        overflow: hidden;
        padding: 75px 0;
        background: linear-gradient(135deg, #0d233a, #1b3b6f 55%, #1d70b8);
        color: #fff;
        border-radius: 0 0 30px 30px;
    }

    .about-hero::before,
    .about-hero::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(77, 168, 218, 0.25);
        border-radius: 50%;
    }

    .about-hero::before {
        width: 300px;
        height: 300px;
        top: -130px;
        right: -60px;
    }

    .about-hero::after {
        width: 220px;
        height: 220px;
        bottom: -140px;
        left: -50px;
    }

    .about-hero-content {
        position: relative;
        z-index: 2;
        animation: aboutFade 0.8s ease;
    }

    .about-label {
        display: inline-block;
        padding: 8px 17px;
        border: 1px solid rgba(77, 168, 218, 0.5);
        border-radius: 50px;
        color: #90e0ef;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 20px;
        background: rgba(255, 255, 255, 0.08);
    }

    .about-hero h1 {
        font-size: clamp(2.3rem, 5vw, 3.8rem);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .about-hero h1 span {
        color: #90e0ef;
    }

    .about-hero p {
        max-width: 700px;
        margin: 0 auto;
        color: rgba(255, 255, 255, 0.85);
        font-size: 16px;
        line-height: 1.9;
    }

    /* ===== SECTION UMUM ===== */
    .about-section {
        padding: 75px 0;
        background: #f4f8fb;
    }

    .profile-section {
        padding: 80px 0;
        background: #fff;
    }

    .profile-label {
        color: #1d70b8;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .profile-title {
        color: #0d233a;
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 800;
        line-height: 1.3;
        margin: 14px 0 20px;
    }

    .profile-description {
        color: #68756f;
        font-size: 15px;
        line-height: 2;
        margin-bottom: 20px;
    }

    /* ===== HIGHLIGHT PROFIL ===== */
    .profile-highlight {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 22px;
    }

    .highlight-icon {
        min-width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #eaf3f9;
        color: #1d70b8;
        font-size: 21px;
    }

    .profile-highlight h5 {
        color: #0d233a;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .profile-highlight p {
        color: #68756f;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    /* ===== VISUAL PROFIL ===== */
    .profile-visual {
        min-height: 390px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 25px;
        background: linear-gradient(145deg, #0d233a, #1d70b8);
    }

    .profile-visual::before,
    .profile-visual::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(77, 168, 218, 0.3);
        border-radius: 50%;
    }

    .profile-visual::before {
        width: 320px;
        height: 320px;
    }

    .profile-visual::after {
        width: 250px;
        height: 250px;
    }

    .profile-building {
        position: relative;
        z-index: 1;
        color: #90e0ef;
        font-size: 125px;
    }

    .profile-stamp {
        position: absolute;
        z-index: 2;
        right: 20px;
        bottom: 25px;
        padding: 16px 20px;
        border-radius: 14px;
        background: #fff;
        color: #0d233a;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .profile-stamp strong {
        display: block;
        font-size: 14px;
    }

    .profile-stamp span {
        color: #7a857f;
        font-size: 12px;
    }

    /* ===== VISI MISI ===== */
    .about-card {
        height: 100%;
        padding: 35px;
        background: #fff;
        border: 1px solid #e1eaf2;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(13, 35, 58, 0.05);
        transition: all 0.3s ease;
    }

    .about-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 40px rgba(13, 35, 58, 0.1);
        border-color: #4da8da;
    }

    .about-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #eaf3f9;
        color: #1d70b8;
        font-size: 30px;
        margin-bottom: 24px;
    }

    .about-card h3 {
        color: #0d233a;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 17px;
    }

    .about-card p {
        color: #68756f;
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    /* ===== LAYANAN UTAMA ===== */
    .service-section {
        padding: 75px 0;
        background: #fff;
    }

    .section-title {
        color: #0d233a;
        font-size: clamp(1.8rem, 3vw, 2.4rem);
        font-weight: 800;
    }

    .section-subtitle {
        max-width: 650px;
        margin: 15px auto 0;
        color: #68756f;
        line-height: 1.9;
    }

    .service-card {
        height: 100%;
        padding: 32px 27px;
        border: 1px solid #e1eaf2;
        border-radius: 20px;
        background: #fff;
        transition: all 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-7px);
        border-color: #4da8da;
        box-shadow: 0 15px 35px rgba(13, 35, 58, 0.09);
    }

    .service-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #eaf3f9;
        color: #1d70b8;
        font-size: 29px;
        margin-bottom: 22px;
    }

    .service-card h4 {
        color: #0d233a;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 13px;
    }

    .service-card p {
        color: #68756f;
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    .service-link {
        display: inline-block;
        margin-top: 20px;
        color: #1d70b8;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
    }

    .service-link:hover {
        color: #0d233a;
    }

    /* ===== NILAI PERUSAHAAN ===== */
    .values-section {
        padding: 75px 0;
        background: #f4f8fb;
    }

    .values-title {
        color: #0d233a;
        font-size: clamp(1.8rem, 3vw, 2.4rem);
        font-weight: 800;
    }

    .values-subtitle {
        max-width: 600px;
        margin: 15px auto 0;
        color: #68756f;
        line-height: 1.8;
    }

    .value-card {
        height: 100%;
        padding: 28px 22px;
        background: #fff;
        border: 1px solid #e1eaf2;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-6px);
        border-color: #4da8da;
        box-shadow: 0 12px 30px rgba(13, 35, 58, 0.07);
    }

    .value-card i {
        display: inline-flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        background: #eaf3f9;
        color: #1d70b8;
        border-radius: 50%;
        font-size: 25px;
        margin-bottom: 18px;
    }

    .value-card h5 {
        color: #0d233a;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .value-card p {
        color: #68756f;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    /* ===== CTA ===== */
    .about-cta {
        padding: 0 0 75px;
        background: #f4f8fb;
    }

    .about-cta-box {
        padding: 45px 35px;
        background: linear-gradient(110deg, #0d233a, #1d70b8);
        border-radius: 22px;
        color: #fff;
        text-align: center;
    }

    .about-cta-box h2 {
        font-weight: 800;
        margin-bottom: 15px;
    }

    .about-cta-box p {
        max-width: 650px;
        margin: 0 auto 25px;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
    }

    .about-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 24px;
        background: linear-gradient(135deg, #4da8da, #1d70b8);
        color: #ffffff;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .about-btn:hover {
        background: #fff;
        color: #0d233a;
        transform: translateY(-3px);
    }

    @keyframes aboutFade {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 767.98px) {
        .about-hero {
            padding: 60px 20px;
            border-radius: 0 0 24px 24px;
        }

        .about-section,
        .profile-section,
        .service-section,
        .values-section {
            padding: 50px 0;
        }

        .about-card,
        .service-card {
            padding: 28px;
        }

        .profile-visual {
            min-height: 300px;
        }

        .profile-building {
            font-size: 100px;
        }

        .profile-visual::before {
            width: 260px;
            height: 260px;
        }

        .profile-visual::after {
            width: 200px;
            height: 200px;
        }

        .about-cta-box {
            padding: 35px 22px;
        }
    }
</style>

{{-- ===== HERO TENTANG KAMI ===== --}}
<section class="about-hero text-center">
    <div class="container">
        <div class="about-hero-content">

            <span class="about-label">
                <i class="bi bi-people-fill me-2"></i>
                PROFIL PERUSAHAAN
            </span>

            <h1>
                Mengembangkan SDM,<br>
                <span>Membangun Masa Depan</span>
            </h1>

            <p>
                Berkah Lestari Solusi berfokus pada layanan penerimaan
                karyawan baru dan pelatihan karyawan untuk membantu
                perusahaan mendapatkan talenta yang tepat serta
                mengembangkan potensi sumber daya manusia.
            </p>

        </div>
    </div>
</section>

{{-- ===== PROFIL PERUSAHAAN ===== --}}
<section class="profile-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="profile-label">Siapa Kami?</span>

                <h2 class="profile-title">
                    Mitra Rekrutmen dan Pengembangan Karyawan
                </h2>

                <p class="profile-description">
                    Berkah Lestari Solusi merupakan perusahaan yang
                    berfokus pada dukungan sumber daya manusia melalui
                    layanan penerimaan karyawan baru dan pelatihan
                    karyawan. Kami memahami bahwa kualitas SDM
                    berperan penting dalam mendukung perkembangan
                    dan pencapaian tujuan perusahaan.
                </p>

                <p class="profile-description">
                    Kami membantu perusahaan menjalankan proses
                    pencarian dan seleksi kandidat serta mendukung
                    pengembangan keterampilan karyawan melalui
                    program pelatihan yang disesuaikan dengan
                    kebutuhan pekerjaan.
                </p>

                <div class="profile-highlight">
                    <div class="highlight-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>

                    <div>
                        <h5>Penerimaan Karyawan yang Terarah</h5>
                        <p>
                            Mendukung proses pencarian, seleksi, dan
                            rekomendasi kandidat sesuai kebutuhan
                            serta kualifikasi pekerjaan.
                        </p>
                    </div>
                </div>

                <div class="profile-highlight">
                    <div class="highlight-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div>
                        <h5>Pengembangan Kompetensi</h5>
                        <p>
                            Mendukung peningkatan keterampilan,
                            pengetahuan, komunikasi, dan profesionalisme
                            karyawan melalui pelatihan.
                        </p>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">
                <div class="profile-visual">

                    <i class="bi bi-people-fill profile-building"></i>

                    <div class="profile-stamp">
                        <strong>Berkah Lestari Solusi</strong>
                        <span>Mitra pengembangan SDM</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== VISI DAN MISI ===== --}}
<section class="about-section">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-6">
                <div class="about-card">

                    <div class="about-icon">
                        <i class="bi bi-eye-fill"></i>
                    </div>

                    <h3>Visi Kami</h3>

                    <p>
                        Menjadi mitra terpercaya dalam penerimaan
                        dan pengembangan sumber daya manusia dengan
                        membantu perusahaan memperoleh karyawan
                        yang kompeten serta mendorong peningkatan
                        kemampuan tenaga kerja secara berkelanjutan.
                    </p>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-card">

                    <div class="about-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <h3>Misi Kami</h3>

                    <p>
                        Mendukung proses rekrutmen yang terarah,
                        membantu mencocokkan kandidat dengan kebutuhan
                        pekerjaan, menyediakan dukungan pelatihan
                        karyawan, serta mendorong budaya kerja yang
                        profesional, produktif, dan bertanggung jawab.
                    </p>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== LAYANAN UTAMA ===== --}}
<section class="service-section">
    <div class="container">

        <div class="text-center mb-5">
            <span class="profile-label">Layanan Kami</span>

            <h2 class="section-title mt-3">
                Solusi untuk Kebutuhan SDM Anda
            </h2>

            <p class="section-subtitle">
                Kami mendukung perusahaan dalam memperoleh kandidat
                yang sesuai dan mengembangkan keterampilan karyawan
                agar siap menghadapi kebutuhan dunia kerja.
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
                        Dukungan proses penerimaan karyawan mulai dari
                        identifikasi kebutuhan tenaga kerja, pencarian
                        kandidat, seleksi administrasi, hingga
                        wawancara dan rekomendasi kandidat.
                    </p>

                    <a href="{{ route('services') }}" class="service-link">
                        Lihat Detail Layanan
                        <i class="bi bi-arrow-right ms-1"></i>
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
                        Program pengembangan kompetensi yang dapat
                        mencakup orientasi karyawan baru, keterampilan
                        kerja, komunikasi, kerja sama tim, dan evaluasi
                        hasil pelatihan sesuai kebutuhan perusahaan.
                    </p>

                    <a href="{{ route('services') }}" class="service-link">
                        Lihat Detail Layanan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== NILAI PERUSAHAAN ===== --}}
<section class="values-section">
    <div class="container">

        <div class="text-center mb-5">
            <span class="profile-label">Nilai-Nilai Kami</span>

            <h2 class="values-title mt-3">
                Prinsip dalam Pengelolaan SDM
            </h2>

            <p class="values-subtitle">
                Nilai yang menjadi landasan kami dalam mendukung
                proses rekrutmen, pelatihan, dan pengembangan karyawan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-shield-check"></i>

                    <h5>Integritas</h5>

                    <p>
                        Menjunjung tinggi kejujuran, tanggung jawab,
                        dan kerahasiaan informasi kandidat maupun
                        perusahaan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-person-check"></i>

                    <h5>Profesionalisme</h5>

                    <p>
                        Mengutamakan proses kerja yang terarah,
                        objektif, dan sesuai kebutuhan perusahaan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-lightbulb"></i>

                    <h5>Pengembangan</h5>

                    <p>
                        Mendorong peningkatan pengetahuan,
                        keterampilan, dan potensi setiap karyawan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-people"></i>

                    <h5>Kolaborasi</h5>

                    <p>
                        Membangun kerja sama yang baik antara
                        perusahaan, kandidat, dan karyawan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== CALL TO ACTION ===== --}}
<section class="about-cta">
    <div class="container">

        <div class="about-cta-box">

            <i class="bi bi-people-fill mb-3 d-inline-block"
               style="font-size: 45px; color: #90e0ef;"></i>

            <h2>Mari Kembangkan Potensi SDM Bersama Kami</h2>

            <p>
                Sedang mencari kandidat untuk bergabung dengan
                perusahaan atau ingin meningkatkan kompetensi
                karyawan? Kenali layanan penerimaan dan pelatihan
                karyawan dari Berkah Lestari Solusi.
            </p>

            <a href="{{ route('services') }}" class="about-btn">
                Jelajahi Layanan Kami
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

    </div>
</section>

@endsection