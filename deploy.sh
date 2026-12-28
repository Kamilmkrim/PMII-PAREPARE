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
  # Cache konfigurasi lama dibuang dulu supaya migrasi membaca config terbaru (misalnya config/alamat.php).
  php artisan config:clear
  php artisan migrate --force

  echo "4/6 Menyalin CSS, JS, font, ikon, dan pustaka (vendor) ke public_html..."
  cp -r public/css public/js public/fonts public/ikon public/vendor public/favicon.ico "$WEB"/

  echo "5/6 Memasang aturan cache browser di public_html/.htaccess..."
  pasang_cache

  pasang_alamat_admin
  pakai_www
  pakai_produksi

  echo "6/6 Memperbarui cache Laravel..."
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache

  echo "Selesai. Website sudah diperbarui."
  local url
  url=$(grep -E '^APP_URL=' .env | head -1 | cut -d= -f2- | tr -d '"' | sed 's#/*$##')
  echo "Alamat panel admin (simpan, jangan disebarkan): $url/$(grep -E '^ALAMAT_ADMIN=' .env | cut -d= -f2-)"
  echo "Halaman masuk tetap: $url/login"
}

# Alamat utama memakai www: APP_URL tanpa www diganti, supaya tautan yang dibuat Laravel memakai www.
# Pengalihan pengunjungnya ada di blok cache-pmii pada .htaccess.
pakai_www() {
  if grep -qE '^APP_URL="?https?://pmiiparepare\.id/?"?$' .env; then
    sed -i -E 's#^APP_URL=.*#APP_URL=https://www.pmiiparepare.id#' .env
    echo "   APP_URL diganti ke https://www.pmiiparepare.id"
  fi
}

# Nilai .env yang wajib di server: mode produksi, halaman error tanpa detail kode (APP_DEBUG=false),
# dan cookie login hanya lewat HTTPS. .env.example berisi nilai untuk komputer sendiri, jadi .env server
# yang disalin dari situ dibetulkan di sini setiap deploy.
pakai_produksi() {
  atur_env APP_ENV production
  atur_env APP_DEBUG false
  atur_env SESSION_SECURE_COOKIE true
}

atur_env() {
  local kunci=$1 nilai=$2
  if grep -qE "^${kunci}=\"?${nilai}\"?$" .env; then
    return
  fi
  if grep -qE "^${kunci}=" .env; then
    sed -i -E "s#^${kunci}=.*#${kunci}=${nilai}#" .env
  else
    printf '\n%s=%s\n' "$kunci" "$nilai" >> .env
  fi
  echo "   .env: ${kunci}=${nilai}"
}

# Alamat panel admin berupa kode acak 14 karakter di .env (ALAMAT_ADMIN). Dibuat sekali saja:
# bila sudah ada, nilainya tidak diubah supaya alamat admin tetap sama.
pasang_alamat_admin() {
  if grep -qE '^ALAMAT_ADMIN=.+' .env; then
    return
  fi
  local kode
  kode=$(tr -dc 'A-Za-z0-9' < /dev/urandom | head -c 14)
  sed -i '/^ALAMAT_ADMIN=/d' .env
  printf '\nALAMAT_ADMIN=%s\n' "$kode" >> .env
  echo "   Alamat admin baru dibuat di .env (ALAMAT_ADMIN)."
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
