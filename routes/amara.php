<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/checkout/{product}', [OrderController::class, 'create'])->name('checkout');
Route::post('/checkout/{product}', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/cek-pesanan', [OrderController::class, 'check'])->name('check');
Route::post('/bayar/{transaction}', [OrderController::class, 'pay'])->name('pay');