<?php

declare(strict_types=1);

use App\Http\Controllers\Nexs\NexsMall\Buyer\ProductController;
use App\Http\Controllers\Nexs\NexsMall\Buyer\CartController;
use App\Http\Controllers\Nexs\NexsMall\Buyer\OrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('products')
    ->name('products.')
    ->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/{id}', [ProductController::class, 'show'])->name('show')
            ->whereNumber('id');
    });

Route::prefix('cart')
    ->name('cart.')
    ->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/', [CartController::class, 'store'])->name('store');
        Route::post('/clear', [CartController::class, 'clear'])->name('clear');
        Route::post('/{id}/update', [CartController::class, 'update'])->name('update')
            ->whereNumber('id');
        Route::post('/{id}/delete', [CartController::class, 'destroy'])->name('destroy')
            ->whereNumber('id');
    });

Route::prefix('orders')
    ->name('orders.')
    ->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderController::class, 'show'])->name('show')
            ->whereNumber('id');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::post('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel')
            ->whereNumber('id');
    });
