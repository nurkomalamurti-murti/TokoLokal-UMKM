<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PelangganAreaController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Halaman Toko Publik & Katalog
Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/produk', [StoreController::class, 'produkIndex'])->name('produk.index');
Route::get('/produk/{slug}', [StoreController::class, 'produkShow'])->name('produk.show');

// Keranjang Belanja (Session)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{produk}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{produk}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Pelanggan Terautentikasi
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan-saya', [PelangganAreaController::class, 'pesananIndex'])->name('pelanggan.pesanan.index');
    Route::get('/pesanan-saya/{pesanan}', [PelangganAreaController::class, 'pesananShow'])->name('pelanggan.pesanan.show');
    Route::get('/profil', [PelangganAreaController::class, 'profilEdit'])->name('pelanggan.profil');
    Route::put('/profil', [PelangganAreaController::class, 'profilUpdate'])->name('pelanggan.profil.update');
});

// Dashboard & Manajemen Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('kategori', AdminKategoriController::class);
        Route::resource('produk', AdminProdukController::class);

        Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('/pelanggan/{pelanggan}', [AdminPelangganController::class, 'show'])->name('pelanggan.show');

        Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
    });
