@extends('layouts.admin')

@section('content')
<div class="row">
        @forelse ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="{{ asset('storage/products/'.$product->gambar) }}"
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;">

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->nama_produk }}</h5>
                        <p class="card-text">
                            {{ Str::limit(strip_tags($product->deskripsi), 80) }}
                        </p>
                        <p class="fw-bold text-success">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-danger">
                Data produk belum tersedia.
            </div>
        @endforelse
    </div>

<div class="d-flex justify-content-center mt-4">
    {{ $products->links() }}
</div>

@endsection
