<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CV. Berkah Hardiani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        .product-img {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        .hero-banner {
            height: 350px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .hero-overlay {
            background: rgba(49, 49, 49, 0.5);
            padding: 40px;
            border-radius: 10px;
        }

        .category-card {
            transition: 0.3s;
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .product-card {
            transition: 0.3s;
        }

        .product-card:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .product-img {
            height: 220px;
            object-fit: cover;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                CV. Berkah Hardiani
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                {{-- MENU --}}
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.katalog') ? 'active' : '' }}"
                            href="{{ route('products.katalog') }}">
                            Produk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('hubungi') ? 'active' : '' }}"
                            href="{{ route('hubungi') }}">
                            Hubungi
                        </a>
                    </li>

                </ul>

                {{-- SEARCH --}}
                <form class="d-flex me-3" method="GET" action="{{ route('products.index') }}">
                    <input class="form-control me-2" type="search" name="search" placeholder="Cari produk..."
                        value="{{ request('search') }}">
                    <button class="btn btn-outline-success">
                        Search
                    </button>
                </form>

                {{-- LOGIN --}}
                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                    Login
                </a>

            </div>

        </div>
    </nav>


    <div class="container mt-4">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4">

                {{-- Kolom 1: Profil Singkat --}}
                <div class="col-lg-4 col-md-12">
                    <h5 class="fw-bold mb-4 text-uppercase" style="letter-spacing: 1px;">CV Berkah Hardiani</h5>
                    <p class="text-white-50" style="font-size: 0.95rem; line-height: 1.8; max-width: 350px;">
                        Solusi terpercaya untuk kebutuhan material bangunan berkualitas. Kami berkomitmen memberikan
                        produk terbaik untuk mendukung kokohnya bangunan Anda.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="https://web.facebook.com/bangun.rejeki.2025/" class="text-white-50 hover-white transition-all"><i
                                class="bi bi-facebook fs-5"></i></a>
                        <a href="https://instagram.com/tb.bangunrejeki" class="text-white-50 hover-white transition-all"><i
                                class="bi bi-instagram fs-5"></i></a>
                        <a href="https://wa.me/62811288597" class="text-white-50 hover-white transition-all"><i
                                class="bi bi-whatsapp fs-5"></i></a>
                    </div>
                </div>

                {{-- Kolom 2: Navigasi Cepat (Sitemap) --}}
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-4">Navigasi</h5>
                    <ul class="list-unstyled text-white-50" style="font-size: 0.95rem;">
                        <li class="mb-2"><a href="/"
                                class="text-decoration-none text-white-50 hover-white">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('products.katalog') }}"
                                class="text-decoration-none text-white-50 hover-white">Katalog Produk</a></li>
                        <li class="mb-2"><a href="{{ route('hubungi') }}"
                                class="text-decoration-none text-white-50 hover-white">Kontak</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Kontak Detail --}}
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4">Kontak Kami</h5>
                    <ul class="list-unstyled text-white-50" style="font-size: 0.95rem;">
                        <li class="d-flex mb-3">
                            <i class="bi bi-geo-alt-fill me-3 text-white"></i>
                            <span>Jl. Soekarno Hatta No.67, Palebon, Kec. Pedurungan, Kota Semarang, Jawa Tengah 50199, Indonesia</span>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="bi bi-telephone-fill me-3 text-white"></i>
                            <span>+62811288597</span>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="bi bi-envelope-fill me-3 text-white"></i>
                            <span>info@berkahhardiani.com</span>
                        </li>
                    </ul>
                </div>

                {{-- Kolom 4: Jam Operasional --}}
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4">Jam Operasional</h5>
                    <ul class="list-unstyled text-white-50" style="font-size: 0.95rem;">
                        <li
                            class="d-flex justify-content-between mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                            <span>Senin - Sabtu</span>
                            <span class="text-white">08:00 - 21:00</span>
                        </li>
                        <li
                            class="d-flex justify-content-between mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                            <span>Minggu</span>
                            <span class="text-white">08:00 - 20:00</span>
                        </li>
                    </ul>
                </div>

            </div>

            <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">

            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-white-50 mb-0" style="font-size: 0.85rem;">
                        &copy; {{ date('Y') }} <span class="text-white fw-bold">CV Berkah Hardiani</span>. All
                        Rights Reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .transition-all {
            transition: all 0.3s ease;
        }

        .hover-white:hover {
            color: white !important;
        }

        .border-opacity-25 {
            border-opacity: 0.25;
        }
    </style>

    <style>
        /* Sedikit sentuhan CSS untuk interaksi */
        .hover-white:hover {
            color: white !important;
            padding-left: 5px;
            transition: all 0.3s ease;
        }

        .hover-opacity-100:hover {
            opacity: 1 !important;
            transform: translateY(-3px);
            transition: all 0.3s ease;
            display: inline-block;
        }
    </style>
</body>

</html>
