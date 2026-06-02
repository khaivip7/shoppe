<?php

declare(strict_types=1);

use App\Http\Controllers\Nexs\Common\CategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')
    ->name('categories.')
    ->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/{id}', [CategoryController::class, 'show'])->name('show')
            ->whereNumber('id');
    });
