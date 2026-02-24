# 项目演示（Laravel 12 + PostgreSQL 插件系统）

本文档用于**本地快速演示**当前 FastAdmin 风格插件系统流程：

1. 创建插件表
2. 发现插件并入库
3. 启用插件
4. 通过 API 查看状态
5. 访问插件路由确认已加载

---

## 0. 前置条件

- PHP 8.2+
- Composer 2.x
- PostgreSQL 14+
- 已完成 Laravel 12 应用初始化（当前仓库为插件系统骨架，需放入 Laravel 应用中运行）

## 1. 数据库准备

```sql
CREATE DATABASE laravel_store;
```

并在 `.env` 中配置：

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_store
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

## 2. 安装依赖与自动加载

```bash
composer install
composer dump-autoload
```

## 3. 迁移与插件发现

```bash
php artisan migrate
php artisan plugin:discover --refresh
php artisan plugin:toggle demo enable
```

### 预期结果

- `plugins` 表中会出现 `demo` 插件记录
- `is_enabled = true`

## 4. 启动服务并请求 API

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

新开终端执行：

```bash
curl -X GET http://127.0.0.1:8000/admin/plugins
curl -X POST http://127.0.0.1:8000/admin/plugins/discover
curl -X POST http://127.0.0.1:8000/admin/plugins/demo/enable
curl -X POST http://127.0.0.1:8000/admin/plugins/demo/disable
```

## 5. 验证 Demo 插件路由

启用 demo 后访问：

```bash
curl -X GET http://127.0.0.1:8000/plugin-demo
```

返回：

```text
Demo plugin route loaded.
```

---

## 故障排查

1. **报错找不到 `Plugins\\Demo\\...` 类**
   - 确认 `composer.json` 已配置 `"Plugins\\": "plugins/"`
   - 重新执行 `composer dump-autoload`

2. **插件没加载路由**
   - 确认 `plugins` 表对应记录 `is_enabled=true`
   - 确认应用已注册 `App\\Providers\\PluginServiceProvider`

3. **PostgreSQL JSON 字段报错**
   - 确认使用 PostgreSQL，并保留迁移中的 `jsonb` 字段类型
