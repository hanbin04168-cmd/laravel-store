# Mall 插件后台管理端（Admin）

技术建议：Vue3 + Vite + Element Plus（可接入现有 Laravel Admin 后台）。

## 页面规划

- `/mall/dashboard`：经营看板（订单、销售额、待发货）
- `/mall/products`：商品管理
- `/mall/orders`：订单管理
- `/mall/settings`：商城配置（单商户信息、微信参数）

## 对接接口

- `GET /admin/mall/dashboard`
- `GET /admin/mall/products`

可按需扩展新增/编辑/上下架接口。
