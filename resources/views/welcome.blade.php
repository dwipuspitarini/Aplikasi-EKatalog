@extends('layouts.public')

@section('content')
    {{-- HERO / BANNER --}}
    <div class="mb-5">
        <div class="rounded-3 d-flex align-items-center w-100"
            style="
         height: 400px;
         background: url('{{ asset('images/back.png') }}') no-repeat center center;
         background-size: cover;
         position: relative;
         overflow: hidden;
         ">

            {{-- Konten Teks Rata Kiri --}}
            <div class="container" style="position: relative; z-index: 2;">
                <div class="row">
                    <div class="col-md-7 ps-md-5">
                        <h1 class="fw-bold display-5 mb-3 text-dark">
                            CV Berkah Hardiani
                        </h1>
                        <p class="lead mb-4 text-dark" style="max-width: 500px; opacity: 0.9;">
                            Menyediakan berbagai kebutuhan bangunan seperti
                            semen, cat, dan tandon dengan kualitas terbaik untuk proyek Anda.
                        </p>
                        <style>
                            /* Gaya Awal Tombol (Outline) */
                            .btn-custom-outline {
                                color: #2C3E50;
                                /* Warna teks charcoal */
                                background-color: transparent;
                                /* Transparan */
                                border: 2px solid #2C3E50;
                                /* Garis tepi charcoal */
                                border-radius: 8px;
                                /* Sudut sedikit membulat agar modern */
                                transition: all 0.3s ease-in-out;
                                /* Efek transisi halus */
                            }

                            /* Gaya Saat Tombol Di-Hover (Menjadi Block) */
                            .btn-custom-outline:hover {
                                background-color: #2C3E50;
                                /* Berubah menjadi warna penuh */
                                color: #FFFFFF;
                                /* Teks berubah jadi putih agar terbaca */
                                border-color: #2C3E50;
                                transform: translateY(-2px);
                                /* Sedikit naik saat di-hover (opsional) */
                            }

                            /* Gaya Saat Tombol Di-Klik (Active) */
                            .btn-custom-outline:active {
                                background-color: #1A252F;
                                /* Sedikit lebih gelap saat diklik */
                                transform: translateY(0);
                            }
                        </style>
                        {{-- Tombol dengan efek Outline ke Block --}}
                        <a href="{{ route('products.katalog') }}" class="btn btn-custom-outline btn-lg px-4 fw-bold shadow-sm align-self-start {{ request()->routeIs('products.katalog') ? 'active' : '' }}">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr class="my-5">
    {{-- PROFIL PERUSAHAAN --}}
    <div class="container py-5">
        <h4 class="text-center mb-4 fw-bold">Tentang Kami</h4><br>

        <div class="row align-items-center">

            {{-- Bagian Foto (Kiri) --}}
            <div class="col-md-5 mb-4 mb-md-0 text-center">
                <img src="{{ asset('images/profil.jpeg') }}" alt="Profil CV Berkah Hardiani"
                    class="img-fluid rounded-4 shadow" style="width: 100%; max-height: 350px; object-fit: cover;">
            </div>

            {{-- Bagian Deskripsi (Kanan) --}}
            <div class="col-md-7 ps-md-5">
                <p class="text-muted mb-3" style="text-align: justify;">
                    <strong>CV Berkah Hardiani</strong> adalah penyedia material bangunan terpercaya yang berfokus pada
                    pemenuhan kebutuhan konstruksi skala kecil hingga besar. Kami memahami bahwa bangunan yang kokoh dimulai
                    dari material yang berkualitas.
                </p>

                <p class="text-muted mb-4" style="text-align: justify;">
                    Sejak didirikan, kami berkomitmen untuk menyediakan produk unggulan seperti semen, berbagai jenis cat,
                    hingga sistem penampungan air (tandon) yang telah teruji durabilitasnya. Kami tidak hanya menjual
                    produk, tapi juga memberikan solusi material yang tepat untuk setiap proyek Anda.
                </p>
            </div>
        </div>
    </div>

    <hr class="my-5"> {{-- Garis pemisah opsional --}}

    {{-- KATEGORI PRODUK --}}
    <div class="container mb-5">
        <h4 class="text-center mb-4 fw-bold">Kategori Produk</h4>

        <div class="row text-center g-4"> {{-- g-4 memberikan jarak antar kolom yang rapi --}}

            {{-- 1. Material Bangunan --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/material.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Material Bangunan']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        MATERIAL BANGUNAN
                    </a>
                </div>
            </div>

            {{-- 2. Semen --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/semen.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Semen & Perekat']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        SEMEN & PEREKAT
                    </a>
                </div>
            </div>

            {{-- 3. Cat --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/cat.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Cat']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        CAT
                    </a>
                </div>
            </div>

            {{-- 4. Tandon --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/tandon.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Tandon & Plumbing']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        TANDON & PLUMBING
                    </a>
                </div>
            </div>

            {{-- 5. Perkakas --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/perkakas.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Perkakas']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        PERKAKAS
                    </a>
                </div>
            </div>

            {{-- 6. Besi --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/besi.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Besi & Baja']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        BESI & BAJA
                    </a>
                </div>
            </div>

            {{-- 7. Atap --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/atap.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Atap & Rangka Atap']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        ATAP & RANGKA ATAP
                    </a>
                </div>
            </div>

            {{-- 8. Alat Keselamatan --}}
            <div class="col-md-3 col-6">
                <div class="card category-card p-3 shadow-sm border-0">
                    <img src="{{ asset('images/safety.png') }}" class="img-fluid rounded mb-3"
                        style="height:150px; object-fit:cover">
                    <a href="{{ route('products.katalog', ['kategori' => 'Alat Keselamatan']) }}"
                        class="btn btn-secondary btn-sm fw-bold w-100">
                        ALAT KESELAMATAN
                    </a>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="container py-5">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <i class="bi bi-truck fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Pengiriman Cepat</h5>
                <p class="text-muted small">Siap kirim ke lokasi proyek Anda tepat waktu.</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-patch-check fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Kualitas Terjamin</h5>
                <p class="text-muted small">Hanya menyediakan material standar SNI.</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-tags fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Harga Kompetitif</h5>
                <p class="text-muted small">Harga terbaik untuk kontraktor maupun eceran.</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-chat-dots fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Konsultasi Gratis</h5>
                <p class="text-muted small">Bingung hitung jumlah semen? Kami siap bantu.</p>
            </div>
        </div>
    </div>
@endsection
