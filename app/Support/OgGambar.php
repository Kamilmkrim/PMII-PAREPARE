<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Gambar pratinjau tautan (og:image) saat link dibagikan ke WhatsApp, Facebook, Telegram, X.
 *
 * Semua platform itu paling cepat dan paling pasti menampilkan JPG 1200x630 yang ringan.
 * Foto unggahan (bisa WebP besar) dipotong ke ukuran itu sekali saja, disimpan di
 * folder og/ di disk media (hosting atau R2), lalu dipakai ulang. Tanpa foto, dipakai gambar bawaan public/ikon/og-default.jpg.
 */
class OgGambar
{
    public const LEBAR = 1200;
    public const TINGGI = 630;

    public static function url(?string $gambar): string
    {
        if ($gambar) {
            try {
                return Media::url(static::buat($gambar));
            } catch (\Throwable) {
                // Gambar rusak atau GD gagal: pakai gambar bawaan.
            }
        }

        return asset('ikon/og-default.jpg') . '?v=2';
    }

    /** Membuat (bila belum ada) versi 1200x630 JPG dari gambar di disk public; mengembalikan jalurnya. */
    public static function buat(string $gambar): string
    {
        $disk = Media::disk();
        $tujuan = 'og/' . md5($gambar) . '-b.jpg'; // akhiran -b: berkas lama (progresif) dibuat ulang
        // Di R2 setiap pengecekan file adalah permintaan jaringan, jadi hasilnya diingat di cache.
        $kunci = 'og-ada:' . Media::nama() . ':' . $tujuan;
        if (Cache::get($kunci)) {
            return $tujuan;
        }
        if ($disk->exists($tujuan)) {
            Cache::forever($kunci, true);

            return $tujuan;
        }
        if (! $disk->exists($gambar)) {
            throw new \RuntimeException('Gambar tidak ditemukan.');
        }

        $src = @imagecreatefromstring($disk->get($gambar));
        if (! $src) {
            throw new \RuntimeException('Gambar tidak bisa dibaca.');
        }
        [$w, $h] = [imagesx($src), imagesy($src)];

        // Potong tengah (cover) ke rasio 1200:630.
        $rasio = static::LEBAR / static::TINGGI;
        if ($w / $h > $rasio) {
            $cw = (int) round($h * $rasio); $ch = $h; $x = (int) (($w - $cw) / 2); $y = 0;
        } else {
            $cw = $w; $ch = (int) round($w / $rasio); $x = 0; $y = (int) (($h - $ch) / 2);
        }
        $dst = imagecreatetruecolor(static::LEBAR, static::TINGGI);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // latar putih untuk PNG transparan
        imagecopyresampled($dst, $src, 0, 0, $x, $y, static::LEBAR, static::TINGGI, $cw, $ch);
        // JPG biasa (baseline), bukan progresif: sebagian pembuat pratinjau tautan gagal membaca JPG progresif.
        imageinterlace($dst, false);

        ob_start();
        imagejpeg($dst, null, 80);
        $disk->put($tujuan, ob_get_clean());
        Cache::forever($kunci, true);
        imagedestroy($src);
        imagedestroy($dst);

        return $tujuan;
    }
}
