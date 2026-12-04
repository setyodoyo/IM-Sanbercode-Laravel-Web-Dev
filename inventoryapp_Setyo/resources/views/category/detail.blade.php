@extends('layouts.master')

@section('title')
    Halaman Detail Category
@endsection

@section('content')
<h1 class="text-primary">{{ $category->name }}</h1>
<p>{{ $category->description }}</p>

<hr>

<h4>Daftar Product</h4>

<p>Total Product: {{ $category->products->count() }}</p>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Image</th>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Stock</th>
                <th scope="col">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($category->products as $product)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>

                    <td>
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}" width="80">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $product->name }}</td>

                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <td>{{ $product->stock }}</td>

                    <td>
                        <a href="/product/{{ $product->id }}"
                            class="btn btn-info btn-sm">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Tidak ada product dalam category ini
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<a href="/category" class="btn btn-secondary btn-sm">
    Kembali
</a>
@endsection