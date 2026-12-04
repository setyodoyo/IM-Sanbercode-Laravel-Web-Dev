@extends('layouts.master')

@section('title')
    Halaman Detail Product
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">

            <div class="col-md-4 mb-3">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="img-fluid rounded">
                @else
                    <p>Tidak ada gambar</p>
                @endif
            </div>

            <div class="col-md-8">
                <h1 class="text-primary">{{ $product->name }}</h1>

                <p>{{ $product->description }}</p>

                <table class="table">
                    <tr>
                        <th>Category</th>
                        <td>{{ $product->category->name ?? 'Tidak ada kategori' }}</td>
                    </tr>
                    <tr>
                        <th>Price</th>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Stock</th>
                        <td>{{ $product->stock }}</td>
                    </tr>
                </table>

                <a href="/product" class="btn btn-secondary btn-sm">
                    Kembali
                </a>

                <a href="{{ route('transaction.create', $product->id) }}"
                    class="btn btn-success btn-sm">
                    Transaction
                </a>

                @if (Auth::user()->role === 'admin')
                    <a href="/product/{{ $product->id }}/edit"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection