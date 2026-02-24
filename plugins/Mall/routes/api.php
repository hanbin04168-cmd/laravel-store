<?php

use Illuminate\Support\Facades\Route;
use Plugins\Mall\Src\Http\Controllers\Admin\DashboardController;
use Plugins\Mall\Src\Http\Controllers\Admin\ProductAdminController;
use Plugins\Mall\Src\Http\Controllers\Api\CartController;
use Plugins\Mall\Src\Http\Controllers\Api\OrderController;
use Plugins\Mall\Src\Http\Controllers\Api\ProductController;

Route::prefix('mall')->group(function (): void {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::post('/order/create', [OrderController::class, 'create']);
});

Route::prefix('admin/mall')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/products', [ProductAdminController::class, 'index']);
});
