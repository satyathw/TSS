<?php

use App\Http\Controllers\Customer\ProdukController;
use App\Http\Controllers\Customer\AuthController;
use App\Http\Controllers\Customer\KeranjangController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController;

use App\Http\Controllers\Penjual\AuthController as PenjualAuth;
use App\Http\Controllers\Penjual\DashboardController;
use App\Http\Controllers\Penjual\ProdukController as PenjualProduk;
use App\Http\Controllers\Penjual\OrderController as PenjualOrder;


// =======================
// ROUTE CUSTOMER
// =======================
Route::get('/', [ProdukController::class, 'index']);
Route::get('/produk/{id}', [ProdukController::class, 'detail']);

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/keranjang', [KeranjangController::class, 'index']);
Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'add']);

Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout/process', [CheckoutController::class, 'process']);

Route::get('/order', [OrderController::class, 'index']);
Route::get('/order/{id}', [OrderController::class, 'detail']);


// =======================
// ROUTE Penjual (PREFIX)
// =======================
Route::prefix('penjual')->group(function () {

    Route::get('/login', [PenjualAuth::class, 'loginForm']);
    Route::post('/login', [PenjualAuth::class, 'login']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/produk', [PenjualProduk::class, 'index']);
    Route::get('/produk/create', [PenjualProduk::class, 'create']);
    Route::post('/produk', [PenjualProduk::class, 'store']);

    Route::get('/order', [PenjualOrder::class, 'index']);
    Route::post('/order/status/{id}', [PenjualOrder::class, 'updateStatus']);

});




