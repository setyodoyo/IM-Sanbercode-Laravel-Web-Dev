<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'product'])
            ->latest()
            ->get();

        return view('transaction.tampil', [
            'transactions' => $transactions,
        ]);
    }

    public function create(string $id)
    {
        $product = Product::findOrFail($id);

        return view('transaction.tambah', [
            'product' => $product,
        ]);
    }

    public function store(Request $request, string $id)
    {
        $request->validate([
            'type' => 'required|in:in,out',
            'amount' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $id) {

            $product = Product::lockForUpdate()->findOrFail($id);

            $amount = (int) $request->input('amount');

            if ($request->input('type') === 'in') {
                $product->stock += $amount;
            } else {
                if ($amount > $product->stock) {
                    throw ValidationException::withMessages([
                        'amount' => 'Jumlah barang keluar melebihi stok yang tersedia.',
                    ]);
                }

                $product->stock -= $amount;
            }

            $product->save();

            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'type' => $request->input('type'),
                'amount' => $amount,
                'notes' => $request->input('notes'),
            ]);
        });

        return redirect('/product')->with(
            'success',
            'Transaction berhasil disimpan!'
        );
    }
}