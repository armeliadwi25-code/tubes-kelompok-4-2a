<?php

use App\Http\Controllers\BuyerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NearbyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Breeze mengarahkan user ke rute 'dashboard' setelah login.
// Di sini kita teruskan ke dashboard nelayan.
Route::get('/dashboard', function () {
    return redirect()->route('nelayan.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute Maya (beranda, login, produk) dan Amara (checkout, cek pesanan, pesanan masuk)
// ada di file sendiri agar tidak bentrok saat merge. File dimuat kalau sudah ada.
foreach (['maya', 'amara'] as $file) {
    if (file_exists(__DIR__ . "/{$file}.php")) {
        require __DIR__ . "/{$file}.php";
    }
}

// Rute Armelia untuk pembeli (tanpa login)
Route::get('/tangkapan-terdekat', [NearbyController::class, 'index'])->name('nearby');

Route::middleware(['auth', 'nelayan'])
    ->prefix('nelayan')
    ->name('nelayan.')
    ->group(function () {
        // Armelia: dashboard, pembeli, wilayah
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/pembeli', [BuyerController::class, 'index'])->name('buyers');
        Route::resource('wilayah', RegionController::class)
            ->parameters(['wilayah' => 'region'])
            ->except(['show']);
    });

//require __DIR__ . '/auth.php';