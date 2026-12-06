#!/bin/sh
set -eu

cd /var/www/html

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link || true
php artisan migrate --force
if [ -n "${ADMIN_PASSWORD:-}" ]; then
    php artisan db:seed --class=AdminUserSeeder --force
fi
php artisan config:cache
php artisan view:cache

exec apache2-foreground
