<?php

namespace Plugins\Mall\Src\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;

class DashboardController
{
    public function index(): JsonResponse
    {
        return response()->json([
            'today_order_count' => 12,
            'today_sales_amount' => 368800,
            'pending_delivery_count' => 4,
        ]);
    }
}
