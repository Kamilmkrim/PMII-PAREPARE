<?php

/*
| Alamat halaman berupa kode acak, supaya alamat situs tidak bisa ditebak (misalnya /pengurus jadi /iu9xZyfY).
| Hanya /login yang tetap terbaca.
|
| - Halaman utama: kode tetap 8 karakter di bawah. JANGAN diganti setelah situs dipakai, karena tautan
|   yang sudah dibagikan ke WhatsApp/Telegram ikut berubah dan mati.
| - Halaman detail: tiap artikel, agenda, dan buku punya kode acak sendiri di kolom `kode` yang dibuat otomatis.
|   Panjang kodenya dibedakan (artikel 10, agenda 11, buku 12) supaya rutenya tidak bertabrakan.
| - Admin: kodenya TIDAK ditulis di sini karena repo ini publik. Isi ALAMAT_ADMIN di file .env server
|   (deploy.sh membuatkannya otomatis, 14 karakter, bila belum ada). Panjangnya jangan 8, 10, 11, atau 12
|   karakter supaya tidak bertabrakan dengan kode halaman. Tanpa nilai itu, admin tetap di /admin.
| - Alamat lama (/pengurus, /blog/judul-artikel, dan seterusnya) dialihkan otomatis ke alamat baru,
|   kecuali /admin, supaya alamat admin tidak terbongkar.
*/

return [
    'halaman' => [
        'pengurus' => 'iu9xZyfY',
        'galeri' => 'HR8rSt8S',
        'agenda' => 's9lHZCtc',
        'blog' => 'WqTmcJHJ',
        'kader' => 'kcbZ29rz',
        'perpus' => 'PU68FKqQ',
        'isi_kader' => 'dGq3vMqp',
    ],

    'panjang' => [
        'artikel' => 10,
        'agenda' => 11,
        'buku' => 12,
    ],

    'admin' => env('ALAMAT_ADMIN') ?: 'admin',
];
