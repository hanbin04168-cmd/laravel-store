<?php

namespace Plugins\Mall\Src\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController
{
    public function add(Request $request): JsonResponse
    {
        return response()->json([
            'message' => '已加入购物车',
            'payload' => $request->only(['product_id', 'quantity']),
        ]);
    }
}
