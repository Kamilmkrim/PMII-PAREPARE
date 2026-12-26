<?php

/*
 * Data organisasi PC PMII Kota Parepare.
 *
 * Sumber (diambil 26 Desember 2026):
 * - Profil resmi: https://pmii-kota-parepare.odoo.com/about-us
 * - Konfercab XXV: https://smartnewscelebes.com/2026/09/28/muhammad-irgi-almanugrah-resmi-nahkodai-pmii-parepare-periode-2026-2027/
 * - Konfercab XXIV: https://maupa.id/usai-konfercab-lahirlah-wajah-baru-pmii-parepare/
 * Tujuan, tri motto, dan jenjang kaderisasi mengikuti ketentuan PMII secara nasional.
 * Perbarui file ini bila ada data resmi yang berubah.
 */

return [
    'nama' => 'PMII Kota Parepare',
    'inisial' => 'P',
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
        // Foto latar hero diatur di panel admin, menu "Slide Hero".
    ],

    'profil' => [
        [
            'tab' => 'Ketua Cabang',
            'judul' => 'Ketua Cabang 2026–2027',
            'foto' => ['crowd', 1],
            'isi' => '<p>Muhammad Irghi Almanugrah terpilih sebagai Ketua PC PMII Kota Parepare masa khidmat 2026–2027 melalui Konferensi Cabang XXV pada September 2026. Pada Konfercab sebelumnya (Maret 2025) ia menjadi ketua panitia.</p><p>Dalam pemberitaan usai terpilih, ia menyebut tiga arah kerja: memperkuat kapasitas kader, mengawal isu kerakyatan di Parepare, dan membangun kerja sama dengan masyarakat serta pemerintah kota.</p>',
            'ttd' => 'Muhammad Irghi Almanugrah<small>Ketua PC PMII Kota Parepare 2026–2027</small>',
        ],
        [
            'tab' => 'Visi & Misi',
            'judul' => 'Visi dan Misi',
            'foto' => ['class', 31],
            'isi' => '<p><strong>Visi:</strong> terbentuknya pribadi muslim Indonesia yang bertakwa kepada Allah SWT, berbudi luhur, berilmu, cakap, dan bertanggung jawab dalam mengamalkan ilmunya, serta komitmen memperjuangkan cita-cita kemerdekaan Indonesia.</p><p><strong>Misi:</strong></p><ul class="checklist"><li>Memperkuat kapasitas dan kaderisasi anggota di setiap komisariat dan rayon</li><li>Mengawal isu-isu kerakyatan di Kota Parepare</li><li>Membangun kerja sama dengan masyarakat dan pemerintah kota</li><li>Menjaga PMII tetap terbuka bagi semua kalangan mahasiswa</li></ul><p class="profil-catatan">Visi mengikuti tujuan PMII dalam AD/ART. Misi disusun dari arah kerja Ketua Cabang 2026–2027 yang disampaikan usai Konfercab XXV.</p>',
            'ttd' => null,
        ],
        [
            'tab' => 'Sejarah Singkat',
            'judul' => 'Sejarah Singkat',
            'foto' => ['crowd', 47],
            'isi' => '<p>PMII berdiri pada 17 April 1960 di Surabaya, dengan Mahbub Djunaidi sebagai ketua umum pertama. Organisasi ini tumbuh menjadi salah satu organisasi mahasiswa Islam terbesar di Indonesia.</p><p>Di Parepare, PMII hadir melalui Pengurus Cabang yang kini membawahi 4 komisariat dan 4 rayon, termasuk Komisariat IAIN Parepare. Konfercab XXIV pada 22–23 Maret 2025 memilih Agung Arra sebagai ketua cabang dan Hajrawati sebagai Ketua Kopri. Konfercab XXV pada September 2026 memilih Muhammad Irghi Almanugrah.</p>',
            'ttd' => null,
        ],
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
