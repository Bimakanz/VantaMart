<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Auth (Aliased for convenience)
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// User Routes (Pembeli)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $products = \App\Models\Vanmart::all();
        return view('dashboard', compact('products'));
    })->name('dashboard');
    
    Route::get('/products/{id}', [\App\Http\Controllers\BuyerController::class, 'show'])->name('buyer.products.show');
    Route::post('/checkout', [\App\Http\Controllers\BuyerController::class, 'checkout'])->name('buyer.checkout');

    Route::get('/history', [\App\Http\Controllers\BuyerController::class, 'history'])->name('history');
    Route::get('/history/{id}', [\App\Http\Controllers\BuyerController::class, 'showTransaction'])->name('history.show');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    
    Route::patch('/profile', [\App\Http\Controllers\BuyerController::class, 'updateProfile'])->name('profile.update');
});

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{id}', [AdminController::class, 'showProduct'])->name('admin.products.show');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::put('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.updateStatus');
});
