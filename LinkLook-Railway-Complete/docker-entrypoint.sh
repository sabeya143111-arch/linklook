#!/bin/sh
set -eu
PORT="${PORT:-8080}"
if ! echo "$PORT" | grep -Eq '^[0-9]+$'; then echo "Invalid PORT" >&2; exit 1; fi
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
mkdir -p "${DATA_DIR:-/var/www/html/data}"
chown -R www-data:www-data "${DATA_DIR:-/var/www/html/data}"
exec apache2-foreground
