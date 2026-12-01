#!/bin/sh
set -e

cd /var/www

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ ! -f database/database.sqlite ]; then
    : > database/database.sqlite
fi

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

php artisan migrate --seed --force --no-interaction

if [ ! -d node_modules ]; then
    npm ci --no-audit --no-fund
fi

if [ "${BUILD_ASSETS:-1}" = "1" ]; then
    npm run build
fi

exec "$@"
