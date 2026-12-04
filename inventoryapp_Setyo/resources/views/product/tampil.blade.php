@extends('layouts.master')

@section('title')
    Halaman Tampil Product
@endsection

@section('content')
@if (Auth::user()->role === 'admin')
    <a href="/product/create" class="btn btn-primary btn-sm mb-3">
        Tambah Product
    </a>
@endif

@session('success')
    <div class="alert alert-success">
        {{ $value }}
    </div>
@endsession

@session('error')
    <div class="alert alert-danger">
        {{ $value }}
    </div>
@endsession

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Image</th>
                <th scope="col">Name</th>
                <th scope="col">Category</th>
                <th scope="col">Price</th>
                <th scope="col">Stock</th>
                <th scope="col">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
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

                    <td>{{ $product->category->name ?? 'Tidak ada kategori' }}</td>

                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <td>{{ $product->stock }}</td>

                    <td>
                        <a href="/product/{{ $product->id }}" class="btn btn-info btn-sm">
                            Detail
                        </a>
                        
                        <a href="{{ route('transaction.create', $product->id) }}"
                            class="btn btn-success btn-sm">
                            Transaction
                        </a>
                        
                        @if (Auth::user()->role === 'admin')
                            <a href="/product/{{ $product->id }}/edit" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/product/{{ $product->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <input type="submit" value="Delete" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Tidak ada product
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection