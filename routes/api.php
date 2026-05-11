<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransactionController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Polling endpoint for Admin Realtime effect
Route::get('/admin/last-update', function () {
    return \App\Models\Transaction::max('updated_at');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
                'alamat' => $request->user()->alamat,
                'tiktok' => $request->user()->tiktok,
            ]
        ]);
    });
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/profile/update', [AuthController::class, 'updateProfile']);
    
    // Transactions
    Route::get('/history', [TransactionController::class, 'history']);
    Route::post('/checkout', [TransactionController::class, 'checkout']);
});
