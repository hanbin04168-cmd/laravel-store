<?php

namespace Plugins\Demo\Providers;

use App\Contracts\PluginInterface;
use Illuminate\Support\Facades\Route;

class DemoPluginServiceProvider implements PluginInterface
{
    public function register(): void
    {
        // Register bindings for the plugin here.
    }

    public function boot(): void
    {
        Route::middleware('web')->group(function (): void {
            require __DIR__.'/../routes/web.php';
        });
    }
}
