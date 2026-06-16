@extends('layouts.admin')

@section('title', 'Katalog Produk')

@section('content')

<div class="card border-0 shadow-sm rounded">
    <div class="card-body">

        <a href="{{ route('products.create') }}" class="btn btn-md btn-success mb-3">
            TAMBAH PRODUK
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">GAMBAR</th>
                    <th scope="col">NAMA PRODUK</th>
                    <th scope="col">HARGA</th>
                    <th scope="col">DESKRIPSI</th>
                    <th scope="col">STOK</th>
                    <th scope="col">KATEGORI</th>
                    <th scope="col" style="width: 20%">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="text-center">
                            <img src="{{ asset('/storage/products/'.$product->gambar) }}"
                            class="card-img-top product-img">
                        </td>

                        <td>{{ $product->nama_produk }}</td>

                        <td>
                            Rp {{ number_format($product->harga, 2, ',', '.') }}
                        </td>

                        <td>
                            {!! $product->deskripsi !!}
                        </td>
                        <td>{{ $product->stok }}</td>
                        <td>{{ $product->kategori }}</td>
                        <td class="text-center">
                            <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                  action="{{ route('products.destroy', $product->id) }}"
                                  method="POST">

                                <a href="{{ route('public.products.show', $product->id) }}" 
                                    class="btn btn-sm btn-dark">DETAIL</a>
                                    
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn btn-sm btn-primary">EDIT</a>

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    HAPUS
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="alert alert-danger mb-0">
                                Data Products belum Tersedia.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $products->links() }}

    </div>
</div>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
@if(session('success'))
    Swal.fire({
        icon: "success",
        title: "BERHASIL",
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000
    });
@elseif(session('error'))
    Swal.fire({
        icon: "error",
        title: "GAGAL!",
        text: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 2000
    });
@endif
</script>

@endsection
