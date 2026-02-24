<?php

return [
    'merchant' => [
        'name' => '默认单商户',
        'contact_phone' => '13800000000',
    ],
    'wechat' => [
        'mini_app_id' => env('MALL_WECHAT_MINI_APP_ID', ''),
        'mini_secret' => env('MALL_WECHAT_MINI_SECRET', ''),
    ],
];
