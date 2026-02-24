<?php

namespace App\Console\Commands;

use App\Support\PluginManager;
use Illuminate\Console\Command;

class PluginToggleCommand extends Command
{
    protected $signature = 'plugin:toggle {slug} {state : enable|disable}';

    protected $description = 'Enable or disable a plugin by slug';

    public function handle(PluginManager $pluginManager): int
    {
        $slug = (string) $this->argument('slug');
        $state = strtolower((string) $this->argument('state'));

        if ($state === 'enable') {
            $pluginManager->enable($slug);
            $this->info("Plugin [{$slug}] enabled.");

            return self::SUCCESS;
        }

        if ($state === 'disable') {
            $pluginManager->disable($slug);
            $this->info("Plugin [{$slug}] disabled.");

            return self::SUCCESS;
        }

        $this->error('State must be enable or disable.');

        return self::FAILURE;
    }
}
