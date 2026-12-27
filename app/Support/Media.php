<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Satu pintu untuk foto unggahan. Disk-nya diatur MEDIA_DISK di .env:
 * "public" menyimpan di hosting (storage/app/public), "r2" menyimpan di Cloudflare R2.
 */
class Media
{
    public static function nama(): string
    {
        return config('filesystems.media', 'public');
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(static::nama());
    }

    /** URL publik sebuah file unggahan; alamat lengkap (http...) dikembalikan apa adanya. */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^https?://#', $path)) {
            return $path;
        }

        return static::disk()->url($path);
    }

    /**
     * Lebar dan tinggi gambar untuk atribut width/height. Di R2 gambar harus diunduh dulu untuk diukur,
     * jadi hasilnya disimpan di cache (nama file unggahan selalu unik, jadi ukurannya tidak pernah berubah).
     *
     * @return array{0: int, 1: int}
     */
    public static function ukuran(?string $path, array $bawaan = [1920, 1080]): array
    {
        if (! $path || preg_match('#^https?://#', $path)) {
            return $bawaan;
        }
        if (static::nama() === 'public') {
            $info = @getimagesize(static::disk()->path($path));

            return $info ? [$info[0], $info[1]] : $bawaan;
        }

        $hasil = \Illuminate\Support\Facades\Cache::rememberForever('media-ukuran:' . md5($path), function () use ($path) {
            try {
                $info = @getimagesizefromstring(static::disk()->get($path));
            } catch (\Throwable) {
                $info = false;
            }

            return $info ? [$info[0], $info[1]] : null;
        });

        return $hasil ?? $bawaan;
    }

    /** Menghapus file unggahan tanpa menggagalkan proses bila penyimpanan sedang bermasalah. */
    public static function hapus(string|array|null $path): void
    {
        $path = array_filter((array) $path);
        if (! $path) {
            return;
        }
        try {
            static::disk()->delete($path);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
