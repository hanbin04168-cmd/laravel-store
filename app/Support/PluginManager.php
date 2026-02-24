<?php

namespace App\Support;

use App\Contracts\PluginInterface;
use App\Models\Plugin;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Contracts\Container\Container;

class PluginManager
{
    public function __construct(
        private readonly PluginManifestLoader $manifestLoader,
        private readonly CacheRepository $cache,
        private readonly Container $container,
        private readonly string $cacheKey,
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function discover(bool $refresh = false): array
    {
        if ($refresh) {
            $this->cache->forget($this->cacheKey);
        }

        $manifests = $this->cache->rememberForever($this->cacheKey, fn (): array => $this->manifestLoader->load());

        foreach ($manifests as $manifest) {
            Plugin::updateOrCreate(
                ['slug' => $manifest['slug']],
                [
                    'name' => $manifest['name'],
                    'version' => $manifest['version'],
                    'description' => $manifest['description'],
                    'provider' => $manifest['provider'],
                    'meta' => $manifest['meta'],
                ]
            );
        }

        return $manifests;
    }

    /**
     * @return array<int, Plugin>
     */
    public function enabledPlugins(): array
    {
        return Plugin::query()->where('is_enabled', true)->orderBy('id')->get()->all();
    }

    public function enable(string $slug): void
    {
        Plugin::query()->where('slug', $slug)->update(['is_enabled' => true]);
    }

    public function disable(string $slug): void
    {
        Plugin::query()->where('slug', $slug)->update(['is_enabled' => false]);
    }

    public function bootEnabledPlugins(): void
    {
        foreach ($this->enabledPlugins() as $plugin) {
            $providerClass = $plugin->provider;
            $provider = $this->container->make($providerClass);

            if (! $provider instanceof PluginInterface) {
                continue;
            }

            $provider->register();
            $provider->boot();
        }
    }
}
