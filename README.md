# Laravel 12 + PostgreSQL 插件系统（FastAdmin 风格）

该仓库提供一个可集成到 **Laravel 12.x** 的插件系统骨架，核心特性：

- 插件目录扫描（`plugins/*/plugin.json`）
- 插件元数据入库（PostgreSQL `jsonb`）
- 插件启用/禁用管理
- 插件 Service Provider 生命周期（`register` / `boot`）
- 后台 API 与 Artisan 命令
- 单商户微信小程序商城插件（服务端 + Admin + uni-app）

## 项目结构

- `app/Support/PluginManifestLoader.php`：插件 Manifest 扫描器
- `app/Support/PluginManager.php`：插件发现/入库/启停/运行时启动
- `app/Providers/PluginServiceProvider.php`：插件系统服务注册入口
- `plugins/Demo/*`：基础 Demo 插件
- `plugins/Mall/*`：单商户商城插件（本次新增）

## 1. PostgreSQL 配置

在 `.env` 中使用 PostgreSQL：

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_store
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

## 2. 自动加载与 Provider

`composer.json` 中已包含：

```json
"autoload": {
  "psr-4": {
    "App\\": "app/",
    "Plugins\\": "plugins/"
  }
}
```

并确保应用注册：

- `App\Providers\PluginServiceProvider::class`

## 3. 启用商城插件

```bash
php artisan migrate
php artisan plugin:discover --refresh
php artisan plugin:toggle mall enable
```

## 4. 商城插件接口

### 小程序端（uni-app 对接）
- `GET /mall/products`
- `POST /mall/cart/add`
- `POST /mall/order/create`

### 后台管理端
- `GET /admin/mall/dashboard`
- `GET /admin/mall/products`

## 5. 三端目录说明

- 服务端：`plugins/Mall/src`、`plugins/Mall/routes/api.php`
- 后台管理端：`plugins/Mall/admin`
- 小程序端（uni-app）：`plugins/Mall/miniapp-uniapp`

## 6. 项目演示

- 通用插件系统演示：`docs/PROJECT_DEMO.md`
- 商城插件演示建议：
  1) 启用 `mall` 插件
  2) 访问 `/mall/products` 验证商品接口
  3) 在 uni-app 中将 `BASE_URL` 指向 Laravel 服务地址后运行微信小程序
