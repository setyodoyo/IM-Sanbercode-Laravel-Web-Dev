<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;

// Route Guest
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'storeRegister'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.authenticate');
});

// Route Admin dan Staff
Route::middleware(['auth', 'staff'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Route khusus Admin
    Route::middleware('admin')->group(function () {

        Route::resource('category', CategoryController::class);

        Route::resource('product', ProductController::class)
            ->except(['index', 'show']);
    });

    // Product untuk Admin dan Staff
    Route::resource('product', ProductController::class)
        ->only(['index', 'show']);

    // Route Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Route Transaction
    Route::get('/transaction', [TransactionController::class, 'index'])
        ->name('transaction.index');

    Route::get('/product/{id}/transaction', [TransactionController::class, 'create'])
        ->name('transaction.create');

    Route::post('/product/{id}/transaction', [TransactionController::class, 'store'])
        ->name('transaction.store');
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');