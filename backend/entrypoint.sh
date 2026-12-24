#!/bin/sh
set -eu
if [ -z "${APP_KEY:-}" ]; then
    if [ "${APP_ENV:-production}" != local ]; then
        echo "Atur APP_KEY di layanan backend." >&2
        exit 1
    fi
    mkdir -p /var/nusatrend
    if [ ! -s /var/nusatrend/key ]; then
        (umask 077; php -r 'echo "base64:".base64_encode(random_bytes(32));' > /var/nusatrend/key)
    fi
    export APP_KEY="$(cat /var/nusatrend/key)"
fi
if [ "$1" = apache2-foreground ]; then
    php artisan migrate --force
    if [ "${TREND_MODE:-live}" = demo ]; then
        php artisan trends:refresh
    else
        php artisan trends:refresh || echo "Pembaruan awal gagal. Periksa koneksi ke sumber tren." >&2
    fi
    chown -R www-data:www-data storage bootstrap/cache
fi
exec docker-php-entrypoint "$@"
