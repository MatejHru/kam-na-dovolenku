#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    key_file=/var/lib/travel/app.key
    if [ ! -s "$key_file" ]; then
        (umask 077; php artisan key:generate --show > "$key_file")
    fi
    export APP_KEY="$(cat "$key_file")"
fi

touch "$DB_DATABASE"
php artisan migrate --force
if [ ! -f /var/lib/travel/seeded ]; then
    php artisan db:seed --force
    touch /var/lib/travel/seeded
fi

exec php artisan serve --host=0.0.0.0 --port=8000
