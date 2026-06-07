#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure an app key exists (Coolify usually injects APP_KEY via env)
if [ -z "${APP_KEY}" ] && ! grep -q "^APP_KEY=base64" .env 2>/dev/null; then
    php artisan key:generate --force || true
fi

# Re-create storage skeleton (handles the case where /storage is a fresh volume)
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views \
         storage/logs storage/app/public

if [ "${DB_CONNECTION:-mysql}" = "mysql" ]; then
    # Wait for the database to be reachable (best-effort, MySQL)
    echo "Veritabanı bekleniyor (${DB_HOST}:${DB_PORT:-3306})..."
    for i in $(seq 1 30); do
        if php -r "exit(@fsockopen(getenv('DB_HOST'), (int)(getenv('DB_PORT') ?: 3306)) ? 0 : 1);" 2>/dev/null; then
            echo "Veritabanı hazır."
            break
        fi
        sleep 2
    done
elif [ "${DB_CONNECTION}" = "sqlite" ]; then
    # Ensure the SQLite database file exists (persisted via the storage volume)
    DBFILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DBFILE")"
    [ -f "$DBFILE" ] || touch "$DBFILE"
fi

# Storage symlink
[ -L public/storage ] || php artisan storage:link || true

# Migrate (and optionally seed on first deploy)
php artisan migrate --force || true
if [ "${SEED_ON_DEPLOY:-false}" = "true" ]; then
    php artisan db:seed --force || true
fi

# Cache framework files for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Fix permissions for runtime-writable dirs
chown -R www-data:www-data storage bootstrap/cache || true

exec "$@"
