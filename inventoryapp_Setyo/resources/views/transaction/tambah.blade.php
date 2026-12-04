@extends('layouts.master')

@section('title')
    Halaman Tambah Transaction
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <h4>Informasi Product</h4>

        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}" width="150"
                class="rounded mb-3">
        @endif

        <table class="table">
            <tr>
                <th>Product Name</th>
                <td>{{ $product->name }}</td>
            </tr>
            <tr>
                <th>Current Stock</th>
                <td>{{ $product->stock }}</td>
            </tr>
        </table>

        <hr>

        <h4>Form Transaction</h4>

        <form action="{{ route('transaction.store', $product->id) }}"
            method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Transaction Type</label>
                <select name="type" class="form-select">
                    <option value="">-- Pilih Transaction --</option>

                    <option value="in"
                        {{ old('type') === 'in' ? 'selected' : '' }}>
                        Transaction In - Barang Masuk
                    </option>

                    <option value="out"
                        {{ old('type') === 'out' ? 'selected' : '' }}>
                        Transaction Out - Barang Keluar
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" name="amount"
                    class="form-control"
                    value="{{ old('amount') }}" min="1">
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control"
                    rows="4">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Transaction
            </button>

            <a href="/product" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection