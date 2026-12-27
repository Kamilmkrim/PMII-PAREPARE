<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Kode acak sebagai alamat halaman detail (lihat config/alamat.php).
 * Model memakai trait ini dengan konstanta JENIS_KODE: 'artikel', 'agenda', atau 'buku'.
 */
trait PunyaKode
{
    protected static function bootPunyaKode(): void
    {
        static::creating(function ($model) {
            if (empty($model->kode)) {
                $model->kode = static::kodeBaru();
            }
        });
    }

    public static function kodeBaru(): string
    {
        $cadangan = ['artikel' => 10, 'agenda' => 11, 'buku' => 12][static::JENIS_KODE];
        $panjang = (int) config('alamat.panjang.' . static::JENIS_KODE, $cadangan);
        do {
            // Huruf besar, huruf kecil, dan angka. Str::random memakai sumber acak yang aman.
            $kode = Str::random($panjang);
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function getRouteKeyName(): string
    {
        return 'kode';
    }
}
