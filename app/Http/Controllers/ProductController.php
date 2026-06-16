<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;  
use Illuminate\Http\RedirectResponse;  
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $products = Product::when($search, function ($query, $search) {
        $query->where('nama_produk', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
    })->latest()->paginate(10);

    // JIKA USER TIDAK LOGIN (TAMPILAN PUBLIK)
    if (!auth()->check()) {
        return view('welcome', compact('products')); // <--- HARUS 'welcome'
    }

    // JIKA ADMIN LOGIN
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
            'stok'        => 'required|numeric',
            'kategori'        => 'required',
        ]);

        //upload image
        $image = $request->file('gambar');
        $image->storeAs('public/products', $image->hashName());

        //create product
        Product::create([
            'gambar'         => $image->hashName(),
            'nama_produk'    => $request->nama_produk,
            'deskripsi'      => $request->deskripsi,
            'harga'          => $request->harga,
            'stok'           => $request->stok,
            'kategori'       => $request->kategori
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
            'harga'         => 'required|numeric',
            'stok'          => 'required|numeric',
            'kategori'      => 'required',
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
                'harga'         => $request->harga,
                'stok'          => $request->stok,
                'kategori'      => $request->kategori
            ]);

        } else {

            //update product without image
            $product->update([
                'nama_produk'   => $request->nama_produk,
                'deskripsi'     => $request->deskripsi,
                'harga'         => $request->harga,
                'stok'          => $request->stok,
                'kategori'      => $request->kategori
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

    public function katalog(Request $request)
{
    $search = $request->search;
    // Gunakan request('kategori') langsung, Laravel otomatis melakukan decode %26 menjadi &
    $kategori = $request->kategori; 

    $products = Product::when($search, function ($query, $search) {
            $query->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        })
        ->when($kategori, function ($query, $kategori) {
            // Kita gunakan where 'like' agar lebih fleksibel terhadap spasi atau karakter khusus
            return $query->where('kategori', 'like', $kategori);
        })
        ->latest()
        ->paginate(12);

    $products->appends(['search' => $search, 'kategori' => $kategori]);

    return view('products.public.index', compact('products'));
}
    
}

