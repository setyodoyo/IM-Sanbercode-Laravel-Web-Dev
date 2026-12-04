@extends('layouts.master')

@section('title')
    Dashboard Inventory App
@endsection

@section('content')
<div class="alert alert-primary">
    <h4>Selamat Datang, {{ Auth::user()->name }}!</h4>
    Anda login sebagai
    <strong>
        {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Staff' }}
    </strong>
</div>

<div class="row">

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Total Category</h5>
                <h2>{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Total Product</h5>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Total Stock</h5>
                <h2>{{ $totalStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Total Inventory Value</h5>
                <h3>Rp {{ number_format($totalValue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Transaction In</h5>
                <h2 class="text-success">+{{ $totalIn }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Transaction Out</h5>
                <h2 class="text-danger">-{{ $totalOut }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Out of Stock</h5>
                <h2 class="text-danger">{{ $outOfStock }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-body">
        <h4>Recent Transactions</h4>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>User</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $transaction->product->name ?? '-' }}
                            </td>

                            <td>
                                @if ($transaction->type === 'in')
                                    <span class="badge bg-success">
                                        IN
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        OUT
                                    </span>
                                @endif
                            </td>

                            <td>{{ $transaction->amount }}</td>

                            <td>{{ $transaction->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada Transaction
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('transaction.index') }}"
            class="btn btn-primary btn-sm">
            Lihat Semua Transaction
        </a>
    </div>
</div>

<div class="mt-3">
    @if (Auth::user()->role === 'admin')
        <a href="/category" class="btn btn-primary">
            Kelola Category
        </a>
    @endif

    <a href="/product" class="btn btn-success">
        Lihat Product
    </a>

    <a href="/profile" class="btn btn-secondary">
        Profile
    </a>
</div>
@endsection