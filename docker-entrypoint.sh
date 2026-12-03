#!/bin/sh
set -e

until php -r 'new PDO("mysql:host=database;port=3306", "takert", "takert");' >/dev/null 2>&1; do
    sleep 2
done

if [ ! -e public/storage ] && [ ! -L public/storage ]; then
    php artisan storage:link
fi

php artisan migrate --force

exec "$@"
