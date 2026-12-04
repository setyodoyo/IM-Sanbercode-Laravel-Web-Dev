<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('category.tampil', ['categories' => $categories]);
    }

    public function create()
    {
        return view('category.tambah');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => ['required', 'max:255', 'min:5'],
            'description' => ['required'],
        ], [
            'required' => 'Inputan :attribute harus diisi.',
            'max' => 'Inputan :attribute maksimal :max karakter.',
            'min' => 'Inputan :attribute minimal :min karakter.',
        ]);

        // Insert Data
        Category::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect('/category')->with('success', 'Berhasil Tambah Category!');
    }

    public function show(string $id)
    {
        $category = Category::with('products')->findOrFail($id);

        return view('category.detail', ['category' => $category]);
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('category.edit', ['category' => $category]);
    }

    public function update($id, Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => ['required', 'max:255', 'min:5'],
            'description' => ['required'],
        ], [
            'required' => 'Inputan :attribute harus diisi.',
            'max' => 'Inputan :attribute maksimal :max karakter.',
            'min' => 'Inputan :attribute minimal :min karakter.',
        ]);

        // Update Data
        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect('/category')->with('success', 'Berhasil Update Category!');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect('/category')->with(
                'error',
                'Category tidak dapat dihapus karena masih memiliki Product!'
            );
        }

        $category->delete();

        return redirect('/category')->with(
            'success',
            'Berhasil Delete Category!'
        );
    }
}
