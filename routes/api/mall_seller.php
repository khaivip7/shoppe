<?php

declare(strict_types=1);

use App\Http\Controllers\Nexs\NexsMall\Seller\ShopController;
use App\Http\Controllers\Nexs\NexsMall\Seller\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('seller/shop')
    ->name('seller.shop.')
    ->group(function () {
        Route::get('/', [ShopController::class, 'show'])->name('show');
        Route::post('/', [ShopController::class, 'store'])->name('store');
        Route::post('/{id}/update', [ShopController::class, 'update'])->name('update')
            ->whereNumber('id');
    });

Route::prefix('seller/products')
    ->name('seller.products.')
    ->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/{id}', [ProductController::class, 'show'])->name('show')
            ->whereNumber('id');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::post('/{id}/update', [ProductController::class, 'update'])->name('update')
            ->whereNumber('id');
        Route::post('/{id}/delete', [ProductController::class, 'destroy'])->name('destroy')
            ->whereNumber('id');
    });

Route::prefix('seller/orders')
    ->name('seller.orders.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\Nexs\NexsMall\Seller\OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Nexs\NexsMall\Seller\OrderController::class, 'show'])->name('show')
            ->whereNumber('id');
        Route::post('/{id}/update', [\App\Http\Controllers\Nexs\NexsMall\Seller\OrderController::class, 'update'])->name('update')
            ->whereNumber('id');
    });
