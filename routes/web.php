<?php

use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

Route::redirect('/', '/login');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/products', [AdminController::class, 'index'])
        ->name('admin.products');

    Route::post('/admin/products', [AdminController::class, 'store'])
        ->name('admin.products.store');

    Route::get('/admin/products/{product}/edit', [AdminController::class, 'edit'])
        ->name('admin.products.edit');

    Route::put('/admin/products/{product}', [AdminController::class, 'update'])
        ->name('admin.products.update');

    Route::delete('/admin/products/{id}', [AdminController::class, 'destroy'])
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

    Route::post('/checkout', [CheckoutController::class, 'checkout'])
        ->name('checkout.process');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show');
});

// Midtrans Notification / Webhook
Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])
    ->name('midtrans.notification');

require __DIR__ . '/auth.php';
