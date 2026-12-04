<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* ===== NAVBAR BERKAH LESTARI SOLUSI (TEMA BIRU) ===== */
    .navbar-custom {
        background: linear-gradient(110deg, #0d233a, #1b3b6f);
        padding: 10px 0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        border-bottom: 2px solid #4da8da;
        z-index: 1030;
    }

    /* BRAND */
    .navbar-custom .navbar-brand {
        text-decoration: none;
        margin-right: 25px;
    }

    .brand-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(145deg, #4da8da, #1d70b8);
        color: #ffffff;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
        overflow: hidden;
    }

    .brand-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .navbar-brand:hover .brand-icon {
        transform: translateY(-3px);
    }

    .brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .brand-name {
        color: #ffffff;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .brand-subtitle {
        color: #90e0ef;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 5px;
        margin-top: 4px;
    }

    /* NAVIGATION */
    .navbar-custom .nav-link {
        position: relative;
        color: rgba(255, 255, 255, 0.85);
        font-size: 14px;
        font-weight: 500;
        padding: 11px 15px !important;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .navbar-custom .nav-link:hover,
    .navbar-custom .nav-link.active {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.12);
    }

    .navbar-custom .nav-link::after {
        content: "";
        position: absolute;
        left: 15px;
        right: 15px;
        bottom: 4px;
        height: 2px;
        background: #4da8da;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
    }

    .navbar-custom .nav-link:hover::after,
    .navbar-custom .nav-link.active::after {
        transform: scaleX(1);
    }

    /* MENU MOBILE */
    .navbar-custom .navbar-toggler {
        padding: 8px;
    }

    .navbar-custom .navbar-toggler:focus {
        box-shadow: none;
    }

    @media (max-width: 991.98px) {
        .navbar-custom .navbar-collapse {
            margin-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .navbar-custom .nav-link {
            padding: 12px 15px !important;
        }

        .navbar-custom .nav-link::after {
            display: none;
        }

        .brand-name {
            font-size: 15px;
        }
    }
</style>

<!-- HEADER & NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container py-2">

        <!-- BRAND PERUSAHAAN DENGAN LOGO GAMBAR -->
        <a class="navbar-brand d-flex align-items-center gap-3"
           href="{{ route('home') }}">

            <div class="brand-icon">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PT. Berkah Lestari Solusi" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center;">
                    <i class="bi bi-buildings-fill"></i>
                </div>
            </div>

            <div class="brand-text">
                <span class="brand-name">BERKAH LESTARI</span>
                <span class="brand-subtitle">SOLUSI</span>
            </div>
        </a>

        <!-- TOMBOL MENU MOBILE -->
        <button class="navbar-toggler shadow-none border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU NAVIGASI -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 py-3 py-lg-0">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>
                        Beranda
                    </a>
                </li>

                <!-- TENTANG KAMI -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">
                        <i class="bi bi-info-circle me-1"></i>
                        Tentang Kami
                    </a>
                </li>

                <!-- LAYANAN -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                       href="{{ route('services') }}">
                        <i class="bi bi-grid me-1"></i>
                        Layanan
                    </a>
                </li>

                <!-- TIM KAMI -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}"
                       href="{{ route('employees.index') }}">
                        <i class="bi bi-people me-1"></i>
                        Tim Kami
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>