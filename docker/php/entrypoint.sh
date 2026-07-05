#!/bin/sh
set -e

php artisan storage:link --force

# Migrations may partially fail if DB was pre-populated via SQL dump; continue anyway
php artisan migrate --force || echo "[entrypoint] Some migrations already applied or skipped."

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php-fpm
