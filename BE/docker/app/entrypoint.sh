#!/bin/sh
set -eu

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

mkdir -p \
    bootstrap/cache \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs

chmod -R ug+rwX storage bootstrap/cache

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force --ansi
fi

export PGPASSWORD="${DB_PASSWORD:-}"

echo "Waiting for PostgreSQL at ${DB_HOST:-database}:${DB_PORT:-5432}..."
until pg_isready \
    -h "${DB_HOST:-database}" \
    -p "${DB_PORT:-5432}" \
    -U "${DB_USERNAME:-inspection_user}" \
    -d "${DB_DATABASE:-inspection_db}" >/dev/null 2>&1; do
    sleep 2
done

unset PGPASSWORD

php artisan migrate --force --ansi

exec "$@"
