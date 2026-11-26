<?php

use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;

Route::redirect('/', '/login');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/products/create', [ProductController::class, 'create'])
        ->name('admin.products.create');

    Route::post('/admin/products', [ProductController::class, 'store'])
        ->name('admin.products.store');

    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('admin.products.edit');

    Route::put('/admin/products/{product}', [ProductController::class, 'update'])
        ->name('admin.products.update');

    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])
        ->name('admin.products.destroy');
});

Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products');

    Route::get('/about', [AboutController::class, 'index'])
        ->name('about');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart');
    Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])
        ->name('cart.add');
    Route::patch('/cart/{id}/quantity', [CartController::class, 'patch'])->name('cart.quantity');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.remove');
});

require __DIR__ . '/auth.php';
