<?php

namespace App\Admin;

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Kader;
use App\Models\Pengurus;
use App\Models\Pilihan;

/**
 * Definisi setiap jenis data yang dikelola di panel admin.
 *
 * Jenis field: text, textarea, date, number, select, image,
 * tags (dipisah koma, disimpan sebagai array), paragraphs (dipisah baris kosong, disimpan sebagai array).
 */
class Resources
{
    public static function all(): array
    {
        $ilustrasi = ['crowd' => 'Kerumunan', 'class' => 'Ruang kelas', 'outdoor' => 'Luar ruang', 'portrait' => 'Potret'];
        $gambar = ['type' => 'image', 'label' => 'Foto', 'help' => 'JPG, PNG, atau WEBP. Foto besar dari HP atau kamera otomatis dikecilkan ke Full HD dan dikompres sebelum diunggah (batas 2 MB). Bila kosong, dipakai ilustrasi.'];
        // Ilustrasi hanya dipakai bila tidak ada foto, jadi tidak wajib: kosong = tetap seperti sebelumnya, atau Kerumunan.
        // Isian ini disembunyikan di formulir selama ada foto baru yang dipilih (sembunyi_bila).
        $foto = ['type' => 'select', 'label' => 'Ilustrasi cadangan', 'options' => $ilustrasi, 'rules' => ['nullable'], 'bawaan' => 'crowd', 'sembunyi_bila' => 'gambar',
            'help' => 'Tidak wajib. Hanya tampil bila tidak ada foto; kosongkan untuk memakai Kerumunan.'];
        // Daftar pilihan diatur admin di menu "Kategori & pilihan" (tabel pilihans).
        $list = fn (string $key) => array_combine(Pilihan::daftar($key), Pilihan::daftar($key));

        return [
            'slide' => [
                'model' => HeroSlide::class,
                'label' => 'Slide Hero',
                'singular' => 'slide',
                'order' => ['urutan', 'asc'],
                'search' => ['judul', 'kredit'],
                'columns' => ['judul' => 'Judul', 'urutan' => 'Urutan', 'aktif' => 'Aktif', 'kredit' => 'Kredit foto'],
                'public' => fn ($m) => route('beranda'),
                'fields' => [
                    'judul' => ['type' => 'text', 'label' => 'Judul slide', 'help' => 'Tampil kecil di pojok hero, misalnya: Aksi, Kajian, Forum.', 'rules' => ['required', 'string', 'max:60']],
                    'gambar' => ['type' => 'image', 'label' => 'Foto', 'sisi' => 2560, 'help' => 'Foto mendatar, disarankan minimal 1920×1080 px. Foto besar otomatis dikecilkan ke 2560 px dan dikompres sebelum diunggah (batas 2 MB). Slide tanpa foto tidak tampil di beranda.'],
                    'kredit' => ['type' => 'text', 'label' => 'Kredit foto', 'placeholder' => 'Foto: Nama / Sumber', 'rules' => ['nullable', 'string', 'max:120']],
                    'urutan' => ['type' => 'number', 'label' => 'Urutan', 'rules' => ['required', 'integer', 'min:0', 'max:999']],
                    'aktif' => ['type' => 'select', 'label' => 'Tampilkan', 'options' => ['1' => 'Ya', '0' => 'Tidak'], 'rules' => ['required']],
                ],
            ],
            'artikel' => [
                'model' => Artikel::class,
                'label' => 'Artikel',
                'singular' => 'artikel',
                'order' => ['tanggal', 'desc'],
                // Pilihan urutan di daftar admin (parameter ?urut=). Pilihan pertama sama dengan urutan bawaan.
                'urut' => [
                    'terbaru' => ['Terbaru', ['tanggal', 'desc']],
                    'terbanyak' => ['Paling banyak dibaca', ['dilihat', 'desc']],
                    'tersedikit' => ['Paling sedikit dibaca', ['dilihat', 'asc']],
                ],
                'search' => ['judul', 'penulis'],
                'columns' => ['judul' => 'Judul', 'kategori' => 'Kategori', 'penulis' => 'Penulis', 'tanggal' => 'Tanggal', 'dilihat' => 'Dilihat'],
                'public' => fn ($m) => route('blog.show', $m),
                'fields' => [
                    'judul' => ['type' => 'text', 'label' => 'Judul', 'rules' => ['required', 'string', 'max:255']],
                    'slug' => ['type' => 'text', 'label' => 'Slug (alamat)', 'help' => 'Kosongkan untuk dibuat otomatis dari judul.', 'rules' => ['nullable', 'alpha_dash', 'max:255', 'unique:artikels,slug,{id}']],
                    'kategori' => ['type' => 'select', 'label' => 'Kategori', 'options' => $list('kategori_artikel'), 'pilihan' => 'kategori_artikel', 'rules' => ['required']],
                    'penulis' => ['type' => 'text', 'label' => 'Penulis', 'rules' => ['required', 'string', 'max:255']],
                    'sumber' => ['type' => 'text', 'label' => 'Tautan sumber', 'placeholder' => 'https://...', 'help' => 'Isi bila artikel ini ringkasan dari media lain. Tombol "Baca di sumber asli" muncul di halaman artikel.', 'rules' => ['nullable', 'url', 'max:255']],
                    'tanggal' => ['type' => 'date', 'label' => 'Tanggal terbit', 'rules' => ['required', 'date']],
                    'ringkasan' => ['type' => 'textarea', 'label' => 'Ringkasan', 'rows' => 3, 'rules' => ['required', 'string', 'max:500']],
                    'isi' => ['type' => 'paragraphs', 'label' => 'Isi artikel', 'help' => 'Pisahkan paragraf dengan satu baris kosong.', 'rows' => 12, 'rules' => ['required', 'string']],
                    'tags' => ['type' => 'tags', 'label' => 'Tag', 'help' => 'Pisahkan dengan koma, misalnya: Kaderisasi, Opini', 'rules' => ['nullable', 'string', 'max:255']],
                    'gambar' => $gambar,
                    'foto' => $foto,
                ],
            ],
            'agenda' => [
                'model' => Agenda::class,
                'label' => 'Agenda',
                'singular' => 'agenda',
                'order' => ['tanggal', 'desc'],
                'search' => ['judul', 'lokasi', 'penyelenggara'],
                'columns' => ['judul' => 'Kegiatan', 'kategori' => 'Kategori', 'tanggal' => 'Tanggal', 'lokasi' => 'Lokasi'],
                'public' => fn ($m) => route('agenda.show', $m),
                'fields' => [
                    'judul' => ['type' => 'text', 'label' => 'Nama kegiatan', 'rules' => ['required', 'string', 'max:255']],
                    'kategori' => ['type' => 'select', 'label' => 'Kategori', 'options' => $list('kategori_agenda'), 'pilihan' => 'kategori_agenda', 'rules' => ['required']],
                    'tanggal' => ['type' => 'date', 'label' => 'Tanggal', 'help' => 'Status "Akan Datang" atau "Sudah Terlaksana" dihitung otomatis dari tanggal ini.', 'rules' => ['required', 'date']],
                    'waktu' => ['type' => 'text', 'label' => 'Waktu', 'placeholder' => '08.00 WIB', 'rules' => ['required', 'string', 'max:20']],
                    'penyelenggara' => ['type' => 'text', 'label' => 'Penyelenggara', 'rules' => ['required', 'string', 'max:255']],
                    'lokasi' => ['type' => 'text', 'label' => 'Lokasi', 'rules' => ['required', 'string', 'max:255']],
                    'deskripsi' => ['type' => 'textarea', 'label' => 'Deskripsi', 'rows' => 6, 'rules' => ['nullable', 'string', 'max:5000']],
                    'gambar' => $gambar,
                    'foto' => $foto,
                ],
            ],
            'galeri' => [
                'model' => Galeri::class,
                'label' => 'Galeri',
                'singular' => 'foto',
                'order' => ['id', 'desc'],
                'search' => ['caption'],
                'columns' => ['caption' => 'Keterangan', 'kategori' => 'Kategori'],
                'public' => fn ($m) => route('galeri'),
                // Saat menambah, kolom foto menerima banyak foto sekaligus; keterangan dan kategori berlaku untuk semuanya.
                'unggah_banyak' => 'gambar',
                // Akun komisariat/rayon hanya mengelola foto yang diunggahnya sendiri.
                'catat_pembuat' => 'dibuat_oleh',
                'fields' => [
                    'caption' => ['type' => 'text', 'label' => 'Keterangan foto', 'rules' => ['required', 'string', 'max:255']],
                    'kategori' => ['type' => 'select', 'label' => 'Kategori', 'options' => $list('kategori_galeri'), 'pilihan' => 'kategori_galeri', 'rules' => ['required']],
                    'gambar' => $gambar,
                    // Posisi potongan foto di kisi galeri (persegi). Diatur dengan menggeser foto di pratinjau; tidak tampil sebagai isian sendiri.
                    'fokus' => ['type' => 'fokus', 'label' => 'Bagian foto yang tampil', 'untuk' => 'gambar', 'rasio' => '1 / 1'],
                    'foto' => $foto,
                ],
            ],
            'pengurus' => [
                'model' => Pengurus::class,
                'label' => 'Pengurus',
                'singular' => 'pengurus',
                'order' => ['urutan_grup', 'asc'],
                'search' => ['nama', 'jabatan', 'grup'],
                'columns' => ['nama' => 'Nama', 'jabatan' => 'Jabatan', 'grup' => 'Kelompok', 'bagian' => 'Bagian'],
                'public' => fn ($m) => route('pengurus'),
                'fields' => [
                    'nama' => ['type' => 'text', 'label' => 'Nama', 'rules' => ['required', 'string', 'max:255']],
                    'jabatan' => ['type' => 'text', 'label' => 'Jabatan', 'rules' => ['required', 'string', 'max:255']],
                    'bagian' => ['type' => 'select', 'label' => 'Bagian', 'options' => ['Badan Pengurus Harian' => 'Badan Pengurus Harian (BPH)', 'Biro' => 'Biro', 'Badan Semi Otonom' => 'Badan Semi Otonom'], 'help' => 'Menentukan letak di halaman Struktur Pengurus. Biro tampil sebagai kotak berisi koordinator dan anggota.', 'rules' => ['required', 'in:Badan Pengurus Harian,Biro,Badan Semi Otonom']],
                    'grup' => ['type' => 'text', 'label' => 'Kelompok', 'datalist' => 'grup', 'help' => 'Nama biro atau kelompok, misalnya: Sekretaris, Biro Dakwah dan Kajian Islam, Korps PMII Putri (KOPRI). Tulis persis sama untuk orang dalam kelompok yang sama.', 'rules' => ['required', 'string', 'max:255']],
                    'urutan_grup' => ['type' => 'number', 'label' => 'Urutan kelompok', 'rules' => ['required', 'integer', 'min:0', 'max:999']],
                    'urutan' => ['type' => 'number', 'label' => 'Urutan dalam kelompok', 'help' => 'Di biro, urutan 1 tampil sebagai koordinator bila jabatannya Koordinator.', 'rules' => ['required', 'integer', 'min:0', 'max:999']],
                    'instagram' => ['type' => 'text', 'label' => 'Instagram', 'placeholder' => '@akun', 'rules' => ['nullable', 'string', 'max:100']],
                    'gambar' => ['type' => 'image', 'label' => 'Foto profil', 'sisi' => 1200, 'help' => 'Foto wajah, sebaiknya tegak (potret) atau persegi dengan wajah di tengah. Foto besar otomatis dikecilkan dan dikompres (batas 2 MB). Bila kosong, tampil inisial nama.'],
                ],
            ],
            'kader' => [
                'model' => Kader::class,
                'label' => 'Kader Aktif',
                'singular' => 'kader',
                'where' => ['keanggotaan' => 'kader'],
                // Isian dari formulir publik (status "menunggu") tampil paling atas sampai disetujui.
                'order_awal' => ['status', 'desc'],
                'order' => ['nama', 'asc'],
                'search' => ['nama', 'nim', 'no_wa'],
                'saring' => ['komisariat', 'rayon', 'status'],
                'columns' => ['nama' => 'Nama', 'komisariat' => 'Komisariat', 'rayon' => 'Rayon', 'jenjang' => 'Jenjang', 'status' => 'Status', 'divalidasi_nama' => 'Divalidasi oleh'],
                'nilai_kolom' => ['status' => Kader::STATUS],
                'setujui' => true,
                'public' => null,
                'fields' => [
                    'status' => ['type' => 'select', 'label' => 'Status', 'options' => Kader::STATUS, 'rules' => ['required'], 'help' => '"Menunggu verifikasi" berasal dari formulir publik dan belum tampil di halaman Data Kader. Mengubah ke Aktif mencatat nama Anda sebagai validator.'],
                    'keanggotaan' => ['type' => 'select', 'label' => 'Keanggotaan', 'options' => Kader::KEANGGOTAAN, 'rules' => ['required'], 'bawaan' => 'kader', 'help' => 'Pilih Alumni untuk memindahkan data ini ke panel Data Alumni.'],
                    'nama' => ['type' => 'text', 'label' => 'Nama', 'rules' => ['required', 'string', 'max:255']],
                    'nim' => ['type' => 'text', 'label' => 'NIM', 'help' => 'Tidak wajib.', 'rules' => ['nullable', 'alpha_num', 'max:30', 'unique:kaders,nim,{id}']],
                    'tempat_lahir' => ['type' => 'text', 'label' => 'Tempat lahir', 'rules' => ['nullable', 'string', 'max:100']],
                    'tanggal_lahir' => ['type' => 'date', 'label' => 'Tanggal lahir', 'rules' => ['nullable', 'date', 'before:today']],
                    'kode_wilayah' => ['type' => 'wilayah', 'label' => 'Alamat'],
                    'jalan' => ['type' => 'text', 'label' => 'Nama jalan', 'rules' => ['nullable', 'string', 'max:255']],
                    'komisariat' => ['type' => 'select', 'label' => 'Komisariat', 'options' => $list('komisariat'), 'pilihan' => 'komisariat', 'rules' => ['nullable']],
                    'rayon' => ['type' => 'select', 'label' => 'Rayon', 'options' => $list('rayon'), 'pilihan' => 'rayon', 'rules' => ['nullable'], 'ikut' => 'komisariat', 'peta' => Pilihan::rayonPerKomisariat(), 'help' => 'Mengikuti komisariat yang dipilih.'],
                    'jenjang_formal' => ['type' => 'centang', 'label' => 'Jenjang formal', 'options' => $list('jenjang'), 'pilihan' => 'jenjang', 'help' => 'Boleh lebih dari satu. Jenjang tertinggi tampil di halaman Data Kader.'],
                    'jenjang_informal' => ['type' => 'tags', 'label' => 'Kaderisasi informal', 'help' => 'Pisahkan dengan koma, misalnya: Sekolah Islam Gender, Pelatihan Jurnalistik', 'rules' => ['nullable', 'string', 'max:1000']],
                    'tahun_mapaba' => ['type' => 'number', 'label' => 'Tahun MAPABA', 'rules' => ['nullable', 'integer', 'min:1960', 'max:' . date('Y')]],
                    'no_wa' => ['type' => 'text', 'label' => 'Nomor WhatsApp', 'rules' => ['nullable', 'regex:/^(\+?62|0)\s?8[\d\s-]{7,14}$/']],
                    'sosmed' => ['type' => 'text', 'label' => 'Media sosial', 'rules' => ['nullable', 'string', 'max:255']],
                    'hobi' => ['type' => 'text', 'label' => 'Hobi', 'rules' => ['nullable', 'string', 'max:255']],
                    'minat_bakat' => ['type' => 'text', 'label' => 'Minat/bakat', 'rules' => ['nullable', 'string', 'max:255']],
                    'motto' => ['type' => 'text', 'label' => 'Motto', 'rules' => ['nullable', 'string', 'max:255']],
                ],
            ],
            // Alumni masuk langsung tanpa validasi; hanya super admin yang melihat panel ini.
            'alumni' => [
                'model' => Kader::class,
                'label' => 'Data Alumni',
                'singular' => 'alumni',
                'where' => ['keanggotaan' => 'alumni'],
                'order' => ['nama', 'asc'],
                'search' => ['nama', 'no_wa', 'kabupaten', 'kecamatan'],
                'columns' => ['nama' => 'Nama', 'tahun_mapaba' => 'Tahun MAPABA', 'kabupaten' => 'Kab/Kota', 'no_wa' => 'Nomor WhatsApp'],
                'public' => null,
                'fields' => [
                    'keanggotaan' => ['type' => 'select', 'label' => 'Keanggotaan', 'options' => Kader::KEANGGOTAAN, 'rules' => ['required'], 'bawaan' => 'alumni', 'help' => 'Pilih Kader aktif untuk memindahkan data ini ke panel Kader Aktif (lengkapi komisariat dan jenjangnya di sana).'],
                    'nama' => ['type' => 'text', 'label' => 'Nama', 'rules' => ['required', 'string', 'max:255']],
                    'tempat_lahir' => ['type' => 'text', 'label' => 'Tempat lahir', 'rules' => ['nullable', 'string', 'max:100']],
                    'tanggal_lahir' => ['type' => 'date', 'label' => 'Tanggal lahir', 'rules' => ['nullable', 'date', 'before:today']],
                    'kode_wilayah' => ['type' => 'wilayah', 'label' => 'Alamat'],
                    'jalan' => ['type' => 'text', 'label' => 'Nama jalan', 'rules' => ['nullable', 'string', 'max:255']],
                    'tahun_mapaba' => ['type' => 'number', 'label' => 'Tahun MAPABA', 'rules' => ['nullable', 'integer', 'min:1960', 'max:' . date('Y')]],
                    'no_wa' => ['type' => 'text', 'label' => 'Nomor WhatsApp', 'rules' => ['nullable', 'regex:/^(\+?62|0)\s?8[\d\s-]{7,14}$/']],
                ],
            ],
            'buku' => [
                'model' => Buku::class,
                'label' => 'Perpustakaan',
                'singular' => 'buku',
                'order' => ['id', 'desc'],
                'search' => ['judul', 'penulis'],
                'columns' => ['judul' => 'Judul', 'penulis' => 'Penulis', 'kategori' => 'Kategori', 'tahun' => 'Tahun'],
                'public' => fn ($m) => route('perpus.show', $m),
                'fields' => [
                    'judul' => ['type' => 'text', 'label' => 'Judul', 'rules' => ['required', 'string', 'max:255']],
                    'penulis' => ['type' => 'text', 'label' => 'Penulis', 'rules' => ['required', 'string', 'max:255']],
                    'penerbit' => ['type' => 'text', 'label' => 'Penerbit', 'rules' => ['required', 'string', 'max:255']],
                    'tahun' => ['type' => 'number', 'label' => 'Tahun terbit', 'rules' => ['required', 'integer', 'min:1900', 'max:2100']],
                    'kategori' => ['type' => 'select', 'label' => 'Kategori', 'options' => $list('kategori_buku'), 'pilihan' => 'kategori_buku', 'rules' => ['required']],
                    'deskripsi' => ['type' => 'textarea', 'label' => 'Deskripsi', 'rows' => 5, 'rules' => ['nullable', 'string', 'max:5000']],
                    'gambar' => ['type' => 'image', 'label' => 'Sampul', 'sisi' => 1200, 'help' => 'JPG, PNG, atau WEBP. Foto besar otomatis dikecilkan dan dikompres sebelum diunggah (batas 2 MB). Bila kosong, dipakai sampul warna.'],
                ],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    public static function keys(): array
    {
        return ['slide', 'artikel', 'agenda', 'galeri', 'pengurus', 'kader', 'alumni', 'buku'];
    }
}
