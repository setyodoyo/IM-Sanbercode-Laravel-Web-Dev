@extends('layouts.master')

@section('title')
    Halaman Riwayat Transaction
@endsection

@section('content')
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Date</th>
                <th scope="col">Product</th>
                <th scope="col">Type</th>
                <th scope="col">Amount</th>
                <th scope="col">User</th>
                <th scope="col">Notes</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>

                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>

                    <td>{{ $transaction->product->name ?? 'Product terhapus' }}</td>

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

                    <td>
                        @if ($transaction->type === 'in')
                            <span class="text-success">
                                +{{ $transaction->amount }}
                            </span>
                        @else
                            <span class="text-danger">
                                -{{ $transaction->amount }}
                            </span>
                        @endif
                    </td>

                    <td>{{ $transaction->user->name ?? 'User terhapus' }}</td>

                    <td>{{ $transaction->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada transaction
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<a href="/product" class="btn btn-secondary btn-sm">
    Kembali ke Product
</a>
@endsection