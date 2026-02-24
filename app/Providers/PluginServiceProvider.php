<?php

namespace App\Providers;

use App\Console\Commands\PluginDiscoverCommand;
use App\Console\Commands\PluginToggleCommand;
use App\Support\PluginManifestLoader;
use App\Support\PluginManager;
use Illuminate\Support\ServiceProvider;

class PluginServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PluginManifestLoader::class, function ($app): PluginManifestLoader {
            return new PluginManifestLoader(
                $app['files'],
                config('plugin.plugin_path'),
                config('plugin.manifest_file')
            );
        });

        $this->app->singleton(PluginManager::class, function ($app): PluginManager {
            return new PluginManager(
                $app->make(PluginManifestLoader::class),
                $app['cache']->store(),
                $app,
                config('plugin.cache_key')
            );
        });
    }

    public function boot(): void
    {
        $this->commands([
            PluginDiscoverCommand::class,
            PluginToggleCommand::class,
        ]);

        if (! $this->app->runningInConsole()) {
            $this->app->make(PluginManager::class)->bootEnabledPlugins();
        }
    }
}
