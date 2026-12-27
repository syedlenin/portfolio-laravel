#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's assigned PORT
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Storage link & production caches
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations
php artisan migrate --force

# Start Apache in foreground
exec apache2-foreground
