#!/bin/bash
# Memperbarui website di cPanel setelah kode baru di-push ke GitHub.
# Jalankan di Terminal cPanel: bash ~/pmii-parepare/deploy.sh
#
# Seluruh langkah ada di dalam fungsi main, jadi bash membaca skrip ini sampai habis sebelum
# menjalankannya. Setelah git pull, skrip menjalankan ulang dirinya sendiri dengan versi terbaru,
# sehingga perubahan pada skrip ini langsung berlaku dalam satu kali jalan.
set -e

APP=~/pmii-parepare
WEB=~/public_html

main() {
  cd "$APP"

  if [ "${1:-}" != "--sesudah-pull" ]; then
    echo "1/6 Menarik kode terbaru dari GitHub..."
    git pull origin main
    exec bash "$APP/deploy.sh" --sesudah-pull
  fi

  echo "2/6 Memasang dependensi..."
  php -d memory_limit=-1 ~/composer.phar install --no-dev --optimize-autoloader --no-interaction

  echo "3/6 Menjalankan migrasi database..."
  php artisan migrate --force

  echo "4/6 Menyalin CSS, JS, font, dan ikon ke public_html..."
  cp -r public/css public/js public/fonts public/ikon public/favicon.ico "$WEB"/

  echo "5/6 Memasang aturan cache browser di public_html/.htaccess..."
  pasang_cache

  echo "6/6 Memperbarui cache Laravel..."
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache

  echo "Selesai. Website sudah diperbarui."
}

# Mengganti blok "cache-pmii" di .htaccess public_html dengan versi terbaru dari deploy/cache.htaccess.
# Baris lain di file itu (misalnya pengaturan versi PHP dari cPanel) tidak diubah.
pasang_cache() {
  local ht="$WEB/.htaccess" sumber="$APP/deploy/cache.htaccess"
  [ -f "$sumber" ] || { echo "   Lewati: $sumber tidak ada."; return; }
  [ -f "$ht" ] || touch "$ht"
  cp "$ht" "$ht.sebelum-deploy"
  awk '/^# BEGIN cache-pmii/{lewat=1} !lewat{print} /^# END cache-pmii/{lewat=0}' "$ht" > "$ht.baru"
  { cat "$sumber"; echo; cat "$ht.baru"; } > "$ht"
  rm -f "$ht.baru"
  echo "   Cadangan .htaccess sebelumnya: $ht.sebelum-deploy"
}

main "$@"
exit
