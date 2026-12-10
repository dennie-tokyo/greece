#!/bin/sh
set -eu
cd /var/www/html
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [ ! -f .env ]; then
    cp .env.example .env
fi
composer install --no-interaction --prefer-dist
if ! grep -q '^APP_KEY=base64:.' .env; then
    php artisan key:generate --force
fi
php artisan config:clear
php artisan view:clear
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
