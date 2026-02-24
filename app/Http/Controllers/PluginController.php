<?php

namespace App\Http\Controllers;

use App\Models\Plugin;
use App\Support\PluginManager;
use Illuminate\Http\JsonResponse;

class PluginController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Plugin::query()->orderBy('id')->get());
    }

    public function discover(PluginManager $pluginManager): JsonResponse
    {
        $manifests = $pluginManager->discover(true);

        return response()->json([
            'message' => 'Plugins discovered.',
            'count' => count($manifests),
        ]);
    }

    public function enable(string $slug, PluginManager $pluginManager): JsonResponse
    {
        $pluginManager->enable($slug);

        return response()->json(['message' => "Plugin {$slug} enabled."]);
    }

    public function disable(string $slug, PluginManager $pluginManager): JsonResponse
    {
        $pluginManager->disable($slug);

        return response()->json(['message' => "Plugin {$slug} disabled."]);
    }
}
