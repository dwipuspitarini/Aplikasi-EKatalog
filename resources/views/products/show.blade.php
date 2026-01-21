@extends('layouts.public')

@section('content')
<div class="row">
    <div class="col-md-5">
        <img src="{{ asset('/storage/products/'.$product->gambar) }}"
             class="img-fluid rounded">
    </div>

    <div class="col-md-7">
        <h3>{{ $product->nama_produk }}</h3>
        <h5 class="text-success">
            Rp {{ number_format($product->harga,0,',','.') }}
        </h5>

        <hr>

        <div>
            {!! $product->deskripsi !!}
        </div>

        {{-- 🔐 KHUSUS ADMIN --}}
        @auth
        <hr>
        <div class="mt-3">
            <a href="{{ route('products.edit', $product->id) }}"
               class="btn btn-warning">
                Edit
            </a>

            <form action="{{ route('products.destroy', $product->id) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger"
                        onclick="return confirm('Yakin hapus produk?')">
                    Hapus
                </button>
            </form>
        </div>
        @endauth
    </div>
</div>
@endsection
