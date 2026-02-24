<?php

namespace Plugins\Mall\Providers;

use App\Contracts\PluginInterface;
use Illuminate\Support\Facades\Route;
use Plugins\Mall\Src\Services\MallService;

class MallPluginServiceProvider implements PluginInterface
{
    public function register(): void
    {
        app('config')->set('mall', require __DIR__.'/../config/mall.php');

        app()->singleton(MallService::class, fn (): MallService => new MallService());
    }

    public function boot(): void
    {
        Route::middleware('api')->group(function (): void {
            require __DIR__.'/../routes/api.php';
        });
    }
}
