<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;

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
        
    Route::get('/customer', [ProductController::class, 'customerIndex'])
        ->name('customer.products');

    Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])
        ->name('cart.add');
});

require __DIR__.'/auth.php';