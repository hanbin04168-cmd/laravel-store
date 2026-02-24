<?php

namespace Plugins\Mall\Src\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Plugins\Mall\Src\Services\MallService;

class ProductController
{
    public function index(MallService $mallService): JsonResponse
    {
        return response()->json([
            'merchant' => $mallService->merchant(),
            'products' => $mallService->products(),
        ]);
    }
}
