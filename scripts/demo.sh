#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://127.0.0.1:8000}"

printf "[1/5] migrate\n"
php artisan migrate

printf "[2/5] discover plugins\n"
php artisan plugin:discover --refresh

printf "[3/5] enable demo plugin\n"
php artisan plugin:toggle demo enable

printf "[4/5] query plugin list API\n"
curl -fsS -X GET "${BASE_URL}/admin/plugins" | sed 's/.*/&\n/'

printf "[5/5] verify demo route\n"
curl -fsS -X GET "${BASE_URL}/plugin-demo"
printf "\nDone.\n"
