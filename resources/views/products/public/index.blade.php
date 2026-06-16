@extends('layouts.public')

@section('content')
<div class="container py-5">

    {{-- Grid Produk 3 Kolom --}}
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-lg-4 col-md-6 col-12"> {{-- Ini yang membuat 3 kolom di desktop --}}
            <div class="card h-100 border-0 shadow-sm product-card">
                <div class="position-relative overflow-hidden">
                    {{-- Badge Kategori --}}
                    <span class="badge position-absolute top-0 start-0 m-3 py-2 px-3 bg-white text-dark shadow-sm fw-bold text-uppercase" style="z-index: 10; font-size: 0.7rem;">
                        {{ $product->kategori }}
                    </span>
                    
                    <img src="{{ asset('storage/products/' . $product->gambar) }}" 
                         class="card-img-top transition" 
                         alt="{{ $product->nama_produk }}"
                         style="height: 250px; object-fit: cover;">
                </div>
                
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2 text-dark">{{ $product->nama_produk }}</h5>
                    <p class="text-muted small mb-3 text-truncate-2">
                        {{ Str::limit($product->deskripsi, 80) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="h5 mb-0 fw-bold text-primary">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-0 p-4 pt-0 text-center">
                    <div class="d-grid">
                        <a href="{{ route('public.products.show', $product->id) }}" 
                           class="btn btn-custom-outline fw-bold">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="{{ asset('images/empty-box.png') }}" alt="Kosong" style="width: 150px; opacity: 0.5;">
            <p class="mt-3 text-muted">Belum ada produk yang tersedia saat ini.</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links() }}
    </div>
</div>

<style>
    /* Menghilangkan border default dan efek hover card */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .transition {
        transition: transform 0.5s ease;
    }
    .product-card:hover .transition {
        transform: scale(1.1);
    }
    /* Membatasi teks deskripsi 2 baris saja */
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Tombol Custom Outline sesuai gaya sebelumnya */
    .btn-custom-outline {
        color: #BF4646;
        background-color: transparent;
        border: 2px solid #BF4646;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-custom-outline:hover {
        background-color: #BF4646;
        color: white;
    }
</style>
@endsection