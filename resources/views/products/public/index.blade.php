@extends('layouts.public')

@section('content')
<h4 class="mb-3">Daftar Produk</h4>

<div class="row">
        @forelse ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="{{ asset('storage/products/'.$product->gambar) }}"
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;">

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->nama_produk }}</h5>
                        <p class="fw-bold text-success">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                        <a href="{{ route('public.products.show', $product->id) }}"
                       class="btn btn-sm btn-outline-primary w-100">
                        Detail
                    </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-danger">
                Data produk belum tersedia.
            </div>
        @endforelse
    </div>

{{ $products->links() }}
@endsection


