<?php

use Illuminate\Support\Facades\Route;

Route::get('/plugin-demo', function (): string {
    return 'Demo plugin route loaded.';
});
