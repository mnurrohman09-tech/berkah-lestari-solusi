<!-- Bootstrap Icons (hapus jika sudah tersedia di layout utama) -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* ===== FOOTER BERKAH LESTARI SOLUSI (TEMA BIRU) ===== */
    .footer-custom {
        position: relative;
        background: linear-gradient(135deg, #0d233a, #1b3b6f);
        color: #ffffff;
        padding: 55px 0 0;
        margin-top: auto;
        border-top: 3px solid #4da8da;
        overflow: hidden;
    }

    .footer-custom::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -80px;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(77, 168, 218, 0.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        margin-bottom: 18px;
    }

    .footer-brand-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #4da8da, #1d70b8);
        color: #ffffff;
        font-size: 23px;
    }

    .footer-brand-name {
        display: block;
        color: #ffffff;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .footer-brand-subtitle {
        display: block;
        color: #90e0ef;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 5px;
        margin-top: 3px;
    }

    .footer-description {
        color: rgba(255, 255, 255, 0.8);
        font-size: 14px;
        line-height: 1.9;
        max-width: 390px;
    }

    .footer-title {
        color: #90e0ef;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 22px;
        position: relative;
        padding-bottom: 12px;
    }

    .footer-title::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 38px;
        height: 2px;
        background: #4da8da;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 13px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: #ffffff;
        padding-left: 5px;
    }

    .footer-links a i {
        margin-right: 7px;
        color: #4da8da;
    }

    .footer-contact {
        color: rgba(255, 255, 255, 0.8);
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 13px;
    }

    .footer-contact i {
        color: #4da8da;
        margin-right: 9px;
        font-size: 16px;
    }

    .footer-social {
        display: flex;
        gap: 10px;
        margin-top: 22px;
    }

    .footer-social a {
        width: 39px;
        height: 39px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: 1px solid rgba(77, 168, 218, 0.45);
        border-radius: 10px;
        color: #90e0ef;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .footer-social a:hover {
        background: #4da8da;
        color: #ffffff;
        transform: translateY(-3px);
    }

    .footer-divider {
        border-color: rgba(255, 255, 255, 0.15);
        margin: 38px 0 0;
    }

    .footer-bottom {
        padding: 20px 0;
        background: rgba(0, 0, 0, 0.2);
    }

    .footer-copyright {
        color: rgba(255, 255, 255, 0.75);
        font-size: 13px;
        margin: 0;
    }

    .footer-copyright span.company-name {
        color: #ffffff;
        font-weight: 600;
    }

    .footer-copyright span.footer-tagline {
        color: #90e0ef;
    }

    .footer-back-top {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #90e0ef;
        font-size: 13px;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-back-top:hover {
        color: #ffffff;
    }

    @media (max-width: 767.98px) {
        .footer-custom {
            padding-top: 40px;
        }

        .footer-column {
            margin-bottom: 30px;
        }

        .footer-bottom {
            text-align: center;
        }

        .footer-back-top {
            margin-top: 12px;
        }
    }
</style>

<!-- FOOTER -->
<footer class="footer-custom mt-auto">

    <div class="container">

        <div class="row g-4">

            <!-- INFORMASI PERUSAHAAN -->
            <div class="col-lg-5 col-md-6 footer-column">

                <a href="{{ route('home') }}" class="footer-brand">

                    <div class="footer-brand-icon">
                        <i class="bi bi-buildings-fill"></i>
                    </div>

                    <div>
                        <span class="footer-brand-name">
                            BERKAH LESTARI
                        </span>

                        <span class="footer-brand-subtitle">
                            SOLUSI
                        </span>
                    </div>

                </a>

                <p class="footer-description">
                    Berkah Lestari Solusi berkomitmen untuk memberikan
                    solusi dan layanan terbaik dengan mengutamakan
                    profesionalisme, kualitas, serta kepercayaan.
                </p>

                <!-- MEDIA SOSIAL -->
                <div class="footer-social">

                    <!-- Ganti # dengan URL media sosial resmi -->
                    <a href="https://www.instagram.com/yshgroup.recruitment/"
                       aria-label="Instagram"
                       title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="https://www.linkedin.com/company/english-1-ysh-group/home/"
                       aria-label="LinkedIn"
                       title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>

                    <a href="https://wa.me/628119199923"
                       aria-label="WhatsApp"
                       title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                </div>

            </div>

            <!-- MENU NAVIGASI -->
            <div class="col-lg-3 col-md-6 footer-column">

                <h5 class="footer-title">Navigasi</h5>

                <ul class="footer-links">

                    <li>
                        <a href="{{ route('home') }}">
                            <i class="bi bi-chevron-right"></i>
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">
                            <i class="bi bi-chevron-right"></i>
                            Tentang Kami
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('services') }}">
                            <i class="bi bi-chevron-right"></i>
                            Layanan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('employees.index') }}">
                            <i class="bi bi-chevron-right"></i>
                            Tim Kami
                        </a>
                    </li>

                </ul>

            </div>

            <!-- INFORMASI KONTAK -->
            <div class="col-lg-4 col-md-6 footer-column">

                <h5 class="footer-title">Hubungi Kami</h5>

                <p class="footer-contact">
                    <i class="bi bi-geo-alt-fill"></i>
                    Jl. Margonda No.274, Kemiri Muka, Kecamatan Beji, Kota Depok, Jawa Barat 16423
                </p>

                <p class="footer-contact">
                    <i class="bi bi-envelope-fill"></i>
                    berkahlestarisolusi@gmail.com
                </p>

                <p class="footer-contact">
                    <i class="bi bi-telephone-fill"></i>
                    +62 2177-2056-20
                </p>

                <p class="footer-contact">
                    <i class="bi bi-clock-fill"></i>
                    Senin - Jumat
                    = 08:00 - 17:00
                </p>

            </div>

        </div>

        <hr class="footer-divider">

    </div>

    <!-- COPYRIGHT -->
    <div class="footer-bottom">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-8 text-center mx-auto">
                    <p class="footer-copyright">
                        &copy; {{ date('Y') }}
                        <span class="company-name">Berkah Lestari Solusi</span>.
                        Hak cipta dilindungi.
                        <span class="footer-tagline">
                            | Your Trusted Business Partner
                        </span>
                    </p>
                </div>

            </div>

        </div>

    </div>

</footer>