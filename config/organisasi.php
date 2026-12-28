<?php

/*
 * Data organisasi PC PMII Kota Parepare.
 *
 * Sumber (diambil 26 Desember 2026):
 * - Profil resmi: https://pmii-kota-parepare.odoo.com/about-us
 * - Konfercab XXV: https://smartnewscelebes.com/2026/09/28/muhammad-irgi-almanugrah-resmi-nahkodai-pmii-parepare-periode-2026-2027/
 * - Konfercab XXIV: https://maupa.id/usai-konfercab-lahirlah-wajah-baru-pmii-parepare/
 * Tujuan, tri motto, dan jenjang kaderisasi mengikuti ketentuan PMII secara nasional.
 * Ini nilai BAWAAN. Teks dan gambar yang diubah di admin (menu "Teks & gambar situs") disimpan di tabel
 * pengaturans dan menimpa nilai di sini, jadi admin tidak perlu menyentuh file ini.
 * Teks berformat (isi profil) memakai format sederhana: baris kosong = paragraf baru, "- " = daftar,
 * **teks** = tebal, "> " di awal paragraf = catatan kecil.
 */

return [
    'nama' => 'PMII Kota Parepare',
    // Domain email akun kader yang dibuat otomatis setelah divalidasi, misalnya muhammadrizal@pmiiparepare.id.
    'domain_email' => 'pmiiparepare.id',
    'inisial' => 'P',
    // Gambar logo yang diunggah lewat admin (jalur di storage publik). Kosong = logo PMII bawaan di public/ikon.
    'logo' => null,
    'cabang' => 'Pengurus Cabang Pergerakan Mahasiswa Islam Indonesia Kota Parepare',
    'cabang_singkat' => 'Pengurus Cabang Kota Parepare',
    'kota' => 'Kota Parepare',
    'deskripsi' => 'Pengurus Cabang Pergerakan Mahasiswa Islam Indonesia (PMII) Kota Parepare, Sulawesi Selatan. Wadah kaderisasi, kajian, dan gerakan mahasiswa.',

    'kontak' => [
        'alamat' => 'Jl. H. A. M. Arsyad No. 22, Bukit Harapan, Soreang, Parepare, Sulawesi Selatan 91131',
        'peta' => 'https://maps.app.goo.gl/Sw2paBLnjTxDHG776',
        'telepon' => '+62 852-5673-1691',
        'email' => 'pmiiparepare.official@gmail.com',
    ],

    'sosial' => [
        ['facebook', 'Facebook', 'https://www.facebook.com/profile.php?id=61575085155646'],
        ['instagram', 'Instagram', 'https://www.instagram.com/pmiiparepareofficial'],
        ['youtube', 'YouTube', 'https://www.youtube.com/@PMIIParepare'],
        ['tiktok', 'TikTok', 'https://www.tiktok.com/@pmii.parepare'],
    ],

    'hero' => [
        'lead' => 'Ruang kaderisasi, kajian, dan gerakan mahasiswa Islam di kampus-kampus Kota Parepare.',
        'motto' => 'Dzikir, Fikir, Amal Sholeh',
        'tombol_agenda' => 'Lihat agenda terdekat',
        'tombol_jadwal' => 'Lihat jadwal kegiatan',
        'tombol_profil' => 'Profil dan sejarah',
        // Foto latar hero diatur di panel admin, menu "Slide Hero".
    ],

    'profil' => [
        [
            'tab' => 'Ketua Cabang',
            'judul' => 'Ketua Cabang 2026–2027',
            'foto' => ['crowd', 1],
            'isi' => "Muhammad Irghi Almanugrah terpilih sebagai Ketua PC PMII Kota Parepare masa khidmat 2026–2027 melalui Konferensi Cabang XXV pada September 2026. Pada Konfercab sebelumnya (Maret 2025) ia menjadi ketua panitia.\n\nDalam pemberitaan usai terpilih, ia menyebut tiga arah kerja: memperkuat kapasitas kader, mengawal isu kerakyatan di Parepare, dan membangun kerja sama dengan masyarakat serta pemerintah kota.",
            'ttd' => 'Muhammad Irghi Almanugrah',
            'ttd_jabatan' => 'Ketua PC PMII Kota Parepare 2026–2027',
            'gambar' => null,
        ],
        [
            'tab' => 'Visi & Misi',
            'judul' => 'Visi dan Misi',
            'foto' => ['class', 31],
            // Tanpa foto unggahan, tab ini menampilkan logo di panel biru muda: 'lebar' = logo PC PMII Kota Parepare
            // (versi latar terang), 'perisai' = perisai PMII. Berkasnya di public/ikon.
            'logo' => 'lebar',
            'isi' => "**Visi:** terbentuknya pribadi muslim Indonesia yang bertakwa kepada Allah SWT, berbudi luhur, berilmu, cakap, dan bertanggung jawab dalam mengamalkan ilmunya, serta komitmen memperjuangkan cita-cita kemerdekaan Indonesia.\n\n**Misi:**\n- Memperkuat kapasitas dan kaderisasi anggota di setiap komisariat dan rayon\n- Mengawal isu-isu kerakyatan di Kota Parepare\n- Membangun kerja sama dengan masyarakat dan pemerintah kota\n- Menjaga PMII tetap terbuka bagi semua kalangan mahasiswa\n\n> Visi mengikuti tujuan PMII dalam AD/ART. Misi disusun dari arah kerja Ketua Cabang 2026–2027 yang disampaikan usai Konfercab XXV.",
            'ttd' => null,
            'ttd_jabatan' => null,
            'gambar' => null,
        ],
        [
            'tab' => 'Sejarah Singkat',
            'judul' => 'Sejarah Singkat',
            'foto' => ['crowd', 47],
            'logo' => 'perisai',
            'isi' => "PMII berdiri pada 17 April 1960 di Surabaya, dengan Mahbub Djunaidi sebagai ketua umum pertama. Organisasi ini tumbuh menjadi salah satu organisasi mahasiswa Islam terbesar di Indonesia.\n\nDi Parepare, PMII hadir melalui Pengurus Cabang yang kini membawahi 4 komisariat dan 4 rayon, termasuk Komisariat IAIN Parepare. Konfercab XXIV pada 22–23 Maret 2025 memilih Agung Arra sebagai ketua cabang dan Hajrawati sebagai Ketua Kopri. Konfercab XXV pada September 2026 memilih Muhammad Irghi Almanugrah.",
            'ttd' => null,
            'ttd_jabatan' => null,
            'gambar' => null,
        ],
    ],

    // Judul dan teks bagian-bagian beranda. ":komisariat" dan ":kota" diganti otomatis dengan angkanya.
    'beranda' => [
        'profil_label' => 'Profil Organisasi',
        'profil_judul' => 'Mengenal Kami Lebih Dekat',
        'jaringan_label' => 'Jaringan kader',
        'jaringan_judul' => 'Satu cabang, :komisariat komisariat',
        'jaringan_teks' => 'Kader PMII berhimpun di komisariat dan rayon di kampus-kampus :kota. Jumlah komisariat dan rayon mengikuti profil resmi PC PMII Kota Parepare.',
        'kabar_label' => 'Kabar Terbaru',
        'kabar_judul' => 'Kabar Pergerakan',
        'kabar_tombol' => 'Lihat semua artikel',
        'agenda_label' => 'Jadwal',
        'agenda_judul' => 'Agenda Mendatang',
        'agenda_tombol' => 'Lihat semua agenda',
        'agenda_kosong' => 'Belum ada agenda mendatang.',
        'jenjang_label' => 'Jenjang',
        'jenjang_judul' => 'Jenjang Kaderisasi',
        'jenjang_teks' => 'Empat tahap pembentukan kader yang dirancang bertahap, dari pengenalan hingga tingkat nasional.',
        'galeri_label' => 'Dokumentasi',
        'galeri_judul' => 'Galeri Pilihan',
        'galeri_tombol' => 'Buka galeri',
        'galeri_kosong' => 'Dokumentasi kegiatan belum diunggah.',
        'cta_label' => 'Bergabung',
        'cta_judul' => 'Jadilah Bagian dari Pergerakan',
        'cta_teks' => 'Ikuti kaderisasi, kajian, dan kegiatan sosial bersama kami. Informasi pendaftaran akan diumumkan melalui agenda.',
        'cta_tombol' => 'Lihat Agenda',
    ],

    // Kepala tiap halaman: judul, teks pengantar, dan gambar latar (kosong = ilustrasi).
    'halaman' => [
        'blog' => ['judul' => 'Blog & Artikel', 'teks' => 'Berita, artikel, dan tulisan terbaru dari Pengurus Cabang.', 'gambar' => null],
        'agenda' => ['judul' => 'Agenda Kegiatan', 'teks' => 'Daftar kegiatan Pengurus Cabang, lengkap dengan kategori dan status.', 'gambar' => null],
        'galeri' => ['judul' => 'Galeri Dokumentasi', 'teks' => 'Dokumentasi kegiatan kaderisasi, kajian, dan aksi organisasi.', 'gambar' => null],
        'pengurus' => ['judul' => 'Struktur Pengurus', 'teks' => 'Susunan Pengurus Cabang PMII Kota Parepare masa khidmat 2026–2027. Klik nama atau foto untuk melihat profil.', 'gambar' => null],
        'kader' => ['judul' => 'Data Kader', 'teks' => 'Basis data kader Pengurus Cabang Pergerakan Mahasiswa Islam Indonesia Kota Parepare. Halaman ini hanya untuk pengurus yang sudah masuk.', 'gambar' => null],
        'perpus' => ['judul' => 'Perpustakaan', 'teks' => 'Koleksi buku dan bacaan yang dapat diakses oleh seluruh kader.', 'gambar' => null],
        'isi_kader' => ['judul' => 'Formulir Data Kader', 'teks' => 'Isi biodata Anda untuk basis data kader PC PMII Kota Parepare. Data diperiksa pengurus sebelum masuk ke database.', 'gambar' => null],
        'kader_saya' => ['judul' => 'Ubah Data Pribadi', 'teks' => 'Perbarui biodata dan jenjang kaderisasi Anda sebagai kader PC PMII Kota Parepare.', 'gambar' => null],
    ],

    'login' => [
        'judul' => 'Masuk ke Akun Anda',
        'teks' => 'Gunakan akun kader untuk mengakses layanan.',
        'gambar_judul' => 'Satu akun untuk seluruh layanan kader.',
        'gambar_teks' => 'Data kader, perpustakaan, dan agenda dalam satu tempat.',
        // Kosong = logo PC PMII Kota Parepare (public/ikon/logo-pmii-lebar.webp) di atas latar hitam.
        'gambar' => null,
        // Popup "Lupa password?": menampilkan pengurus biro yang mengatur ulang password.
        'lupa_judul' => 'Lupa password?',
        'lupa_teks' => 'Password akun diatur ulang oleh Biro Pengembangan Media dan Informasi. Hubungi salah satu pengurus di bawah dan sebutkan email akun Anda.',
        'lupa_biro' => 'Biro Pengembangan Media dan Informasi',
    ],

    'jenjang_kaderisasi' => [
        [
            'kode' => 'MAPABA',
            'nama' => 'Masa Penerimaan Anggota Baru',
            'ringkas' => 'Pintu masuk mahasiswa menjadi anggota PMII.',
            'detail' => 'Tahap awal bagi mahasiswa yang ingin bergabung. Peserta mengenal nilai dasar, sejarah, dan struktur PMII. Di Parepare, MAPABA diselenggarakan oleh komisariat, misalnya PK PMII IAIN Parepare.',
        ],
        [
            'kode' => 'PKD',
            'nama' => 'Pelatihan Kader Dasar',
            'ringkas' => 'Pendalaman kajian, analisis sosial, dan kepemimpinan.',
            'detail' => 'Pelatihan bagi anggota yang sudah mengikuti MAPABA. Fokusnya pendalaman kajian, analisis sosial, kepemimpinan, dan kerja kelompok agar anggota siap menjadi kader.',
        ],
        [
            'kode' => 'PKL',
            'nama' => 'Pelatihan Kader Lanjut',
            'ringkas' => 'Penguatan kader untuk memimpin di tingkat cabang.',
            'detail' => 'Tahap penguatan bagi kader yang aktif di kepengurusan. Materinya meliputi manajemen organisasi, advokasi, dan perancangan program.',
        ],
        [
            'kode' => 'PKN',
            'nama' => 'Pelatihan Kader Nasional',
            'ringkas' => 'Jenjang tertinggi yang diselenggarakan PB PMII.',
            'detail' => 'Jenjang tertinggi yang diselenggarakan di tingkat nasional. Peserta berasal dari berbagai cabang dan dipersiapkan untuk peran kepemimpinan yang lebih luas.',
        ],
    ],

    // Jumlah resmi menurut profil PC PMII Parepare. Nama yang belum tercantum di sumber publik
    // belum dimasukkan: tambahkan ke daftar 'komisariat' dan 'rayon' di bawah bila sudah pasti.
    'jumlah_komisariat' => 4,
    'jumlah_rayon' => 4,
    'komisariat' => ['Komisariat IAIN Parepare'],
    'rayon' => ['Rayon FUAD IAIN Parepare', 'Rayon Tarbiyah IAIN Parepare', 'Rayon FEBI IAIN Parepare'],
    'jenjang' => ['MAPABA', 'PKD', 'PKL', 'PKN'],

    'kategori_artikel' => ['OPINI', 'BERITA', 'ESAI', 'PUISI'],
    'kategori_agenda' => ['Formal', 'Non-Formal', 'Informal'],
    'kategori_galeri' => ['Kaderisasi', 'Kajian', 'Aksi', 'Organisasi'],
    'kategori_buku' => ['Ke-Organisasian', 'Keislaman', 'Feminisme', 'Teknologi', 'Novel'],
];
