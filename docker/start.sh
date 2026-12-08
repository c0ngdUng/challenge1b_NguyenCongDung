#!/bin/sh
set -eu
# Enforce the PHP-compatible MPM at runtime as well as at image build time.
a2dismod mpm_event mpm_worker
a2enmod mpm_prefork
port="${PORT:-8080}"
printf 'Listen %s\n' "$port" > /etc/apache2/ports.conf
sed -i -E "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf
mkdir -p "${UPLOAD_ROOT:-/var/www/html/storage/app/private}"
mkdir -p storage/framework/views storage/framework/sessions storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data "${UPLOAD_ROOT:-/var/www/html/storage/app/private}" storage bootstrap/cache
php artisan config:clear
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
apache2ctl -t -D FOREGROUND
exec apache2ctl -D FOREGROUND
