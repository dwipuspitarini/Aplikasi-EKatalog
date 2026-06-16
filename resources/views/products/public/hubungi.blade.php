@extends('layouts.public')

@section('title', 'Hubungi Kami')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <style>
    /* Ukuran lingkaran ikon */
    .icon-circle {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    /* Warna khusus brand */
    .bg-tokopedia { background-color: #42b549; }
    .bg-instagram { background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); }

    /* Efek hover pada kartu */
    .contact-card {
        transition: all 0.3s ease;
    }
    .contact-card:hover {
        transform: translateY(-10px);
        background-color: #f8f9fa;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .transition-all { transition: all 0.3s ease; }
</style>
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Hubungi Kami</h2>
            <p class="text-muted">Pilih layanan yang memudahkan Anda untuk berinteraksi dengan kami.</p>
        </div>

        <div class="row g-4 justify-content-center">
            
            {{-- WhatsApp --}}
            <div class="col-md-4 col-lg-3">
                <a href="https://wa.me/62811288597" target="_blank" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm contact-card text-center p-4">
                        <div class="icon-circle bg-success text-white mb-3 mx-auto">
                            <i class="bi bi-whatsapp fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark">WhatsApp</h5>
                        <p class="small text-muted mb-0">Konsultasi cepat via chat</p>
                    </div>
                </a>
            </div>

            {{-- Tokopedia --}}
            <div class="col-md-4 col-lg-3">
                <a href="https://www.tokopedia.com/tbbangunrejeki" target="_blank" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm contact-card text-center p-4">
                        <div class="icon-circle bg-tokopedia text-white mb-3 mx-auto">
                            <i class="bi bi-bag-check-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Tokopedia</h5>
                        <p class="small text-muted mb-0">Belanja aman & cicilan</p>
                    </div>
                </a>
            </div>

            {{-- TikTok --}}
            <div class="col-md-4 col-lg-3">
                <a href="https://www.tiktok.com/@bangunrejeki" target="_blank" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm contact-card text-center p-4">
                        <div class="icon-circle bg-dark text-white mb-3 mx-auto">
                            <i class="bi bi-tiktok fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark">TikTok</h5>
                        <p class="small text-muted mb-0">Update produk & tips</p>
                    </div>
                </a>
            </div>

            {{-- Instagram --}}
            <div class="col-md-4 col-lg-3">
                <a href="https://instagram.com/tb.bangunrejeki" target="_blank" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm contact-card text-center p-4">
                        <div class="icon-circle bg-instagram text-white mb-3 mx-auto">
                            <i class="bi bi-instagram fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Instagram</h5>
                        <p class="small text-muted mb-0">Galeri proyek kami</p>
                    </div>
                </a>
            </div>

            {{-- Alamat / Google Maps --}}
            <div class="col-12 mt-4">
                <div class="card border-0 shadow-sm p-4 overflow-hidden">
                    <div class="row align-items-center">
                        <div class="col-md-5 mb-4 mb-md-0">
                            <h4 class="fw-bold mb-3">CV BERKAH HARDIANI</h4>
                            <h5 class="fw-bold mb-3">TB BANGUN REJEKI</h5>
                            <p class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Jl. Soekarno Hatta No.67, Palebon, Kec. Pedurungan, Kota Semarang, Jawa Tengah 50199, Indonesia </p>
                            <a href="https://maps.app.goo.gl/eTS7JNf4bxBEEagV7" target="_blank" class="btn btn-outline-dark px-4 rounded-pill">
                                Lihat di Google Maps
                            </a>
                        </div>
                        <div class="col-md-7">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.035886029716!2d110.46717007401884!3d-7.005057268610507!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708cfceaf90109%3A0x8a42fb0043ee5ce2!2sTB.%20Bangun%20Rejeki!5e0!3m2!1sid!2sid!4v1775312596628!5m2!1sid!2sid" 
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
