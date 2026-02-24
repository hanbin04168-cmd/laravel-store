<?php

namespace Plugins\Mall\Src\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;

class ProductAdminController
{
    public function index(): JsonResponse
    {
        return response()->json([
            ['id' => 1, 'title' => '单商户示例商品A', 'price' => 19900, 'status' => 1],
            ['id' => 2, 'title' => '单商户示例商品B', 'price' => 29900, 'status' => 1],
        ]);
    }
}
