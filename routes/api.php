<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::group([], function () {
    if (file_exists(__DIR__ . '/api/common.php')) {
        require __DIR__ . '/api/common.php';
    }
    if (file_exists(__DIR__ . '/api/mall_buyer.php')) {
        require __DIR__ . '/api/mall_buyer.php';
    }
    if (file_exists(__DIR__ . '/api/mall_seller.php')) {
        require __DIR__ . '/api/mall_seller.php';
    }
});
