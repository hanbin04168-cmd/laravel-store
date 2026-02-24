<?php

namespace Plugins\Mall\Src\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController
{
    public function create(Request $request): JsonResponse
    {
        return response()->json([
            'message' => '订单创建成功',
            'order_no' => 'M'.date('YmdHis'),
            'payload' => $request->only(['items', 'address', 'remark']),
        ]);
    }
}
