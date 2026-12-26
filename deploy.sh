#!/bin/bash
# Memperbarui website di cPanel setelah kode baru di-push ke GitHub.
# Jalankan di Terminal cPanel: bash ~/pmii-parepare/deploy.sh
set -e

APP=~/pmii-parepare
WEB=~/public_html

cd "$APP"
echo "1/5 Menarik kode terbaru dari GitHub..."
git pull origin main

echo "2/5 Memasang dependensi..."
php -d memory_limit=-1 ~/composer.phar install --no-dev --optimize-autoloader --no-interaction

echo "3/5 Menjalankan migrasi database..."
php artisan migrate --force

echo "4/5 Menyalin CSS, JS, font, dan ikon ke public_html..."
cp -r public/css public/js public/fonts public/ikon public/favicon.ico "$WEB"/

echo "5/5 Memperbarui cache..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Selesai. Website sudah diperbarui."
