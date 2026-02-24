<?php

namespace App\Console\Commands;

use App\Support\PluginManager;
use Illuminate\Console\Command;

class PluginDiscoverCommand extends Command
{
    protected $signature = 'plugin:discover {--refresh : Rebuild plugin cache before discovering}';

    protected $description = 'Scan plugins directory and sync plugin metadata into database';

    public function handle(PluginManager $pluginManager): int
    {
        $manifests = $pluginManager->discover((bool) $this->option('refresh'));

        $this->info(sprintf('Discovered %d plugin(s).', count($manifests)));

        return self::SUCCESS;
    }
}
