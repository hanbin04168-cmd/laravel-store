<?php

use App\Http\Controllers\PluginController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/plugins')->group(function (): void {
    Route::get('/', [PluginController::class, 'index']);
    Route::post('/discover', [PluginController::class, 'discover']);
    Route::post('/{slug}/enable', [PluginController::class, 'enable']);
    Route::post('/{slug}/disable', [PluginController::class, 'disable']);
});
