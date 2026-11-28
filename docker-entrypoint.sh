#!/bin/sh
set -e

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    TARGET_DB="${DB_DATABASE:-/tmp/database.sqlite}"
    mkdir -p "$(dirname "$TARGET_DB")"
    if [ ! -f "$TARGET_DB" ] && [ -f "/var/www/html/database/seed.sqlite" ]; then
        cp /var/www/html/database/seed.sqlite "$TARGET_DB"
        chmod 666 "$TARGET_DB"
    fi
fi

exec apache2-foreground
