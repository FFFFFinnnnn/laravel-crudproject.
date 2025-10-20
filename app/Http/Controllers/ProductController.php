<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use illuminate\View\View;

class ProductController extends Controller
{
    //
    public function index() : View
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));

    }
    //buat method ctreate
    public function create() : View
    {
        return view('products.create');
    }

    //method untuk simpan data ke tablel database
    public function store(Request $request) : RedirectResponse
    {
        //validasi data
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        //upload image
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        //simpan data ke database
        Product::create([
            'image' => $imageName,
            'title' => $request->title,
            'description' => str_replace(['<p>', '</p>'], '', $request->description),
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Data Berhasil Ditambah');
    }
    //method untuk detail produk
    public function show(string $id) : View
    {
        //ambil id product
        $product = Product::findOrFail($id);
        //render detail produk berdasarkan id
        return view('products.show', compact('product'));
    }
    //method untuk edit produk
    public function edit(string $id) : View
    {
        //ambil id product
        $product = Product::findOrFail($id);
        //render detail produk berdasarkan id
        return view('products.edit', compact('product'));
    }
    //method untuk update produk
    public function update(Request $request, string $id) : RedirectResponse
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $imageName = $product->image;
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            $oldPath = public_path('images/' . $product->image);
            if (file_exists($oldPath) && is_file($oldPath)) {
                unlink($oldPath);
            }
            // Upload gambar baru
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        $product->update([
            'image' => $imageName,
            'title' => $request->title,
            'description' => str_replace(['<p>', '</p>'], '', $request->description),
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Data Berhasil Diubah');
    }

    //method hapus produk
    public function destroy(string $id) : RedirectResponse 
    {
        //ambil id product
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Data Berhasil Dihapus');
    }
}