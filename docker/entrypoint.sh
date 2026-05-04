#!/bin/sh
set -e

until nc -z $DB_HOST $DB_PORT; do sleep 1; done

if [ "$APP_ENV" = "production" ]; then
    php artisan migrate --force
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
else
    php artisan migrate
fi

php artisan storage:link --force || true

exec "$@"
