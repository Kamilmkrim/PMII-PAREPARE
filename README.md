# Website PC PMII Kota Parepare (Laravel 12)

Website Pengurus Cabang Pergerakan Mahasiswa Islam Indonesia (PMII) Kota Parepare. Versi online: http://pmiiparepare.id

## Menjalankan di komputer sendiri

```powershell
composer install
copy .env.example .env   # jika .env belum ada
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --port=8088
```

Buka http://127.0.0.1:8088

## Akun admin awal

Dibuat oleh `database/seeders/DatabaseSeeder.php` hanya bila belum ada akun sama sekali:
- Email: `admin@contoh.test`
- Password: `password`

Karena tertulis di sini, akun ini **wajib diganti** setelah masuk pertama kali: buka `/<ALAMAT_ADMIN>/akun` (menu **Akun saya**). Dasbor admin menampilkan peringatan merah selama email bawaan masih dipakai.

## Panel admin

Setelah masuk dari `/login`, Anda langsung dibawa ke panel admin. Dasbor menampilkan tombol cepat (tulis artikel, tambah agenda, unggah foto), jumlah isi tiap menu, dan daftar **Perlu perhatian** (misalnya agenda mendatang kosong atau galeri belum ada foto).

Dari menu samping Anda bisa menambah, mengubah, dan menghapus artikel, agenda, galeri, slide hero, pengurus, kader, dan buku, termasuk mengunggah foto (JPG/PNG/WEBP, maksimal 2 MB; foto slide hero maksimal 4 MB). Foto disimpan di disk yang diatur `MEDIA_DISK` di `.env`: `public` (hosting, `storage/app/public`) atau `r2` (Cloudflare R2). Semua kode membaca dan menulis foto lewat `App\Support\Media`.

**Pratinjau tautan (Open Graph).** `resources/views/partials/meta-og.blade.php` mengisi og:title, og:description, og:image, dan tag Twitter di setiap halaman. Artikel, agenda, dan buku memakai ringkasan serta fotonya sendiri; foto unggahan dipotong sekali menjadi JPG 1200x630 di `storage/og/` oleh `App\Support\OgGambar`. Tanpa foto dipakai `public/ikon/og-default.jpg` (49 KB).

**Cache browser.** `deploy/cache.htaccess` menyuruh browser menyimpan CSS, JS, dan font selama 1 tahun (alamatnya selalu memakai `?v=` waktu ubah, jadi versi baru tetap terambil) dan gambar selama 30 hari. `deploy.sh` memasang blok ini di `public_html/.htaccess` tanpa mengubah baris lain, dan menyimpan cadangan di `.htaccess.sebelum-deploy`.

**Alamat utama www.** Situs dibuka di `https://www.pmiiparepare.id`. Kunjungan ke `pmiiparepare.id` (tanpa www) dialihkan permanen ke www oleh aturan di blok `cache-pmii` (`deploy/cache.htaccess`), dan `deploy.sh` mengganti `APP_URL` di `.env` server ke alamat www.

**Galeri.** Halaman Galeri menampilkan 5 foto per baris di layar lebar dan susunannya diacak setiap kali dibuka. Di admin, **+ Tambah foto** menerima banyak foto sekaligus (keterangan dan kategori dipakai untuk semuanya) dengan pratinjau sebelum disimpan. Di pratinjau, foto bisa digeser (atau diatur dengan tombol panah) untuk memilih bagian yang tampil di kartu galeri yang berbentuk persegi; posisinya disimpan di kolom `fokus`. Saat dibuka pengunjung, foto tampil utuh tanpa dipotong.

**Alamat acak.** Semua halaman kecuali beranda (`/`) dan `/login` memakai alamat berupa kode acak supaya tidak bisa ditebak, misalnya Struktur Pengurus di `/iu9xZyfY`. Kode halaman utama ada di `config/alamat.php` (jangan diganti setelah situs dipakai, karena tautan yang sudah dibagikan ikut mati). Tiap artikel, agenda, dan buku mendapat kode sendiri di kolom `kode` secara otomatis. Alamat lama (`/pengurus`, `/blog/judul-artikel`, dan seterusnya) dialihkan permanen ke alamat baru. Panel admin ada di `/<ALAMAT_ADMIN>`: kodenya disimpan di `.env` server, bukan di repo publik ini. `deploy.sh` membuatnya sekali bila belum ada dan menampilkan alamatnya di akhir. Alamat `/admin` yang lama sengaja tidak dialihkan supaya alamat admin tidak terbongkar.

**Teks & gambar situs.** Menu admin `/<ALAMAT_ADMIN>/teks-situs` mengatur identitas dan logo, kontak dan media sosial, teks beranda (bagian atas, profil, jaringan, kabar, agenda, jenjang kaderisasi, galeri, ajakan bergabung), kepala tiap halaman beserta gambar latarnya, dan halaman login. Nilai bawaan ada di `config/organisasi.php`; perubahan dari admin disimpan di tabel `pengaturans` dan menimpanya (`App\Models\Pengaturan::terapkan()` di `AppServiceProvider`). Daftar isian ada di `app/Admin/TeksSitus.php`: untuk menambah teks baru yang bisa diedit, tambahkan bawaannya di config, daftarkan kuncinya di situ, lalu baca dengan `config('organisasi.<kunci>')` di view.

**Struktur pengurus.** Susunan masa khidmat 2026–2027 (BPH, 10 biro, KOPRI) ada di `database/seeders/PengurusSeeder.php`. Untuk memasang atau mengembalikan susunan ini tanpa menyentuh data lain: `php artisan db:seed --class=PengurusSeeder --force` (mengganti semua data pengurus). Di admin, kolom **Bagian** menentukan letaknya: BPH dan Badan Semi Otonom tampil sebagai bagan, Biro tampil sebagai kotak koordinator dan anggota.

**Foto dan kompresi.** Batas unggah foto 2 MB. Foto besar dari HP atau kamera dikecilkan dan dikompres otomatis di browser sebelum dikirim, lalu server mengompresnya lagi (`app/Support/KompresGambar.php`): diputar sesuai EXIF, sisi terpanjang maksimal 1920 px (slide beranda 2560 px, sampul buku 1200 px), disimpan sebagai WebP kualitas 82, dan metadata seperti lokasi GPS dibuang. Untuk mengompres foto yang sudah terlanjur diunggah: `php artisan gambar:kompres` (tambahkan `--coba` untuk melihat perkiraan dulu).

Menu **Kategori & pilihan** (`/<ALAMAT_ADMIN>/pilihan`) mengatur isi daftar pilihan: kategori artikel, agenda, galeri, dan perpustakaan, serta komisariat, rayon, dan jenjang kaderisasi. Di sana Anda bisa menambah, mengganti nama, mengubah urutan, dan menghapus pilihan. Mengganti nama ikut mengganti semua data yang memakainya; pilihan yang masih dipakai tidak bisa dihapus. Isi awalnya diambil dari `config/organisasi.php` saat migrasi pertama.

Halaman **Data Kader** (`/kcbZ29rz`) hanya bisa dibuka setelah masuk, karena berisi data pribadi.

**Formulir data kader.** Halaman publik `/dGq3vMqp` (tautannya ada di footer dan di halaman Data Kader, lengkap dengan tombol salin) dipakai kader untuk mengisi biodatanya sendiri: nama, tempat dan tanggal lahir, alamat, komisariat dan rayon, nomor WhatsApp dan media sosial, jenjang kaderisasi, tahun MAPABA, serta hobi, minat/bakat, dan motto (tiga terakhir boleh kosong). Alamat dipilih bertingkat dari Provinsi, Kabupaten/Kota, Kecamatan, sampai Kelurahan/Desa, lalu nama jalan diketik. Data wilayahnya lokal: tabel `wilayahs` diisi saat migrasi dari `database/data/wilayah.csv.gz` (91.599 wilayah, Kepmendagri No 300.2.2-2138 Tahun 2025, dari github.com/cahyadsn/wilayah berlisensi MIT, lihat `WILAYAH-LISENSI.txt`). Komisariat, rayon, dan jenjang diambil dari menu **Kategori & pilihan**. Isian masuk ke menu admin **Kader** berstatus *Menunggu verifikasi* (tampil paling atas, ada lencana jumlahnya di menu samping) dan belum muncul di halaman Data Kader sampai admin menekan **Setujui** atau **Setujui terpilih**. Nama dan tanggal lahir yang sama tidak bisa dikirim dua kali, pengiriman dibatasi 6 kali per 10 menit per perangkat, dan ada kolom jebakan untuk robot spam. NIM tidak wajib.

## Data organisasi

Data awal diambil dari sumber publik pada 26 Desember 2026 dan diisi oleh `database/seeders/DataPmiiSeeder.php`:
- Profil, kontak, media sosial, pengurus inti 2025–2026, dan 16 tulisan blog: situs resmi https://pmii-kota-parepare.odoo.com
- Ketua cabang 2026–2027, Konfercab, dan aksi: pemberitaan media (Smart News Celebes, LPM Red Line, Indozone, Maupa.id)

Artikel berupa **ringkasan dengan kata-kata sendiri**, bukan salinan. Setiap artikel menyimpan tautan ke tulisan aslinya (kolom **Tautan sumber**) dan halaman artikel menampilkan tombol "Baca di sumber asli".

Yang belum ada di sumber publik dan perlu diisi lewat admin: daftar kader, foto galeri, koleksi perpustakaan, agenda mendatang, struktur lengkap pengurus 2026–2027, foto pengurus, nama 3 komisariat dan 1 rayon lainnya (`config/organisasi.php`).

Seeder ini **mengganti** semua artikel, agenda, pengurus, kader, galeri, dan buku. Slide hero dan akun admin tidak disentuh. Jalankan sekali saja:

```bash
php artisan db:seed --class=DataPmiiSeeder --force
```

## Foto hero beranda

Foto latar hero diatur di panel admin, menu **Slide Hero**: unggah foto mendatar (disarankan 1920×1080), isi judul, kredit, dan urutan. Foto berganti otomatis tiap 6 detik dengan transisi kubus 3D. Bila tidak ada slide aktif, hero memakai latar biru polos.

Seeder mengisi 4 foto stok dari Unsplash (`database/seeders/foto/`, sumber di `SUMBER.md`). Ganti dengan foto kegiatan PMII Parepare sendiri. Teks `lead` dan `motto` hero ada di `config/organisasi.php`.

## Memperbarui website di cPanel

Setelah perubahan di-push ke GitHub, buka Terminal cPanel dan jalankan:

```bash
bash ~/pmii-parepare/deploy.sh
```

Skrip ini menarik kode terbaru, memasang dependensi, menjalankan migrasi, menyalin CSS/JS ke `public_html`, lalu memperbarui cache.

## Struktur

- `routes/web.php`: rute semua halaman
- `app/Http/Controllers/SiteController.php`: beranda, pengurus, galeri, agenda, blog, kader, perpustakaan (filter lewat query string)
- `app/Http/Controllers/AuthController.php`: masuk/keluar
- `app/Http/Controllers/AdminController.php` dan `app/Admin/Resources.php`: panel admin (daftar field tiap jenis data ada di `Resources.php`)
- `app/Models/`: Artikel, Agenda, Galeri, Pengurus, Kader, Buku, HeroSlide
- `config/organisasi.php`: nama organisasi, kontak, media sosial, teks hero, profil, jumlah dan daftar komisariat/rayon, kategori
- `database/seeders/DataPmiiSeeder.php`: data asli PMII Parepare dari sumber publik
- `resources/views/`: layout, halaman, komponen Blade
- `public/css/app.css`, `public/js/app.js`: gaya dan interaksi (slider hero kubus 3D, tab, modal galeri, menu admin)

Status agenda (Akan Datang / Sudah Terlaksana) dihitung otomatis dari tanggal hari ini.

## Cloudflare R2 (foto dan cadangan database)

Foto unggahan bisa disimpan di Cloudflare R2, sementara database tetap di hosting.

1. Di dashboard Cloudflare, buat dua bucket: `pmii-media` (foto, dibuka publik lewat domain kustom atau r2.dev) dan `pmii-cadangan` (tertutup, tanpa akses publik).
2. Buat API token R2 dengan izin *Object Read & Write* untuk kedua bucket itu.
3. Isi `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_ENDPOINT`, `R2_BUCKET`, `R2_URL`, dan `R2_BUCKET_CADANGAN` di `.env` server (lihat `.env.example`). Kunci ini jangan di-commit.
4. Salin foto lama: `php artisan media:pindah --coba` (cek daftar), lalu `php artisan media:pindah`.
5. Ubah `MEDIA_DISK=r2` di `.env`, lalu `php artisan config:cache`. Cek situs: semua foto sekarang dari alamat R2.
6. Setelah yakin, kosongkan hosting: `php artisan media:pindah --hapus-lokal` (hanya file yang sudah pasti ada di R2 yang dihapus).

**Cadangan database.** `php artisan db:cadangkan` menulis seluruh database (termasuk data kader) sebagai file SQL terkompresi ke bucket `pmii-cadangan`, folder `database/`, dan menyimpan 12 cadangan terakhir. Isi tabel wilayah tidak ikut karena dibuat ulang oleh migrasi. Jadwalkan sebulan sekali lewat **Cron Jobs** di cPanel:

```
0 2 1 * * cd ~/pmii-parepare && php artisan db:cadangkan >> storage/logs/cadangan.log 2>&1
```

## Peran akun: super admin, komisariat, rayon

- **Super admin** mengelola semua menu, termasuk **Akun komisariat & rayon** (membuat akun login untuk setiap komisariat dan rayon di Kategori & pilihan, dengan email dan sandi yang diisi super admin; bisa menonaktifkan, mengganti sandi, atau menghapus akun).
- **Akun komisariat** hanya melihat menu Kader Aktif (semua kader di komisariatnya, termasuk semua rayonnya) dan Galeri (foto unggahannya sendiri).
- **Akun rayon** hanya melihat Kader Aktif rayonnya sendiri dan Galeri miliknya. Kader yang ditambah akun rayon otomatis masuk ke rayon dan komisariat akun itu.
- **Validasi**: rayon, komisariatnya, dan super admin bisa menyetujui kader aktif. Nama validator dan waktunya tercatat di kolom "Divalidasi oleh" (`divalidasi_oleh`, `divalidasi_nama`, `divalidasi_pada`).
- **Alumni** dari formulir publik langsung tersimpan tanpa validasi dan hanya tampil di panel **Data Alumni** milik super admin.
- Setiap peran punya dasbor sendiri. Daftar Kader Aktif bisa disaring menurut komisariat, rayon, dan status.
- Akses diatur di `App\Admin\Akses`; menu pengaturan dilindungi middleware `super`, dan akun nonaktif otomatis keluar (`AkunAktif`).

**Akun kader (peran keempat).** Saat kader aktif divalidasi, akun login dibuat otomatis: email dari dua kata pertama nama (huruf kecil, tanpa spasi) `@pmiiparepare.id` (domain di `config/organisasi.php` `domain_email`; nama yang sama diberi angka), dan sandi acak 10 karakter. Di formulir ubah kader, pengurus melihat email dan sandi awal dengan tombol salin, serta tombol "Buat sandi baru". Sandi awal disimpan terenkripsi dan dihapus begitu kader menggantinya. Akun kader tidak bisa membuka panel admin; setelah login diarahkan ke "Data pribadi saya" (`/{kode-kader}/saya`) dan bisa membuka halaman Data Kader. Komisariat, rayon, jenjang formal, tahun MAPABA, dan status dikunci. Kader yang dipindah ke alumni atau dihapus kehilangan akunnya.
