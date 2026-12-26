# Laporan perbaikan audit 001: Hero beranda

- **Tanggal:** 25 Desember 2026
- **Disetujui pengguna:** hanya area hero yang ditandai, jadi temuan **1, 2, 3, 5, 6, 7, 8, 9, 10, 11, 12, 13**.
- **Tidak disentuh:** temuan **4** (header melebar di HP saat login), karena berada di luar area yang ditandai. Bagian lain halaman juga tidak diubah.
- **Design Read:** hero beranda organisasi mahasiswa untuk calon anggota dan kader, dengan bahasa visual mengikuti website rujukan (biru tua, kuning, Cinzel). Dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

## Berkas yang diubah
- `resources/views/pages/beranda.blade.php`: hanya blok `<section class="hero">`.
- `config/organisasi.php`: `slides` diganti `hero` (`lead`, `motto`, `gambar`).
- `public/css/app.css`: blok HERO diganti. Aturan `.slide`, `.chip-tag`, `.dot`, dan `.arrow` dihapus, beserta dua aturan HP khusus hero.
- `public/js/app.js`: blok slider dihapus.

## Status per temuan

| No | Aturan | Status | Yang dilakukan |
|---|---|---|---|
| 1 | R-39 | Selesai | Slider dihapus. Tidak ada lagi yang bergerak sendiri. |
| 2 | R-03 | Selesai | Titik slider dihapus. Semua tautan di hero minimal 44px tingginya (53, 53, 82–105, 44). |
| 3 | R-40 | Selesai | Foto hero keluar sebagai `<img>` dari Blade dengan `width`, `height` (dibaca dari berkas), dan `fetchpriority="high"`, tanpa lazy. Diuji dengan foto sementara, lalu foto ujinya dihapus. |
| 5 | R-09 | Selesai | Kapsul "Website Resmi" dihapus. Nama cabang ditulis sebagai teks biasa berwarna kuning. |
| 6 | R-01, R-13 | Selesai | Gradasi dan cahaya kuning dihapus. Latar biru tua polos. Bila ada foto, satu lapisan biru 86% hanya untuk menjaga keterbacaan. |
| 7 | R-22 | Selesai | Ilustrasi kerumunan tidak dipakai lagi di hero. Tanpa foto, latarnya biru polos, jadi tidak ada gambar yang menyamar sebagai foto. |
| 8 | R-06 | Selesai | Cinzel hanya untuk nama organisasi (2 kata). Slogan memakai Inter miring, huruf biasa, tanpa jarak huruf lebar. |
| 9 | R-19 | Selesai | Animasi fade dan naik dihapus. Gerak hanya pada hover (MOTION 1). |
| 10 | R-05 | Selesai | Susunan dua kolom: identitas dan ajakan di kiri, kartu **agenda terdekat** dari database di kanan. |
| 11 | R-15 | Selesai | Tombol "Lihat agenda terdekat" (ke detail agenda) dan "Profil dan sejarah" (ke `#profil`). Bila tidak ada agenda, tombol utama menjadi "Lihat jadwal kegiatan". |
| 12 | R-16, R-20 | Selesai, teks masih contoh | Slogan generik dihapus. Judul memakai nama organisasi dari config. `lead` dan `motto` ditandai di config untuk diganti teks asli. |
| 13 | R-11 | Selesai | Kapsul, titik, dan panah bulat dihapus. Yang tersisa: tombol pil (sistem tombol situs), kartu sudut 18px, dan kotak tanggal sudut 12px. |

Satu perbaikan tambahan saat pengecekan: garis fokus kuning tidak terlihat di atas kartu putih, jadi di dalam kartu agenda garis fokusnya dibuat biru (R-32).

## Alasan tiap keputusan (R-31)
- **Warna:** biru tua = warna utama organisasi dari website rujukan. Kuning = satu-satunya aksen, dipakai untuk garis judul, tombol utama, dan kotak tanggal.
- **Tata letak:** dua kolom, karena organisasi punya satu data yang selalu berubah (agenda terdekat) yang layak tampil di layar pertama.
- **Tipografi:** Cinzel untuk nama organisasi, sesuai rujukan dan pendek sehingga tetap terbaca. Inter untuk teks lain agar mudah dibaca.
- **Motif identitas:** garis kuning di bawah judul hero, sama dengan garis di bawah judul setiap bagian halaman.
- **Bayangan:** hanya pada kartu agenda, untuk menandai satu-satunya elemen data di hero.
- **Ruang kosong:** jarak besar di atas judul dan di antara kolom untuk menegaskan satu titik fokus, yaitu nama organisasi.

## Delivery Gate (laporan terbatas, sesuai cakupan hero)

**Block 1: Hard Gate**
- R-02 LULUS: tidak ada tanda pisah panjang di teks hero.
- R-03 LULUS: di 375px dan 768px tidak ada elemen hero yang keluar layar (lebar dokumen 375 = lebar layar), dan semua target sentuh ≥ 44px.
- R-17, R-18, R-36, R-38 LULUS: tidak ada angka, testimoni, atau klaim. Agenda diambil dari database. Catatan "Data, nama, dan foto di website ini adalah contoh." tetap ada.
- R-23 LULUS: tidak ada aset orang atau logo baru. Foto hanya muncul bila pemilik mengisi `gambar`.
- R-24, R-26 LULUS: setiap tautan punya tujuan nyata (lihat klik di bawah).
- R-25 LULUS (diukur): latar polos (judul 10,4:1, teks 8,1:1, catatan 6,6:1, kuning 6,8:1). Latar foto paling terang di bawah lapisan 86% (judul 7,0:1, teks 5,7:1, catatan 4,8:1, kuning 4,6:1). Kartu (label biru 6,7:1, teks abu 7,8:1, tanggal 12,9:1).
- R-27 LULUS: keadaan kosong diuji dengan merender beranda tanpa agenda, hasilnya "Belum ada agenda yang dijadwalkan." plus tautan ke kegiatan yang sudah terlaksana. Halaman dirender di server, jadi tidak ada keadaan memuat atau galat di sisi pengunjung.
- R-32 LULUS: urutan Tab mengikuti urutan visual (tombol utama, profil, kartu agenda, semua agenda). Fokus terlihat (kuning di latar biru, biru di kartu putih).
- R-35 LULUS: klik di browser:
  - "Lihat agenda terdekat" membuka `/agenda/1`.
  - "Profil dan sejarah" mengubah alamat menjadi `#profil` dan melompat ke bagian profil (scrollY 927). Animasi gulir halus tidak berjalan di tab latar belakang browser uji, jadi lompatannya dicek dengan gulir instan.
  - Kartu agenda membuka `/agenda/1`.
  - "Semua agenda" mengarah ke `/agenda`.
  - Tidak ada galat baru di console dari halaman ini.
- R-39 LULUS: semua tautan memakai `cursor: pointer`, kartu agenda punya `aria-label`, tidak ada gerak otomatis, dan hanya ada satu `h1`.
- R-40 LULUS: `<img>` hero ber-`width`/`height`, `fetchpriority="high"`, tanpa lazy. Skor Lighthouse tidak diukur.

**Block 2: Purpose-Gate**
- R-01, R-13 LULUS: tidak ada gradasi atau cahaya. Lapisan foto punya alasan tertulis.
- R-06 LULUS: alasan font tertulis di atas. Tidak ada huruf kapital dengan jarak huruf lebar.
- R-09 LULUS: tidak ada kapsul.
- R-12 LULUS: satu bayangan dengan alasan tertulis.
- R-19 LULUS: tanpa animasi masuk, sesuai MOTION 1.
- R-22 LULUS: tidak ada ilustrasi generik di hero.

**Block 3: Liveliness**
- Dial ditetapkan: ENERGY 2 / RHYTHM 2 / MOTION 1.
- Satu titik fokus: nama organisasi.
- Satu aksen: kuning.
- Motif identitas: garis kuning di bawah judul.
- Ruang kosong dipakai sebagai struktur.

**Block 4: Craftsmanship dan Quality Locks**
- R-05, R-11, R-15, R-16, R-20, R-29, R-31 LULUS (lihat tabel dan alasan di atas).
- C-3: kartu agenda ada karena datanya nyata.

**Blok yang tidak disentuh (di luar area yang ditandai):** header, bagian profil sampai footer, dan halaman lain.

## Yang masih perlu dari pemilik
- Foto kegiatan asli: taruh di `public/img/`, lalu isi `'gambar' => 'img/nama-foto.jpg'` di `config/organisasi.php`.
- Teks asli untuk `lead` dan `motto` di config yang sama.
- Temuan 4 (header di HP saat login) masih terbuka bila ingin diperbaiki nanti.

---

## Revisi 2: foto latar bergeser otomatis dengan transisi kubus 3D

**Permintaan pengguna (25 Desember 2026):** pengguna belum puas dengan latar polos dan meminta foto latar yang bergeser otomatis dengan gerak 3D. Lewat pertanyaan pilihan, pengguna memilih **foto stok gratis dulu** dan **transisi kubus/miring 3D**. Ini keputusan pemilik yang mengubah temuan 1 dan 9 (gerak otomatis), jadi dial MOTION naik menjadi **2**. Syarat R-39 (tombol jeda dan menghormati pengaturan kurangi gerak) tetap dipenuhi.

**Yang ditambahkan**
- Tabel `hero_slides`, model `HeroSlide`, dan menu admin **Slide Hero** (judul, foto maksimal 4 MB, kredit, urutan, tampil ya/tidak). Slide tanpa foto tidak ditampilkan.
- 4 foto Unsplash di `database/seeders/foto/` (sumber dan fotografer di `SUMBER.md`), disalin seeder ke `storage/app/public/slide-hero/`. Kredit tiap foto tampil di pojok hero.
- Slider di `public/js/app.js`: foto berganti tiap 6 detik. Setiap foto adalah sisi kubus yang berputar 90° pada sumbu tegak (1,1 detik), dengan sisi yang berputar diredupkan agar terasa berkedalaman.
- Kontrol: nomor foto, judul, kredit, serta tombol sebelumnya / Jeda-Putar / berikutnya.

**Alasan (R-31)**
- **Lapisan biru bergradasi** (95% di kiri, 35% di kanan): teks ada di kiri sehingga lapisan di sana pekat untuk kontras, sedangkan kanan dibiarkan tipis supaya foto terlihat. Di bawah 960px lapisan dibuat rata 86% karena teks memenuhi lebar layar.
- **Alas gelap di kontrol:** kontrol ada di sisi kanan yang lapisannya tipis, jadi teks kecilnya butuh alas sendiri.
- **Kubus, bukan geser biasa:** pilihan pengguna. Satu gerak besar setiap 6 detik, bukan banyak animasi kecil.

**Delivery Gate (terbatas, hanya perubahan ini)**
- R-03 LULUS: di 375px tidak ada elemen hero yang keluar layar. Tombol kontrol berukuran 44×44, tombol Jeda 68×44.
- R-25 LULUS, diukur pada kasus terburuk (foto putih polos di belakang alas kontrol): nomor 5,9:1, judul 9,1:1, kredit 6,5:1, tombol 12,6:1. Teks kiri berada di atas lapisan 88–95%, lebih pekat dari lapisan 86% yang lulus di pengujian sebelumnya.
- R-23 LULUS: foto diunduh setelah pengguna menyetujui nama berkas, sumber, dan ukurannya. Foto stok ditandai contoh di config, README, dan `SUMBER.md`.
- R-26, R-35 LULUS:
  - Sebelumnya dan berikutnya: keterangan berubah, misalnya 01/04 menjadi 02/04 "Kajian, Foto: UX Indonesia / Unsplash".
  - Jeda: teks tombol menjadi "Putar" dan `aria-pressed` menjadi true. Ditekan lagi: kembali "Jeda" dan false.
  - Animasi kubus diperiksa lewat `getAnimations()`: `kubusKeluarKiri` dan `kubusMasukKanan` berjalan, dan di tengah animasi sisi kubus terukur miring sekitar 33°.
  - Keempat foto termuat (lebar asli 1920).
  - Halaman admin `/admin/slide`, buat baru, dan ubah merespons 200 untuk pengguna yang masuk. Tamu diarahkan ke login.
  - Tidak ada galat baru di console dari halaman ini.
- R-39 LULUS: gerak otomatis lebih dari 5 detik punya tombol jeda. Slider juga berhenti saat kursor atau fokus keyboard ada di hero dan saat tab tidak terlihat. Bila pengaturan kurangi gerak aktif, slider mulai dalam keadaan jeda dan berganti tanpa putaran. Tombol ikon punya `aria-label`, foto latar `alt=""` karena dekoratif, dan semua tombol memakai `cursor: pointer`.
- R-40 LULUS: foto pertama `fetchpriority="high"` tanpa lazy, semua `<img>` ber-`width`/`height` dari ukuran berkas. Foto berikutnya dimuat setelah halaman selesai. Lighthouse tidak diukur.
- R-19 LULUS: satu gerak dengan tujuan tertulis, sesuai MOTION 2.

**Blok yang tidak disentuh:** header (temuan 4 masih terbuka) dan semua bagian di bawah hero.

---

## Revisi 3: kotak kontrol slider dihapus

**Permintaan pengguna (25 Desember 2026):** kotak di kanan bawah hero dihapus. Kotak itu berisi nomor foto, judul, kredit, dan tombol sebelumnya / Jeda / berikutnya.

**Yang diubah:** markup kotak, CSS-nya (termasuk animasi putar mundur yang tidak terpakai lagi), dan kode tombol di `public/js/app.js` dihapus. Foto tetap berganti otomatis tiap 6 detik dengan putaran kubus.

**Catatan R-39 (penyimpangan yang dipilih pemilik):** aturan ini meminta tombol jeda untuk gerak yang berjalan lebih dari 5 detik. Tombol itu kini tidak ada. Penggantinya:
- pergantian berhenti saat kursor atau fokus keyboard ada di hero;
- berhenti saat tab tidak terlihat;
- tidak berjalan sama sekali bila pengunjung mengaktifkan pengaturan kurangi gerak.

Ini belum setara tombol jeda menurut WCAG 2.2.2, jadi dicatat sebagai pilihan pemilik.

**Kredit foto:** Lisensi Unsplash tidak mewajibkan kredit tampil. Sumber tetap tercatat di `database/seeders/foto/SUMBER.md` dan di kolom kredit menu admin.

**Pengecekan:** tidak ada lagi kotak kontrol atau tombol di hero. Foto berpindah dari slide pertama ke kedua setelah 6 detik. Tidak ada galat baru di console.

---

## Revisi 4: bagian angka statistik ("Jaringan kader")

**Permintaan pengguna (25 Desember 2026):** bagian empat kartu angka (Komisariat, Rayon, Kader Aktif, Alumni) dinilai terlalu polos. Setelah versi pertama, pengguna meminta angka utama besar beserta bilah aktif/alumni dihapus.

**Hasil akhir**
- Empat kartu putih yang seragam diganti pita biru tua. Di kiri ada judul Cinzel "Satu cabang, {jumlah} komisariat" dengan garis kuning, plus penjelasan singkat bahwa angka dihitung otomatis dari data anggota. Di kanan ada empat angka dalam grid 2×2 yang dipisah garis tipis, tanpa kartu.
- "Kader aktif" pindah ke grid supaya datanya tetap ada setelah angka utamanya dihapus.
- Setiap angka punya keterangan dari data nyata:
  - Kader aktif: anggota yang masih mengikuti kaderisasi.
  - Komisariat: komisariat pertama sampai terakhir dari config.
  - Rayon: rata-rata per komisariat, dihitung otomatis.
  - Alumni: tercatat di data anggota.
- Angka dihitung naik dari 0 saat bagian ini pertama terlihat (1,2 detik). Angka asli sudah tertulis di HTML, jadi tetap benar tanpa JavaScript, dan animasi dilewati bila pengaturan kurangi gerak aktif.
- Aturan CSS `.stat` dan `.stats` yang tidak terpakai dihapus.
- Satu perbaikan teknis: `@php(...)` sebaris di hero diubah menjadi blok `@php ... @endphp`. Sebelumnya campuran keduanya membuat Blade galat 500.

**Delivery Gate (terbatas, bagian ini saja)**
- R-17, R-36 LULUS: semua angka dihitung dari database/config, tanpa klaim tambahan.
- R-25 LULUS: angka kuning 6,8:1, label putih 10,4:1, keterangan 7,2:1, paragraf 7,8:1 di atas biru tua.
- R-03 LULUS: di 375px satu kolom dan di 768px dua kolom, tanpa elemen keluar layar.
- R-14 LULUS: tidak ada lagi kartu seragam.
- R-19 LULUS: satu animasi dengan tujuan tertulis dan menghormati kurangi gerak.
- R-35 LULUS: angka akhir sesuai data (42, 6, 12, 6), halaman 200, dan tidak ada galat baru di console.
- Tidak ada tautan atau tombol baru di bagian ini.

**Blok yang tidak disentuh:** header dan bagian lain halaman.

---

## Revisi 5 (26 Desember 2026): data asli, footer, panel admin

Permintaan pemilik: hapus kotak Alumni, pendekkan footer hitam, rombak dasbor admin, ganti data contoh dengan data asli PMII Parepare dari Google.

### Delivery Gate (scoped)

- R-02 PASS: tidak ada em dash di teks baru (artikel, config, admin, README). Tanda "–" hanya dipakai di rentang tahun seperti 2026–2027.
- R-03 PASS: dasbor admin 375 px tanpa overflow (scrollWidth 375), menu samping jadi laci; beranda 846 px tanpa overflow; tombol 44 px.
- R-17 / R-36 / R-38 PASS: angka komisariat (4) dan rayon (4) dari profil resmi PC PMII Parepare; jumlah kader hanya tampil bila data kader ada (sekarang kosong, jadi tidak tampil). Kotak Alumni dihapus. Semua nama pengurus dan peristiwa punya sumber; artikel berupa ringkasan dengan tautan sumber.
- R-23 PASS: logo tetap huruf inisial "P" (logo resmi belum diberikan); foto pengurus diganti inisial nama, bukan ilustrasi orang.
- R-24 / R-26 PASS: ikon sosial di footer kini tautan asli (Facebook, Instagram, YouTube, TikTok); alamat membuka peta, telepon `tel:`, email `mailto:`.
- R-25 PASS: teks sidebar #e0e7ff, judul kelompok #a5b4fc, dan kecil #c7d2fe di atas #1e3a8a; teks putih kebiruan #dbeafe di atas tombol biru; merah #991b1b di atas kuning muda. Semua di atas 4.5:1.
- R-27 PASS: keadaan kosong untuk galeri beranda, agenda dasbor, artikel dasbor, tabel admin (dengan tombol tambah pertama), dan daftar "Perlu perhatian".
- R-32 / R-39 PASS: menu admin bisa dibuka/tutup dengan tombol, klik di luar, dan Escape; fokus pindah ke menu dan kembali ke tombol; outline fokus biru di area putih, kuning di sidebar; `aria-current` di menu aktif.
- R-35 PASS: dijalankan di 127.0.0.1:8088. Klik: login -> /admin; menu HP -> terbuka, Escape -> tertutup; /admin/artikel, /galeri (kosong), /akun, form ubah artikel -> 200; simpan akun dengan password lama salah -> pesan "Password saat ini salah."; artikel -> tombol "Baca di sumber asli" mengarah ke lpmredline.com. Konsol hanya 404 dari URL uji yang memang tidak ada.

Dial tetap ENERGY 2 / RHYTHM 2 / MOTION 2. Panel admin memakai biru tua + kuning yang sama dengan header situs supaya terasa satu identitas.
