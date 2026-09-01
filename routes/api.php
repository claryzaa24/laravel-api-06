<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('/product', [ProductController::class, 'index'])->name('product');

// Route::get('/product', [ProductController::class, 'index'])->name('product.index');
// Route::post('/product', [ProductController::class, 'store'])->name('product.store');
// Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');
// Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
// Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
// Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
// Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])->name('kategori.show');
// Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
// Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::middleware('jwt')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});

Route::middleware('jwt')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
});