@extends('layouts.master')

@section('title')
    Halaman Edit Product
@endsection

@section('content')

<form action="/product/{{ $product->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control"
            value="{{ old('name', $product->name) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Product Description</label>
        <textarea class="form-control" name="description" cols="30" rows="5">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select">
            <option value="">-- Pilih Category --</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Product Price</label>
        <input type="number" name="price" class="form-control"
            value="{{ old('price', $product->price) }}" min="0">
    </div>

    <div class="mb-3">
        <label class="form-label">Product Stock</label>
        <input type="number" class="form-control"
            value="{{ $product->stock }}" readonly>

        <small class="text-muted">
            Perubahan stok hanya dapat dilakukan melalui Transaction In dan Out.
        </small>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Image</label>

        <div>
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    width="150" class="rounded mb-2">
            @else
                <p>Tidak ada gambar</p>
            @endif
        </div>

        <label class="form-label">New Image</label>
        <input type="file" name="image" class="form-control"
            accept="image/*">

        <small class="text-muted">
            Kosongkan jika tidak ingin mengganti gambar.
        </small>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="/product" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('transaction.create', $product->id) }}"
        class="btn btn-success">
        Transaction
    </a>
</form>

@endsection
