#!/bin/sh
set -e

php artisan migrate --force
php artisan db:seed --class=PaketLayananSeeder --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

php-fpm -D
exec nginx -g 'daemon off;'
