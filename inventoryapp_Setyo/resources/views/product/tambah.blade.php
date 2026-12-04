@extends('layouts.master')

@section('title')
    Halaman Tambah Product
@endsection

@section('content')

<form action="/product" method="POST" enctype="multipart/form-data">
    @csrf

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
            value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Product Description</label>
        <textarea class="form-control" name="description" cols="30" rows="5">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select">
            <option value="">-- Pilih Category --</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Product Price</label>
        <input type="number" name="price" class="form-control"
            value="{{ old('price') }}" min="0">
    </div>

    <div class="mb-3">
        <label class="form-label">Product Stock</label>
        <input type="number" name="stock" class="form-control"
            value="{{ old('stock') }}" min="0">
    </div>

    <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control"
            accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="/product" class="btn btn-secondary">Kembali</a>
</form>

@endsection
