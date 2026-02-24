<?php

namespace App\Contracts;

interface PluginInterface
{
    public function register(): void;

    public function boot(): void;
}
