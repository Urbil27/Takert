#!/bin/sh
set -e

if [ -z "${APP_KEY:-}" ] && ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    echo "APP_KEY is not set. Generate one as described in README.md." >&2
    exit 1
fi

until php -r 'new PDO("mysql:host=database;port=3306", "takert", "takert");' >/dev/null 2>&1; do
    sleep 2
done

if [ ! -e public/storage ] && [ ! -L public/storage ]; then
    php artisan storage:link
fi

php artisan migrate --force

exec "$@"
