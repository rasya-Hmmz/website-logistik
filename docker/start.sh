#!/bin/sh
# Entrypoint container LogiTrans: siapkan SQLite, migrasi, seed demo sekali, lalu serve.
set -eu

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY kosong. Set dulu, misal: -e APP_KEY=\"\$(php artisan key:generate --show)\"" >&2
    exit 1
fi

mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

DB_FILE="${DB_DATABASE:-database/database.sqlite}"
[ -f "$DB_FILE" ] || touch "$DB_FILE"

php artisan migrate --force

# Seed contoh kiriman hanya saat tabel shipments masih kosong (aman dijalankan ulang).
if [ "${SEED_DEMO_DATA:-true}" = "true" ]; then
    rows=$(sqlite3 "$DB_FILE" "select count(*) from shipments;" 2>/dev/null || echo 0)
    if [ "$rows" = "0" ]; then
        php artisan db:seed --force
    fi
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
