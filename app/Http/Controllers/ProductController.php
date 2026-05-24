<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
class ProductController extends Controller
{
    public function index()
    {
        $data = Product::with('category')->get();
        return view('Product.index', compact('data'));
    }

    public function tambah()
    {
        $kategori = Category::all();
        return view('Product.tambah', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required',
            'stock' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Data berhasil ditambahkan');
    }
    public function edit($id)
    {
        $data = Product::findOrFail($id);
        $kategori = Category::all();
        return view('Product.edit', compact('data', 'kategori'));
    }
    public function update($id, Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required',
            'stock' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        $data = Product::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Data berhasil diperbarui');
    }
    public function destroy($id)
    {
        $data = Product::findOrFail($id);
        $data->delete();

        return redirect()->route('products.index')
            ->with('success', 'Data berhasil dihapus');
    }

}