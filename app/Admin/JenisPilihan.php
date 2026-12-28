<?php

namespace App\Admin;

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use App\Models\Galeri;
use App\Models\Kader;

/** Jenis daftar pilihan yang bisa diatur di menu admin "Kategori & pilihan", dan kolom data yang memakainya. */
class JenisPilihan
{
    public static function all(): array
    {
        return [
            'kategori_artikel' => ['label' => 'Kategori artikel', 'model' => Artikel::class, 'kolom' => 'kategori', 'menu' => 'artikel', 'contoh' => 'Misalnya: OPINI, BERITA'],
            'kategori_agenda' => ['label' => 'Kategori agenda', 'model' => Agenda::class, 'kolom' => 'kategori', 'menu' => 'agenda', 'contoh' => 'Misalnya: Formal, Informal'],
            'kategori_galeri' => ['label' => 'Kategori galeri', 'model' => Galeri::class, 'kolom' => 'kategori', 'menu' => 'galeri', 'contoh' => 'Misalnya: Kaderisasi, Aksi'],
            'kategori_buku' => ['label' => 'Kategori perpustakaan', 'model' => Buku::class, 'kolom' => 'kategori', 'menu' => 'buku', 'contoh' => 'Misalnya: Keislaman, Novel'],
            'komisariat' => ['label' => 'Komisariat', 'model' => Kader::class, 'kolom' => 'komisariat', 'menu' => 'kader', 'contoh' => 'Misalnya: Komisariat IAIN Parepare'],
            'rayon' => ['label' => 'Rayon', 'model' => Kader::class, 'kolom' => 'rayon', 'menu' => 'kader', 'contoh' => 'Misalnya: Rayon FUAD IAIN Parepare', 'induk' => 'komisariat'],
            'jenjang' => ['label' => 'Jenjang kaderisasi', 'model' => Kader::class, 'kolom' => 'jenjang', 'menu' => 'kader', 'contoh' => 'Misalnya: MAPABA, PKD'],
        ];
    }

    public static function get(string $jenis): ?array
    {
        return static::all()[$jenis] ?? null;
    }
}
