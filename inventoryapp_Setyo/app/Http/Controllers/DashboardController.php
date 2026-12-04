<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();

        $totalProducts = Product::count();

        $totalStock = Product::sum('stock');

        $totalValue = Product::selectRaw('SUM(price * stock) as total')
            ->value('total') ?? 0;

        $totalIn = Transaction::where('type', 'in')
            ->sum('amount');

        $totalOut = Transaction::where('type', 'out')
            ->sum('amount');

        $outOfStock = Product::where('stock', 0)
            ->count();

        $recentTransactions = Transaction::with(['user', 'product'])
            ->latest()
            ->limit(5)
            ->get();

        return view('home', compact(
            'totalCategories',
            'totalProducts',
            'totalStock',
            'totalValue',
            'totalIn',
            'totalOut',
            'outOfStock',
            'recentTransactions'
        ));
    }
}