<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\ProdukController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Autentikasi API
    Route::post('/login', [AuthController::class, 'login']);

    // Publik: daftar & detail produk
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/{id}', [ProdukController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        // Khusus Admin: tambah, ubah, hapus produk
        Route::middleware('role:admin')->group(function () {
            Route::post('/produk', [ProdukController::class, 'store']);
            Route::put('/produk/{id}', [ProdukController::class, 'update']);
            Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);
        });

        // Khusus Pelanggan: checkout
        Route::middleware('role:pelanggan')->group(function () {
            Route::post('/checkout', [CheckoutController::class, 'store']);
        });
    });
});
