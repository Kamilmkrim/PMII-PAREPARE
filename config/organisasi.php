<?php

return [
    'nama' => 'Organisasi Contoh',
    'cabang' => 'Pengurus Cabang Kota Contoh',
    'deskripsi' => 'Organisasi contoh untuk keperluan tampilan dummy. Berkomitmen pada nilai-nilai dasar dan kemajuan bersama.',

    'kontak' => [
        'alamat' => 'Jl. Contoh No. 00, Kota Contoh, Jawa Barat',
        'telepon' => '(000) 0000-0000',
        'email' => 'email@contoh.or.id',
    ],

    // Hero beranda. Ganti 'lead' dan 'motto' dengan teks asli organisasi.
    'hero' => [
        'lead' => 'Ruang kaderisasi, kajian, dan gerakan sosial bagi mahasiswa di Kota Contoh.',
        'motto' => 'Ilmu, Integritas, Aksi',
        // Foto latar hero diatur di panel admin, menu "Slide Hero".
    ],

    'profil' => [
        [
            'tab' => 'Sambutan Ketua',
            'judul' => 'Sambutan Ketua Umum',
            'foto' => ['portrait', 1],
            'isi' => '<p>Selamat datang di website resmi kami. Halaman ini diisi teks contoh untuk menggambarkan sambutan pimpinan organisasi kepada para anggota dan masyarakat.</p><p>Kami berharap website ini menjadi jembatan informasi, kegiatan, dan ruang belajar bagi seluruh kader.</p>',
            'ttd' => 'Nama Ketua Umum<small>Ketua Umum Periode 2026</small>',
        ],
        [
            'tab' => 'Visi & Misi',
            'judul' => 'Visi dan Misi',
            'foto' => ['class', 31],
            'isi' => '<p><strong>Visi:</strong> Terwujudnya pribadi berakhlak, berilmu, dan bertanggung jawab.</p><ul class="checklist"><li>Internalisasi nilai dasar organisasi kepada seluruh kader</li><li>Pengembangan intelektual dan kepemimpinan kader</li><li>Advokasi kebijakan publik yang berpihak pada masyarakat</li><li>Penguatan jejaring dengan komunitas dan lembaga lain</li></ul>',
            'ttd' => null,
        ],
        [
            'tab' => 'Sejarah Singkat',
            'judul' => 'Sejarah Singkat',
            'foto' => ['crowd', 47],
            'isi' => '<p>Organisasi ini lahir dari semangat kebersamaan para mahasiswa dan berkembang menjadi wadah kaderisasi di tingkat kota sejak beberapa dekade lalu.</p><p>Dari kegiatan kajian kecil di sudut kampus, kini kami hadir dengan berbagai program pengembangan kader, advokasi, dan pengabdian masyarakat.</p>',
            'ttd' => null,
        ],
    ],

    'jenjang_kaderisasi' => [
        [
            'kode' => 'Mapaba',
            'nama' => 'Masa Penerimaan Anggota Baru',
            'ringkas' => 'Pengenalan nilai, sejarah, dan tata kelola organisasi.',
            'detail' => 'Tahap awal bagi mahasiswa yang ingin bergabung. Peserta mengenal nilai dasar, sejarah, dan struktur organisasi, lalu resmi menjadi anggota setelah menyelesaikan seluruh materi.',
        ],
        [
            'kode' => 'PKD',
            'nama' => 'Pelatihan Kader Dasar',
            'ringkas' => 'Pendalaman kajian, kepemimpinan, dan kerja kelompok.',
            'detail' => 'Pelatihan untuk anggota yang sudah mengikuti Mapaba. Fokus pada pendalaman kajian, analisis sosial, kepemimpinan, dan kerja kelompok agar anggota siap menjadi kader.',
        ],
        [
            'kode' => 'PKL',
            'nama' => 'Pelatihan Kader Lanjut',
            'ringkas' => 'Penguatan kapasitas kader untuk memimpin program.',
            'detail' => 'Tahap penguatan bagi kader yang aktif di kepengurusan. Materinya meliputi manajemen organisasi, advokasi, dan perancangan program di tingkat cabang.',
        ],
        [
            'kode' => 'PKN',
            'nama' => 'Pelatihan Kader Nasional',
            'ringkas' => 'Tahap tertinggi dengan peserta dari berbagai daerah.',
            'detail' => 'Jenjang tertinggi yang diselenggarakan di tingkat nasional. Peserta berasal dari berbagai daerah dan dipersiapkan untuk peran kepemimpinan yang lebih luas.',
        ],
    ],

    'komisariat' => ['Komisariat A', 'Komisariat B', 'Komisariat C', 'Komisariat D', 'Komisariat E', 'Komisariat F'],
    'rayon' => array_map(fn ($i) => 'Rayon ' . $i, range(1, 12)),
    'jenjang' => ['Mapaba', 'PKD', 'PKL', 'PKN'],

    'kategori_artikel' => ['OPINI', 'BERITA', 'ESAI', 'PUISI'],
    'kategori_agenda' => ['Formal', 'Non-Formal', 'Informal'],
    'kategori_galeri' => ['Kaderisasi', 'Kajian', 'Aksi', 'Organisasi'],
    'kategori_buku' => ['Ke-Organisasian', 'Keislaman', 'Feminisme', 'Teknologi', 'Novel'],
];
