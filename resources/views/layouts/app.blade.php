<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkah Lestari Solusi - Your Trusted Business Partner</title>
    
    <!-- CSS Bootstrap Lokal -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --dark-bg: #0f172a;
            --light-bg: #f8fafc;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            --card-shadow-hover: 0 20px 30px -10px rgba(37, 99, 235, 0.15);
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--light-bg);
            color: #334155;
        }

        /* Modern Glass Navbar */
        .navbar-custom {
            background-color: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.35rem;
            background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            color: #94a3b8 !important;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .nav-link.active {
            color: #ffffff !important;
            background-color: var(--primary-color) !important;
            font-weight: 600;
        }

        /* Modern Card Styling */
        .card-employee {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-employee:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-shadow-hover);
        }

        .img-container {
            position: relative;
            overflow: hidden;
            height: 240px;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card-employee:hover .img-container img {
            transform: scale(1.05);
        }

        .badge-dept {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.75rem;
            padding: 6px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Footer */
        footer {
            background-color: var(--dark-bg);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Memanggil Header dari Partial -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-grow-1 py-5">
        @yield('content')
    </main>

    <!-- Memanggil Footer dari Partial -->
    @include('partials.footer')

    <!-- JS Bootstrap Lokal -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>