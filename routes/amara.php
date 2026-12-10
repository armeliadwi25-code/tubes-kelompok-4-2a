<?php

use App\Http\Controllers\FisherOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PriceController;
use Illuminate\Support\Facades\Route;

Route::get('/checkout/{product}', [OrderController::class, 'create'])->name('checkout');
Route::post('/checkout/{product}', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/cek-pesanan', [OrderController::class, 'check'])->name('check');
Route::post('/bayar/{transaction}', [OrderController::class, 'pay'])->name('pay');

Route::middleware('auth')->prefix('nelayan')->group(function () {
    Route::patch('/pesanan/{transaction}', [FisherOrderController::class, 'advance'])->name('orders.advance');
    Route::get('/harga-tengkulak', [PriceController::class, 'index'])->name('prices');
});