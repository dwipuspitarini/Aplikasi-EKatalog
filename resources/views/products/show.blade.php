@php
    $layout = auth()->check() ? 'layouts.admin' : 'layouts.public';
@endphp

@extends($layout)

@section('content')
{{-- Tambahkan pb-5 (padding bottom) agar ada jarak dengan footer di bawah --}}
<div class="row pb-5">
    <div class="col-md-5">
        <img src="{{ asset('storage/products/'.$product->gambar) }}"
             class="img-fluid rounded">
    </div>

    <div class="col-md-7">
        <h3>{{ $product->nama_produk }}</h3>
        <h5 class="text-success">
            Rp {{ number_format($product->harga,0,',','.') }}
        </h5>

        <hr>

        <div>
            {!! nl2br(e($product->deskripsi)) !!}
        </div>
        <hr>
        <div>Stok : {{ $product->stok }}</div>
        <hr>
        {{-- 🔓 KHUSUS PUBLIC --}}
        @guest
        <div class="mt-3">
            {{-- Tambahkan me-2 untuk jarak antar tombol --}}
            <a href="https://wa.me/62811288597?text=Halo,%20saya%20ingin%20memesan%20produk%20{{ urlencode($product->nama_produk) }}"
               class="btn btn-success me-2"
               target="_blank">
                Pesan via WhatsApp
            </a>

            <a href="{{ route('home') }}" class="btn btn-secondary">
                Kembali ke Home
            </a>
        </div>
        @endguest

        {{-- 🔐 KHUSUS ADMIN --}}
        @auth
        <div class="mt-3">
            <a href="{{ route('products.edit', $product->id) }}"
               class="btn btn-warning me-2">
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