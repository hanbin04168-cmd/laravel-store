<?php

namespace Plugins\Mall\Src\Services;

class MallService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function products(): array
    {
        return [
            ['id' => 1, 'title' => '单商户示例商品A', 'price' => 19900, 'stock' => 88],
            ['id' => 2, 'title' => '单商户示例商品B', 'price' => 29900, 'stock' => 56],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function merchant(): array
    {
        return config('mall.merchant', []);
    }
}
