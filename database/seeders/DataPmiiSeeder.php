<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Kader;
use App\Models\Pengurus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data publik PC PMII Kota Parepare, dikumpulkan dari sumber terbuka pada 26 Desember 2026.
 *
 * Artikel berisi ringkasan dengan kata-kata sendiri, bukan salinan. Setiap artikel menyimpan
 * tautan ke tulisan aslinya di kolom 'sumber'. Data yang tidak tersedia di sumber publik
 * (daftar kader, galeri foto, koleksi perpustakaan, agenda mendatang) dikosongkan dan
 * diisi lewat panel admin.
 *
 * Menjalankan seeder ini MENGGANTI semua artikel, agenda, pengurus, kader, galeri, dan buku.
 * Slide hero hanya diisi bila masih kosong.
 */
class DataPmiiSeeder extends Seeder
{
    private const BLOG = 'https://pmii-kota-parepare.odoo.com/blog/';

    public function run(): void
    {
        $this->heroSlide();
        $this->artikel();
        $this->agenda();
        $this->pengurus();

        // Belum ada data publik yang bisa dipakai. Diisi lewat panel admin.
        Kader::query()->delete();
        Buku::query()->delete();
        foreach (Galeri::all() as $g) {
            if ($g->gambar) {
                Storage::disk('public')->delete($g->gambar);
            }
            $g->delete();
        }
    }

    /** Foto stok Unsplash (lihat database/seeders/foto/SUMBER.md). Tidak menimpa slide yang sudah ada. */
    private function heroSlide(): void
    {
        if (HeroSlide::exists()) {
            return;
        }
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
        $pc = 'PMII Parepare';
        $data = [
            // [kategori, ilustrasi, judul, penulis, tanggal, sumber, tags, ringkasan, isi]
            ['BERITA', 'crowd', 'Gelar Aksi di Depan Masjid Terapung, PMII Parepare Evaluasi Dua Tahun Prabowo-Gibran', 'LPM Red Line', '2026-10-21',
                'https://www.lpmredline.com/2026/10/evaluasi-dua-tahun-prabowo-gibran-pmii.html', ['Aksi', 'Kebijakan Publik'],
                'PC PMII Kota Parepare menggelar aksi konsolidasi di depan Masjid Terapung B.J. Habibie dengan enam tuntutan untuk pemerintah pusat.',
                ['PC PMII Kota Parepare menggelar aksi konsolidasi di depan Masjid Terapung B.J. Habibie pada Rabu, 21 Oktober 2026, sebagai evaluasi dua tahun pemerintahan Prabowo-Gibran.',
                 'Aksi ini membawa enam tuntutan, antara lain soal program Makan Bergizi Gratis, Koperasi Desa Merah Putih, krisis ekologi dan ekonomi, gelombang PHK, pendidikan, serta menurunnya kepercayaan publik. Koordinator lapangan aksi adalah Sufriyadi.',
                 'Ketua PC PMII Kota Parepare, Muhammad Irgi Almanugrah, menegaskan bahwa seluruh tuntutan itu sama-sama menjadi prioritas.']],
            ['BERITA', 'outdoor', 'PMII Parepare Turun ke Tiga Titik Kota, Evaluasi Dua Tahun Kabinet Merah Putih', 'Indozone', '2026-10-20',
                'https://news.indozone.id/tau-gak-sih/amp/2486738315/peringati-2-tahun-kabinet-merah-putih-pmii-parepare-gelar-aksi-demo-di-3-lokasi', ['Aksi', 'Kebijakan Publik'],
                'Massa aksi bergerak dari sekretariat cabang menuju gerbang IAIN Parepare, Monumen Cinta Habibie-Ainun, dan berakhir di Patung Kuda Kencana.',
                ['Pengurus Cabang PMII Kota Parepare menggelar unjuk rasa pada 20 Oktober 2026 untuk mengevaluasi dua tahun pemerintahan Prabowo-Gibran. Massa berkumpul di sekretariat PC PMII Parepare sekitar pukul 14.00 WITA.',
                 'Rute aksi melewati tiga titik: gerbang IAIN Parepare di Jalan Poros Parepare-Pinrang, Monumen Cinta Habibie-Ainun di Kecamatan Ujung, dan berakhir di Patung Kuda Kencana, Sumpang Minangae.',
                 'Kritik yang disampaikan mencakup pendidikan dan program unggulan pemerintah, harga energi, daya beli, kebebasan berpendapat, peran militer di ranah sipil, dan lingkungan hidup.']],
            ['BERITA', 'crowd', 'Muhammad Irgi Almanugrah Terpilih Menjadi Ketua PC PMII Parepare 2026–2027', 'Smart News Celebes', '2026-09-28',
                'https://smartnewscelebes.com/2026/09/28/muhammad-irgi-almanugrah-resmi-nahkodai-pmii-parepare-periode-2026-2027/', ['Konfercab', 'Organisasi'],
                'Konferensi Cabang XXV menetapkan Muhammad Irgi Almanugrah sebagai Ketua PC PMII Kota Parepare masa khidmat 2026–2027.',
                ['Konferensi Cabang XXV PMII Kota Parepare menuntaskan seluruh agenda sidang dan memilih Muhammad Irgi Almanugrah sebagai ketua cabang untuk masa khidmat 2026–2027.',
                 'Usai terpilih, Irgi menyebut prioritasnya adalah memperkuat kapasitas internal kader dan mengawal isu-isu kerakyatan di Parepare. Ia juga ingin membangun kerja sama dengan masyarakat dan pemerintah kota, serta menjaga PMII tetap terbuka bagi semua kalangan mahasiswa.']],
            ['BERITA', 'class', 'PMII Komisariat IAIN Parepare Buka Pendaftaran MAPABA 2026', 'LPM Red Line', '2026-09-06',
                'https://www.lpmredline.com/2026/09/pmii-iain-parepare-buka-mapaba-dorong.html', ['MAPABA', 'Kaderisasi', 'IAIN Parepare'],
                'PK PMII IAIN Parepare membuka pendaftaran MAPABA, jenjang pertama kaderisasi PMII, bagi mahasiswa baru.',
                ['Pengurus Komisariat PMII IAIN Parepare membuka pendaftaran Masa Penerimaan Anggota Baru (MAPABA) 2026.',
                 'Panitia menyebut MAPABA sebagai ruang bagi mahasiswa untuk berani menyampaikan pendapat dan berdiskusi. MAPABA adalah jenjang pertama kaderisasi formal PMII sebelum PKD.']],
            ['BERITA', 'portrait', 'Hasdiana Muin, Kader PMII Parepare, Raih Lima Medali di Ajang Nasional', $pc, '2026-02-18',
                self::BLOG . 'berita-2/hasdiana-muin-kader-pmii-parepare-borong-lima-medali-nasional-18', ['Prestasi', 'Kopri'],
                'Ketua Kopri PMII Rayon FUAD IAIN Parepare, Hasdiana Muin, membawa pulang lima medali dari GOSSI 2026 tingkat nasional.',
                ['Hasdiana Muin, Ketua Kopri PMII Rayon FUAD IAIN Parepare, meraih lima medali dalam ajang GOSSI 2026 tingkat nasional.',
                 'Prestasi ini dimuat di blog resmi PC PMII Kota Parepare sebagai contoh kader yang aktif berorganisasi sekaligus berprestasi.']],
            ['OPINI', 'class', 'Ketika Logika dan Empati Bertemu di Tangan Perempuan', $pc, '2025-12-24',
                self::BLOG . 'opini-3/ketika-logika-dan-empati-bertemu-di-tangan-perempuan-16', ['Perempuan', 'Opini'],
                'Tulisan ini berpendapat bahwa kepekaan perasaan adalah kekuatan yang dibutuhkan organisasi yang beragam, bukan kelemahan.',
                ['Penulis menolak anggapan bahwa perasaan membuat perempuan kurang rasional dalam memimpin.',
                 'Menurut tulisan ini, empati justru melengkapi logika dan dibutuhkan dalam organisasi yang anggotanya beragam.']],
            ['OPINI', 'crowd', 'Perempuan Melawan: Menolak Diam di Tengah Zaman yang Berisik', $pc, '2025-12-20',
                self::BLOG . 'opini-3/perempuan-melawan-menolak-diam-di-tengah-zaman-yang-berisik-15', ['Perempuan', 'Media Sosial'],
                'Opini tentang suara perempuan yang kerap tenggelam di tengah riuhnya media sosial.',
                ['Tulisan ini menyoroti bagaimana suara perempuan sering tidak terdengar di tengah kebisingan media sosial.',
                 'Penulis mengajak perempuan untuk tetap bersuara dan tidak memilih diam.']],
            ['OPINI', 'outdoor', 'Nyawa yang Hilang di Jalan Demokrasi', $pc, '2025-08-29',
                self::BLOG . 'opini-3/nyawa-yang-hilang-di-jalan-demokrasi-14', ['Demokrasi', 'Opini'],
                'Refleksi atas insiden demonstrasi yang menewaskan seorang warga dan pertanyaan tentang wajah demokrasi.',
                ['Tulisan ini membahas insiden dalam demonstrasi yang merenggut nyawa seorang warga.',
                 'Penulis mempertanyakan bagaimana demokrasi dijalankan ketika menyampaikan pendapat di jalan bisa berujung pada kematian.']],
            ['OPINI', 'class', 'PMII Lahir dari Dialektika di Forum Resmi, Bukan Mengambil Alih Ruang Kelas Dosen', $pc, '2025-07-30',
                self::BLOG . 'opini-3/pmii-selain-tumbuh-dari-bawah-juga-lahir-dari-dialektika-pada-forum-resmi-bukan-mengambil-alih-ruang-kelas-dosen-13', ['Kaderisasi', 'Kampus'],
                'Penulis menjelaskan bahwa PMII tumbuh dari bawah dan dari dialektika di forum resmi, bukan dengan merebut ruang kelas.',
                ['Tulisan ini menanggapi anggapan bahwa organisasi mahasiswa mengganggu ruang akademik.',
                 'Penulis menegaskan bahwa PMII tumbuh dari bawah dan lahir dari perdebatan gagasan di forum resmi organisasi, bukan dengan mengambil alih ruang kelas dosen.']],
            ['OPINI', 'crowd', 'Bangkitkan Semangat, Berikan Dampak: Mengapa Kita Harus Lebih Aktif di PMII', $pc, '2025-07-02',
                self::BLOG . 'opini-3/bangkitkan-semangat-berikan-dampak-mengapa-kita-harus-lebih-aktif-di-pmii-12', ['Kaderisasi', 'Opini'],
                'Ajakan kepada kader agar lebih aktif di PMII dan memberi dampak nyata.',
                ['Tulisan ini mengajak kader PMII Parepare untuk lebih aktif dalam kegiatan organisasi.',
                 'Menurut penulis, keaktifan kader adalah syarat agar organisasi bisa memberi dampak bagi kampus dan masyarakat.']],
            ['BERITA', 'class', 'PC PMII Parepare Lawan Sikap Intoleran Lewat Diskusi dan Dzikir Tahun Baru Islam 1447 H', $pc, '2025-06-28',
                self::BLOG . 'berita-2/pc-pmii-parepare-perangi-perilaku-intoleran-melalui-diskusi-dan-dzikir-tahun-baru-islam-1447-h-11', ['Keislaman', 'Toleransi'],
                'Peringatan 1 Muharram 1447 H diisi dengan dzikir bersama dan diskusi tentang melawan sikap intoleran.',
                ['PC PMII Kota Parepare memperingati Tahun Baru Islam 1 Muharram 1447 H dengan dzikir bersama dan diskusi.',
                 'Tema diskusi berfokus pada upaya melawan perilaku intoleran di tengah masyarakat.']],
            ['OPINI', 'outdoor', 'Economic Growth Vis a Vis Kiamat Ekologis', $pc, '2025-06-07',
                self::BLOG . 'opini-3/economic-growth-vis-a-vis-kiamat-ekologis-10', ['Ekologi', 'Ekonomi'],
                'Kritik terhadap model pertumbuhan ekonomi yang mengabaikan kerusakan lingkungan.',
                ['Tulisan ini mengkritik cara pandang pembangunan yang hanya mengejar angka pertumbuhan ekonomi.',
                 'Penulis mengingatkan bahwa pertumbuhan yang mengabaikan kerusakan ekologi akan dibayar mahal oleh generasi berikutnya.']],
            ['BERITA', 'crowd', 'Warga PMII Sulsel Peringati Haul ke-9 Prof. Rahman Idrus', $pc, '2025-05-31',
                self::BLOG . 'berita-2/warga-pmii-sulsel-peringati-haul-ke-9-deklarator-independensi-pmii-prof-rahman-idrus-9', ['Haul', 'Sejarah'],
                'Haul ke-9 deklarator independensi PMII, Prof. Rahman Idrus, digelar di Ponpes Zubdatul Asrar NU Kota Parepare.',
                ['Warga PMII se-Sulawesi Selatan memperingati haul ke-9 Prof. Rahman Idrus, salah satu deklarator independensi PMII.',
                 'Kegiatan berlangsung di Pondok Pesantren Zubdatul Asrar NU Kota Parepare.']],
            ['OPINI', 'class', 'Antara Warisan dan Inovasi: Relevansi Ijtihad di Era Modern', $pc, '2025-04-27',
                self::BLOG . 'opini-3/antara-warisan-dan-inovasi-relevansi-ijtihad-di-era-modern-8', ['Keislaman', 'Ijtihad'],
                'Pembahasan tentang peran ijtihad dalam menjawab persoalan hukum Islam di zaman modern.',
                ['Tulisan ini membahas ketegangan antara tradisi keilmuan Islam dan kebutuhan untuk menjawab persoalan baru.',
                 'Penulis berpendapat ijtihad tetap relevan sebagai jalan tengah antara menjaga warisan dan berinovasi.']],
            ['OPINI', 'class', 'Jalan Panjang Epistemologi Mahasiswa Era Artifisial', $pc, '2025-04-25',
                self::BLOG . 'opini-3/jalan-panjang-epistemologi-mahasiswa-era-artifisial-7', ['Intelektual', 'Teknologi'],
                'Pentingnya logika, epistemologi, dan kepemimpinan bagi mahasiswa di tengah era kecerdasan buatan.',
                ['Tulisan ini mengajak mahasiswa untuk memperkuat cara berpikir di tengah kemudahan teknologi.',
                 'Menurut penulis, logika, epistemologi, dan kepemimpinan adalah bekal yang tidak bisa digantikan mesin.']],
            ['BERITA', 'class', 'Peringati Hari Kartini, Kopri PMII Rayon Tarbiyah IAIN Parepare Gelar Dialog', $pc, '2025-04-23',
                self::BLOG . 'berita-2/peringati-hari-kartini-kopri-pmii-rayon-tarbiyah-komisariat-iain-parepare-gelar-dialog-6', ['Kopri', 'Perempuan'],
                'Kopri Rayon Tarbiyah Komisariat IAIN Parepare menggelar dialog untuk memperingati Hari Kartini.',
                ['Korps PMII Putri (Kopri) Rayon Tarbiyah Komisariat IAIN Parepare menggelar dialog dalam rangka Hari Kartini.',
                 'Kegiatan ini menjadi ruang bagi kader perempuan untuk membicarakan peran perempuan hari ini.']],
            ['OPINI', 'portrait', 'Rahim yang Subur, Pikiran yang Terbelenggu: Fenomena Remaja di Era Viralitas', $pc, '2025-04-22',
                self::BLOG . 'opini-3/rahim-yang-subur-pikiran-yang-terbelenggu-fenomena-remaja-di-era-viralitas-kajian-dekonstruksi-realitas-yang-tersimulasi-5', ['Remaja', 'Media Sosial'],
                'Kajian tentang fenomena remaja di era viral dengan kerangka dekonstruksi realitas yang tersimulasi.',
                ['Tulisan ini mengkaji perilaku remaja yang dibentuk oleh budaya viral di media sosial.',
                 'Penulis memakai kerangka dekonstruksi untuk membedakan realitas dengan citra yang disimulasikan layar.']],
            ['OPINI', 'class', 'PMII Sebagai Laboratorium Intelektual', 'Agung Arra, S.Sos.', '2025-04-21',
                self::BLOG . 'opini-3/pmii-sebagai-laboratorium-intelektual-4', ['Intelektual', 'Kaderisasi'],
                'Ketua PC PMII Parepare 2025–2026 mengajak PMII menjadi ruang eksperimen dan produksi gagasan.',
                ['Agung Arra, Ketua PC PMII Parepare masa khidmat 2025–2026, mengajak PMII menjadikan dirinya laboratorium intelektual: tempat gagasan diuji dan diproduksi.',
                 'Ia merujuk pada Mahbub Djunaidi, Galileo, dan Gramsci, serta menyebut tantangan yang dihadapi: kesibukan struktural, polarisasi, dan pragmatisme.']],
            ['BERITA', 'crowd', 'Konfercab XXIV: Agung Arra dan Hajrawati Terpilih secara Aklamasi', 'Maupa.id', '2025-03-25',
                'https://maupa.id/usai-konfercab-lahirlah-wajah-baru-pmii-parepare/', ['Konfercab', 'Organisasi', 'Kopri'],
                'Konfercab XXIV PMII Parepare pada 22–23 Maret 2025 memilih Agung Arra sebagai ketua cabang dan Hajrawati sebagai Ketua Kopri.',
                ['Konferensi Cabang ke-24 PMII Parepare digelar pada 22–23 Maret 2025 di Balai Ainun Habibie dan Kantor NU Parepare dengan tema transformasi gerakan dan penguatan sinergi.',
                 'Agung Arra terpilih sebagai ketua cabang dan Hajrawati sebagai Ketua Kopri, keduanya secara aklamasi karena masing-masing menjadi satu-satunya kandidat yang lolos berkas. Ketua panitia Konfercab adalah Muhammad Irgi Almanugrah.',
                 'Kegiatan ini dirangkai dengan temu kader dan alumni serta buka puasa bersama. Agung menekankan pembenahan kaderisasi di semua tingkat, dari cabang sampai rayon.']],
            ['BERITA', 'class', 'Kawal Kaderisasi, Ketua PC PMII Parepare Buka PKD PK PMII IAIN Parepare', $pc, '2024-07-22',
                self::BLOG . 'berita-2/kawal-kaderisasi-ketua-pc-pmii-parepare-buka-kegiatan-pkd-pk-pmii-komisariat-iain-parepare-2', ['PKD', 'Kaderisasi', 'IAIN Parepare'],
                'Ketua PC PMII Parepare membuka Pelatihan Kader Dasar yang diselenggarakan Komisariat IAIN Parepare.',
                ['Ketua PC PMII Kota Parepare membuka Pelatihan Kader Dasar (PKD) yang diselenggarakan Pengurus Komisariat PMII IAIN Parepare.',
                 'PKD adalah jenjang kaderisasi formal kedua setelah MAPABA.']],
            ['BERITA', 'class', 'Ketua PC PMII Parepare Buka SIG ke-7 Kopri Komisariat IAIN Parepare', $pc, '2024-05-11',
                self::BLOG . 'berita-2/ketua-pc-pmii-parepare-buka-kegiatan-sig-ke-7-kopri-pmii-komisariat-iain-parepare-1', ['Kopri', 'Kaderisasi'],
                'Sekolah Islam Gender ke-7 yang digelar Kopri Komisariat IAIN Parepare resmi dibuka oleh Ketua PC PMII Parepare.',
                ['Kopri PMII Komisariat IAIN Parepare menggelar Sekolah Islam Gender (SIG) ke-7.',
                 'Kegiatan dibuka oleh Ketua PC PMII Kota Parepare sebagai bagian dari kaderisasi khusus bagi kader perempuan.']],
        ];

        Artikel::query()->delete();
        foreach ($data as [$kat, $foto, $judul, $penulis, $tgl, $sumber, $tags, $ringkas, $isi]) {
            Artikel::create([
                'slug' => Str::slug($judul), 'kategori' => $kat, 'foto' => $foto, 'judul' => $judul,
                'penulis' => $penulis, 'sumber' => $sumber, 'tanggal' => $tgl,
                'ringkasan' => $ringkas, 'tags' => $tags, 'isi' => $isi,
            ]);
        }
    }

    /** Kegiatan yang tanggal dan tempatnya tercatat di pemberitaan. Agenda mendatang diisi lewat admin. */
    private function agenda(): void
    {
        Agenda::query()->delete();
        $data = [
            ['2026-10-21', 'Informal', 'crowd', 'Aksi Konsolidasi Evaluasi Dua Tahun Prabowo-Gibran', 'PC PMII Kota Parepare', 'Depan Masjid Terapung B.J. Habibie, Parepare', 'Tidak tercatat',
                "Aksi konsolidasi dengan enam tuntutan: Makan Bergizi Gratis, Koperasi Desa Merah Putih, krisis ekologi dan ekonomi, PHK, pendidikan, dan kepercayaan publik.\n\nSumber: LPM Red Line, 21 Oktober 2026."],
            ['2026-10-20', 'Informal', 'outdoor', 'Aksi Evaluasi Dua Tahun Kabinet Merah Putih', 'PC PMII Kota Parepare', 'Sekretariat PC PMII, lalu gerbang IAIN Parepare, Monumen Cinta Habibie-Ainun, dan Patung Kuda Kencana', '14.00 WITA',
                "Massa berkumpul di sekretariat cabang lalu bergerak ke tiga titik kota.\n\nSumber: Indozone, 20 Oktober 2026."],
            ['2025-03-22', 'Formal', 'crowd', 'Konferensi Cabang XXIV PMII Kota Parepare', 'PC PMII Kota Parepare', 'Balai Ainun Habibie dan Kantor NU Parepare', '22–23 Maret',
                "Konfercab dua hari yang memilih Agung Arra sebagai ketua cabang dan Hajrawati sebagai Ketua Kopri masa khidmat 2025–2026. Dirangkai dengan temu kader, alumni, dan buka puasa bersama.\n\nSumber: Maupa.id, 25 Maret 2025."],
        ];
        foreach ($data as [$tgl, $kat, $foto, $judul, $oleh, $lokasi, $waktu, $desk]) {
            Agenda::create([
                'tanggal' => $tgl, 'kategori' => $kat, 'foto' => $foto, 'judul' => $judul,
                'penyelenggara' => $oleh, 'lokasi' => $lokasi, 'waktu' => $waktu, 'deskripsi' => $desk,
            ]);
        }
    }

    /**
     * Nama yang tercantum di sumber publik. Struktur lengkap 2026–2027 belum dipublikasikan,
     * jadi pengurus inti 2025–2026 dari profil resmi tetap ditampilkan dengan label periodenya.
     */
    private function pengurus(): void
    {
        Pengurus::query()->delete();
        $grup = [
            'Ketua Cabang 2026–2027' => [
                ['Muhammad Irgi Almanugrah', 'Ketua Cabang'],
            ],
            'Pengurus Inti 2025–2026' => [
                ['Agung Arra', 'Ketua Umum'],
                ['Muhammad Royyan Duntu', 'Sekretaris Umum'],
                ['Muh. Renaldi', 'Bendahara Umum'],
                ['Rieyandy Aries', 'Ketua I Bidang Kaderisasi'],
            ],
            'Kopri 2025–2026' => [
                ['Hajrawati', 'Ketua Kopri'],
            ],
        ];
        $g = 0;
        foreach ($grup as $nama => $anggota) {
            $g++;
            foreach ($anggota as $u => [$orang, $jabatan]) {
                Pengurus::create([
                    'grup' => $nama, 'urutan_grup' => $g, 'urutan' => $u + 1,
                    'nama' => $orang, 'jabatan' => $jabatan, 'instagram' => null,
                ]);
            }
        }
    }
}
