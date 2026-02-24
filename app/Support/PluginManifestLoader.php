<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;

class PluginManifestLoader
{
    public function __construct(
        private readonly Filesystem $files,
        private readonly string $pluginPath,
        private readonly string $manifestFile,
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function load(): array
    {
        if (! $this->files->isDirectory($this->pluginPath)) {
            return [];
        }

        $manifests = [];

        foreach ($this->files->directories($this->pluginPath) as $directory) {
            $manifestPath = $directory.DIRECTORY_SEPARATOR.$this->manifestFile;

            if (! $this->files->exists($manifestPath)) {
                continue;
            }

            $manifest = json_decode($this->files->get($manifestPath), true);

            if (! is_array($manifest) || ! isset($manifest['slug'], $manifest['provider'], $manifest['version'])) {
                continue;
            }

            $manifest['path'] = $directory;
            $manifest['name'] ??= ucfirst((string) $manifest['slug']);
            $manifest['description'] ??= null;
            $manifest['meta'] ??= [];

            $manifests[] = $manifest;
        }

        return $manifests;
    }
}
