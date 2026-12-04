<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();

        return view('product.tampil', ['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('product.tambah', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
            'price' => $request->input('price'),
            'stock' => $request->input('stock'),
            'image' => $imagePath,
        ]);

        return redirect('/product')->with('success', 'Berhasil Tambah Product!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('product.detail', ['product' => $product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('product.edit', [
            'product' => $product,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $oldImage = $product->image;
        $imagePath = $oldImage;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');

            if (!$imagePath) {
                return back()->withErrors([
                    'image' => 'Gagal menyimpan gambar baru.'
                ])->withInput();
            }
        }

        try {
            $product->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'category_id' => $request->input('category_id'),
                'price' => $request->input('price'),
                'image' => $imagePath,
            ]);
        } catch (\Throwable $e) {
            if ($imagePath && $imagePath !== $oldImage) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        if ($oldImage && $oldImage !== $imagePath) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect('/product')->with('success', 'Berhasil Update Product!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->transactions()->exists()) {
            return redirect('/product')->with(
                'error',
                'Product tidak dapat dihapus karena memiliki riwayat Transaction!'
            );
        }

        $imagePath = $product->image;

        $product->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect('/product')->with(
            'success',
            'Berhasil Delete Product!'
        );
    }
}
