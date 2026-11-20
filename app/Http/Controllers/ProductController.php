<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('pages.product.show', [
            'sName' => 'Celestial Shop',
            'sAddress' => 'Canterlot Street',
            'sStatus' => 'Buka',
            'data_produk' => Product::orderBy('id_product', 'desc')->paginate(10),
        ]);
    }

    public function addProduct()
    {
        return view('pages.product.addProduct');
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        Product::create($validated + ['id_category' => rand(1, 3)]);

        return redirect('/product')->with('message', 'Data Berhasil Ditambahkan');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name_product' => 'required|string|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product' => 'required|string',
        ], [
            'name_product.required' => 'Nama produk wajib diisi.',
            'name_product.string' => 'Nama produk harus berupa teks.',
            'name_product.min' => 'Nama produk minimal 4 karakter.',
            'name_product.max' => 'Nama produk maksimal 20 karakter.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer' => 'Stok produk harus berupa angka bulat.',
            'stock_product.min' => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer' => 'Harga produk harus berupa angka bulat.',
            'price_product.min' => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required' => 'Deskripsi produk wajib diisi.',
            'desc_product.string' => 'Deskripsi produk harus berupa teks.',
        ]);

    }

    public function show(string $id)
    {
        return view('pages.product.detail', [
            'detail_produk' => Product::findOrFail($id),
        ]);
    }

    public function edit(string $id)
    {
        return view('pages.product.editProduct', [
            'updated_produk' => Product::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $product->update($this->validateProduct($request));

        return redirect('/product')->with('message', 'Data Berhasil Diupdate');
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return redirect('/product')->with('message', 'Data Berhasil Dihapus');
    }
}

