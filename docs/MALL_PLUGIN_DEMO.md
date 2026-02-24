# Mall 插件演示（单商户微信小程序商城）

## A. 服务端

1. 发现并启用插件

```bash
php artisan plugin:discover --refresh
php artisan plugin:toggle mall enable
```

2. 启动 Laravel

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

3. 验证商城 API

```bash
curl -X GET http://127.0.0.1:8000/mall/products
curl -X POST http://127.0.0.1:8000/mall/cart/add -H 'Content-Type: application/json' -d '{"product_id":1,"quantity":2}'
curl -X POST http://127.0.0.1:8000/mall/order/create -H 'Content-Type: application/json' -d '{"items":[{"product_id":1,"quantity":1}],"address":"深圳市南山区"}'
```

## B. 后台管理端（Admin）

目录：`plugins/Mall/admin`

当前提供页面/API 对接骨架：

- Dashboard：`/admin/mall/dashboard`
- 商品列表：`/admin/mall/products`

可直接嵌入你的现有后台前端工程（Vue3/Vite）。

## C. 小程序端（uni-app）

目录：`plugins/Mall/miniapp-uniapp`

1. 使用 HBuilderX 打开 `miniapp-uniapp`。
2. 修改 `api/mall.js` 中 `BASE_URL` 为你的 Laravel API 地址。
3. 运行到微信开发者工具。
4. 首页将请求 `/mall/products` 并展示商品列表。
