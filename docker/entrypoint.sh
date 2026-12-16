#!/bin/sh
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
  echo "ERROR: APP_KEY vacío. Genera uno con:"
  echo "  docker compose run --rm --no-deps --entrypoint php app artisan key:generate --show"
  echo "y pégalo en .env.docker"
  exit 1
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/app/public
chown -R www-data:www-data storage bootstrap/cache

# Enlace public/storage -> storage/app/public (PDF de facturas e imágenes de modelos)
rm -rf public/storage
php artisan storage:link --force >/dev/null 2>&1 || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  php artisan migrate --force
fi
if [ "${RUN_SEED:-false}" = "true" ]; then
  php artisan db:seed --force
fi

if [ "${APP_ENV}" = "production" ]; then
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
fi

exec "$@"
