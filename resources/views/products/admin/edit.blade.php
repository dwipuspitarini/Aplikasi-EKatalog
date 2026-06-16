@extends('layouts.admin')

@section('title', 'Katalog Produk')

@section('content')

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">GAMBAR</label>
                                <input type="file" class="form-control @error('gambar') is-invalid @enderror" name="gambar">
                            
                                <!-- error message untuk image -->
                                @error('gambar')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">NAMA PRODUK</label>
                                <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" placeholder="Masukkan Nama Produk">
                            
                                <!-- error message untuk title -->
                                @error('nama_produk')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">DESKRIPSI</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="5" placeholder="Masukkan Deskripsi Product">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                            
                                <!-- error message untuk description -->
                                @error('deskripsi')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">HARGA</label>
                                        <input type="number" class="form-control @error('harga') is-invalid @enderror" name="harga" value="{{ old('harga', $product->harga) }}" placeholder="Masukkan Harga Produk">
                                    
                                        <!-- error message untuk price -->
                                        @error('harga')
                                            <div class="alert alert-danger mt-2">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">STOK PRODUK</label>
                                <input type="text" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', $product->stok) }}" placeholder="Masukkan Stok Produk">
                            
                                <!-- error message untuk title -->
                                @error('stok')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">KATEGORI</label>
                                <select class="form-control @error('kategori') is-invalid @enderror" name="kategori">
                                    <option value="">-- Pilih Kategori Produk --</option>
                                    <option value="Material Bangunan" {{ old('kategori', $product->kategori ?? '') == 'Material Bangunan' ? 'selected' : '' }}>
                                        Material Bangunan
                                    </option>
                                    <option value="Cat" {{ old('kategori', $product->kategori ?? '') == 'Cat' ? 'selected' : '' }}>
                                        Cat
                                    </option>
                                    <option value="Tandon & Plumbing" {{ old('kategori', $product->kategori ?? '') == 'Tandon & Plumbing' ? 'selected' : '' }}>
                                        Tandon & Plumbing
                                    </option>
                                    <option value="Semen & Perekat" {{ old('kategori', $product->kategori ?? '') == 'Semen & Perekat' ? 'selected' : '' }}>
                                        Semen & Perekat
                                    </option>
                                    <option value="Perkakas" {{ old('kategori', $product->kategori ?? '') == 'Perkakas' ? 'selected' : '' }}>
                                        Perkakas
                                    </option>
                                    <option value="Besi & Baja" {{ old('kategori', $product->kategori ?? '') == 'Besi & Baja' ? 'selected' : '' }}>
                                        Besi & Baja
                                    </option>
                                    <option value="Atap & Rangka Atap" {{ old('kategori', $product->kategori ?? '') == 'Atap & Rangka Atap' ? 'selected' : '' }}>
                                        Atap & Rangka Atap
                                    </option>
                                    <option value="Alat Keselamatan" {{ old('kategori', $product->kategori ?? '') == 'Alat Keselamatan' ? 'selected' : '' }}>
                                        Alat Keselamatan
                                    </option>
                                </select>
                                @error('kategori')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            
                            <button type="submit" class="btn btn-md btn-primary me-3">UPDATE</button>
                            <button type="reset" class="btn btn-md btn-warning">RESET</button>

                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
