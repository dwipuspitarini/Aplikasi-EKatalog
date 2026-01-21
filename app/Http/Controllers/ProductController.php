<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;  
use Illuminate\Http\RedirectResponse;  
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request): View
{
    $search = $request->search;

    $products = Product::when($search, function ($query, $search) {
        $query->where('nama_produk', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
    })
    ->latest()
    ->paginate(10);

    // agar search tidak hilang saat pagination
    $products->appends(['search' => $search]);

    // =========================
    // JIKA BELUM LOGIN (PEMBELI)
    // =========================
    if (!auth()->check()) {
        return view('products.public.index', compact('products'));
    }

    // =========================
    // JIKA LOGIN (ADMIN)
    // =========================
    return view('products.admin.index', compact('products'));
}



    public function create(): View
    {
        return view('products.admin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        //validate form
        $request->validate([
            'gambar'       => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama_produk'  => 'required',
            'deskripsi'    => 'required',
            'harga'        => 'required|numeric',
        ]);

        //upload image
        $image = $request->file('gambar');
        $image->storeAs('public/products', $image->hashName());

        //create product
        Product::create([
            'gambar'         => $image->hashName(),
            'nama_produk'    => $request->nama_produk,
            'deskripsi'      => $request->deskripsi,
            'harga'          => $request->harga
        ]);

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    public function edit(string $id): View
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //render view with product
        return view('products.admin.edit', compact('product'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'gambar'        => 'image|mimes:jpeg,jpg,png|max:2048',
            'nama_produk'   => 'required',
            'deskripsi'     => 'required',
            'harga'         => 'required|numeric'
        ]);

        //get product by ID
        $product = Product::findOrFail($id);

        //check if image is uploaded
        if ($request->hasFile('gambar')) {

            //upload new image
            $image = $request->file('gambar');
            $image->storeAs('public/products', $image->hashName());

            //delete old image
            Storage::delete('public/products/'.$product->gambar);

            //update product with new image
            $product->update([
                'gambar'        => $image->hashName(),
                'nama_produk'   => $request->nama_produk,
                'deskripsi'     => $request->deskripsi,
                'harga'         => $request->harga
            ]);

        } else {

            //update product without image
            $product->update([
                'nama_produk'   => $request->nama_produk,
                'deskripsi'     => $request->deskripsi,
                'harga'         => $request->harga
            ]);
        }

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    public function destroy($id): RedirectResponse
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //delete image
        Storage::delete('public/products/'. $product->gambar);

        //delete product
        $product->delete();

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }


    
}

