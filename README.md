# Ceritabaru: Website Organisasi Mahasiswa (Laravel 12)

Versi Laravel dari artifact "Website Dummy Organisasi Mahasiswa".

## Menjalankan

```powershell
composer install
copy .env.example .env   # jika .env belum ada
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --port=8088
```

Buka http://127.0.0.1:8088

## Akun uji (lokal)

Dibuat oleh `database/seeders/DatabaseSeeder.php`:
- Email: `admin@contoh.test`
- Password: `password`

Ganti sebelum dipasang di server publik.

## Panel admin

Setelah masuk, buka `/admin`. Dari sana Anda bisa menambah, mengubah, dan menghapus slide hero, artikel, agenda, galeri, pengurus, kader, dan buku, termasuk mengunggah foto (JPG/PNG/WEBP, maksimal 2 MB; foto slide hero maksimal 4 MB). Foto disimpan di `storage/app/public`.

Halaman **Data Kader** (`/kader`) hanya bisa dibuka setelah masuk, karena berisi data pribadi.

## Foto hero beranda

Foto latar hero diatur di `/admin`, menu **Slide Hero**: unggah foto mendatar (disarankan 1920×1080), isi judul, kredit, dan urutan. Foto berganti otomatis tiap 6 detik dengan transisi kubus 3D, dan pengunjung bisa menjedanya. Bila tidak ada slide aktif, hero memakai latar biru polos.

Seeder mengisi 4 foto stok contoh dari Unsplash (`database/seeders/foto/`, sumber di `SUMBER.md`). Ganti dengan foto kegiatan organisasi sendiri sebelum dipakai sungguhan. Teks `lead` dan `motto` hero ada di `config/organisasi.php`.

## Sebelum online

- Set `APP_ENV=production` dan `APP_DEBUG=false` di `.env`.
- Jangan pasang alat debug (Clockwork, Debugbar, Telescope) di server publik.
- Ganti akun uji di atas.

## Struktur

- `routes/web.php`: rute semua halaman
- `app/Http/Controllers/SiteController.php`: beranda, pengurus, galeri, agenda, blog, kader, perpustakaan (filter lewat query string)
- `app/Http/Controllers/AuthController.php`: masuk/keluar
- `app/Http/Controllers/AdminController.php` dan `app/Admin/Resources.php`: panel admin (daftar field tiap jenis data ada di `Resources.php`)
- `app/Models/`: Artikel, Agenda, Galeri, Pengurus, Kader, Buku
- `config/organisasi.php`: nama organisasi, kontak, teks hero, profil, daftar komisariat/rayon/kategori
- `database/seeders/DatabaseSeeder.php`: data contoh
- `resources/views/`: layout, halaman, komponen Blade
- `public/css/app.css`, `public/js/app.js`: gaya dan interaksi (slider hero kubus 3D, tab, modal galeri, ilustrasi foto SVG)

Status agenda (Akan Datang / Sudah Terlaksana) dihitung otomatis dari tanggal hari ini.
