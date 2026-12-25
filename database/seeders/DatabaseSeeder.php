<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Kader;
use App\Models\Pengurus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun uji untuk halaman masuk (khusus pengembangan lokal).
        // Email: admin@contoh.test · Password: password
        User::updateOrCreate(
            ['email' => 'admin@contoh.test'],
            ['name' => 'Admin Contoh', 'password' => 'password']
        );

        $this->heroSlide();
        $this->artikel();
        $this->agenda();
        $this->galeri();
        $this->pengurus();
        $this->kader();
        $this->buku();
    }

    /**
     * Slide hero dari foto stok di database/seeders/foto (lisensi Unsplash).
     * Foto disalin ke storage publik supaya bisa diganti atau dihapus lewat admin.
     */
    private function heroSlide(): void
    {
        HeroSlide::query()->delete();
        $data = [
            ['hero-aksi.jpg', 'Pergerakan', 'Foto: Ilmi Amali Q.A / Unsplash'],
            ['hero-kajian.jpg', 'Kajian', 'Foto: UX Indonesia / Unsplash'],
            ['hero-forum.jpg', 'Forum', 'Foto: Lukmannil Hakim / Unsplash'],
            ['hero-turun-jalan.jpg', 'Aksi', 'Foto: Angiola Harry / Unsplash'],
        ];
        foreach ($data as $i => [$file, $judul, $kredit]) {
            $asal = database_path('seeders/foto/' . $file);
            if (! is_file($asal)) {
                continue;
            }
            $tujuan = 'slide-hero/' . $file;
            Storage::disk('public')->put($tujuan, file_get_contents($asal));
            HeroSlide::create(['judul' => $judul, 'gambar' => $tujuan, 'kredit' => $kredit, 'urutan' => $i + 1, 'aktif' => true]);
        }
    }

    private function artikel(): void
    {
        $data = [
            ['artikel-contoh-satu', 'OPINI', 'class', 'Judul Artikel Contoh Pertama yang Cukup Panjang untuk Dilihat', 'Penulis Contoh A', '2026-12-24', 'Ringkasan singkat artikel contoh untuk melihat bagaimana kartu blog tampil di halaman.', ['Contoh', 'Opini'], ['Ini adalah paragraf pertama dari artikel contoh. Teks ini hanya placeholder agar tata letak bisa dinilai dengan baik.', 'Paragraf kedua menjelaskan konteks singkat. Ganti dengan konten asli ketika website sudah siap digunakan.', 'Paragraf penutup berisi kesimpulan contoh yang mengajak pembaca untuk terus belajar dan berpartisipasi.']],
            ['artikel-contoh-dua', 'BERITA', 'crowd', 'Kegiatan Contoh Berlangsung Meriah Bersama Ratusan Peserta', 'Penulis Contoh B', '2026-12-24', 'Laporan singkat kegiatan dengan judul dan ringkasan yang bisa diisi dengan berita sebenarnya.', ['Kegiatan', 'Berita'], ['Kegiatan ini menjadi contoh laporan berita yang dapat diisi dengan informasi nyata di kemudian hari.', 'Tata letak halaman detail dirancang agar nyaman dibaca di desktop maupun perangkat seluler.']],
            ['artikel-contoh-tiga', 'ESAI', 'outdoor', 'Menimbang Peran Anak Muda dalam Ruang Digital', 'Penulis Contoh C', '2026-12-20', 'Esai reflektif sebagai contoh tulisan panjang dengan gaya membaca yang lebih tenang.', ['Esai', 'Digital'], ['Esai ini memakai teks contoh untuk menunjukkan ritme paragraf, jarak baris, dan hierarki judul.', 'Dalam praktiknya, tulisan panjang perlu ruang napas yang cukup agar pembaca tidak cepat lelah.']],
            ['artikel-contoh-empat', 'PUISI', 'portrait', 'Lembar Sunyi di Pagi Hari', 'Penulis Contoh D', '2026-12-14', 'Karya sastra contoh untuk melihat bagaimana kategori puisi ditampilkan di blog.', ['Puisi', 'Sastra'], ['Bait pertama hanyalah teks contoh untuk keperluan tampilan dummy.', 'Bait kedua menutup dengan sederhana, tanpa maksud apa pun selain menguji tata letak.']],
            ['artikel-contoh-lima', 'OPINI', 'class', 'Kaderisasi sebagai Proses, Bukan Sekadar Acara', 'Penulis Contoh E', '2026-12-06', 'Opini tentang pentingnya proses berkelanjutan dalam membentuk kader yang matang.', ['Kaderisasi', 'Opini'], ['Teks contoh untuk opini kaderisasi. Ganti dengan tulisan asli ketika konten sudah tersedia.', 'Paragraf lanjutan memberi gambaran struktur tulisan opini yang runtut.']],
            ['artikel-contoh-enam', 'BERITA', 'crowd', 'Pelantikan Pengurus Baru Dihadiri Tamu Undangan', 'Penulis Contoh F', '2026-11-18', 'Berita contoh tentang pelantikan pengurus dengan tampilan kartu yang konsisten.', ['Pelantikan', 'Berita'], ['Teks berita contoh untuk menggambarkan format laporan kegiatan organisasi.']],
        ];

        foreach ($data as [$slug, $kat, $foto, $judul, $penulis, $tgl, $ringkas, $tags, $isi]) {
            Artikel::updateOrCreate(['slug' => $slug], [
                'kategori' => $kat, 'foto' => $foto, 'judul' => $judul, 'penulis' => $penulis,
                'tanggal' => $tgl, 'ringkasan' => $ringkas, 'tags' => $tags, 'isi' => $isi,
            ]);
        }
    }

    private function agenda(): void
    {
        Agenda::query()->delete();
        $data = [
            ['2027-01-10', 'Formal', 'crowd', 'Rapat Kerja Contoh Tahunan', 'Pengurus Cabang', 'Gedung Serbaguna Contoh', '08.00 WIB'],
            ['2027-02-05', 'Non-Formal', 'class', 'Diskusi Terbuka Bersama Komunitas', 'Biro Keagamaan', 'Aula Kampus Contoh', '13.00 WIB'],
            ['2026-11-20', 'Formal', 'crowd', 'Musyawarah Cabang Contoh', 'Pengurus Cabang', 'Hotel Contoh', '09.00 WIB'],
            ['2026-10-12', 'Informal', 'class', 'Ngobrol Santai Kader', 'Divisi Perempuan', 'Kedai Contoh', '19.30 WIB'],
            ['2026-09-04', 'Non-Formal', 'outdoor', 'Lomba Menulis Contoh', 'Biro Media', 'Daring', '10.00 WIB'],
        ];
        foreach ($data as [$tgl, $kat, $foto, $judul, $oleh, $lokasi, $waktu]) {
            Agenda::create([
                'tanggal' => $tgl, 'kategori' => $kat, 'foto' => $foto, 'judul' => $judul,
                'penyelenggara' => $oleh, 'lokasi' => $lokasi, 'waktu' => $waktu,
                'deskripsi' => "Deskripsi contoh untuk kegiatan {$judul}. Isi bagian ini dengan tujuan kegiatan, sasaran peserta, dan cara mendaftar.\n\nPeserta diharapkan hadir 30 menit sebelum acara dimulai.",
            ]);
        }
    }

    private function galeri(): void
    {
        Galeri::query()->delete();
        $data = [
            ['Kegiatan kaderisasi dasar', 'Kaderisasi', 'crowd'],
            ['Kajian rutin bulanan', 'Kajian', 'class'],
            ['Aksi sosial di lingkungan', 'Aksi', 'outdoor'],
            ['Rapat koordinasi pengurus', 'Organisasi', 'class'],
            ['Pelatihan kepemimpinan', 'Kaderisasi', 'crowd'],
            ['Diskusi kelompok terbuka', 'Kajian', 'class'],
            ['Bakti sosial akhir tahun', 'Aksi', 'outdoor'],
            ['Pelantikan pengurus baru', 'Organisasi', 'crowd'],
            ['Sesi tanya jawab kader', 'Kajian', 'class'],
            ['Perkemahan dan pengenalan', 'Kaderisasi', 'outdoor'],
            ['Aksi lingkungan bersama', 'Aksi', 'outdoor'],
            ['Silaturahmi antar-rayon', 'Organisasi', 'crowd'],
        ];
        foreach ($data as [$cap, $kat, $foto]) {
            Galeri::create(['caption' => $cap, 'kategori' => $kat, 'foto' => $foto]);
        }
    }

    private function pengurus(): void
    {
        Pengurus::query()->delete();
        $grup = [
            'Pengurus Inti' => ['Ketua Umum', 'Sekretaris Umum', 'Bendahara Umum', 'Wakil Ketua I', 'Wakil Ketua II', 'Wakil Ketua III', 'Wakil Sekretaris I', 'Wakil Bendahara I'],
            'Biro' => ['Kepala Biro Kaderisasi', 'Kepala Biro Advokasi', 'Kepala Biro Keagamaan', 'Kepala Biro Media'],
            'Lembaga Instruktur' => ['Ketua Lembaga', 'Anggota Lembaga', 'Anggota Lembaga'],
            'Lembaga Bantuan Hukum' => ['Ketua Lembaga', 'Anggota Lembaga', 'Anggota Lembaga'],
            'Divisi Perempuan' => ['Ketua Umum', 'Sekretaris Umum', 'Bendahara Umum', 'Wakil Ketua I'],
        ];
        $n = 0;
        $g = 0;
        foreach ($grup as $nama => $jabatan) {
            $g++;
            foreach ($jabatan as $u => $j) {
                $n++;
                Pengurus::create([
                    'grup' => $nama,
                    'urutan_grup' => $g,
                    'urutan' => $u + 1,
                    'nama' => 'Nama Contoh ' . str_pad($n, 2, '0', STR_PAD_LEFT),
                    'jabatan' => $j,
                    'instagram' => $n % 3 === 0 ? null : '@akun.contoh' . $n,
                ]);
            }
        }
    }

    private function kader(): void
    {
        $kom = config('organisasi.komisariat');
        $rayon = config('organisasi.rayon');
        for ($i = 1; $i <= 48; $i++) {
            $m = $i % 10;
            Kader::updateOrCreate(['nim' => '2026' . (1000 + $i * 37)], [
                'nama' => 'Nama Kader ' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'komisariat' => $kom[$i % count($kom)],
                'rayon' => $rayon[($i * 5) % count($rayon)],
                'jenjang' => $m < 5 ? 'Mapaba' : ($m < 8 ? 'PKD' : ($m < 9 ? 'PKL' : 'PKN')),
                'status' => $i % 8 === 0 ? 'alumni' : 'aktif',
            ]);
        }
    }

    private function buku(): void
    {
        Buku::query()->delete();
        $data = [
            ['Judul Buku Contoh Satu', 'Penulis A', 'Penerbit Contoh', 2019, 'Keislaman'],
            ['Pengantar Organisasi Modern', 'Penulis B', 'Penerbit Contoh', 2016, 'Ke-Organisasian'],
            ['Menulis Opini untuk Pemula', 'Penulis C', 'Kolektif Contoh', 2022, 'Teknologi'],
            ['Suara dari Lorong Kota', 'Penulis D', 'Penerbit Contoh', 2014, 'Novel'],
            ['Perempuan dan Ruang Publik', 'Penulis E', 'Penerbit Contoh', 2020, 'Feminisme'],
            ['Fikih Sehari-hari Contoh', 'Penulis F', 'Penerbit Contoh', 2018, 'Keislaman'],
            ['Dasar-dasar Advokasi Kebijakan', 'Penulis G', 'Kolektif Contoh', 2021, 'Ke-Organisasian'],
            ['Digital dan Etika Bermedia', 'Penulis H', 'Penerbit Contoh', 2023, 'Teknologi'],
            ['Jejak Langkah Kader', 'Penulis I', 'Penerbit Contoh', 2017, 'Ke-Organisasian'],
            ['Malam yang Panjang di Kota Kecil', 'Penulis J', 'Penerbit Contoh', 2024, 'Novel'],
        ];
        foreach ($data as [$judul, $penulis, $penerbit, $tahun, $kat]) {
            Buku::create([
                'judul' => $judul, 'penulis' => $penulis, 'penerbit' => $penerbit,
                'tahun' => $tahun, 'kategori' => $kat,
                'deskripsi' => 'Deskripsi singkat koleksi contoh. Teks ini hanya placeholder untuk melihat tata letak halaman detail.',
            ]);
        }
    }
}
