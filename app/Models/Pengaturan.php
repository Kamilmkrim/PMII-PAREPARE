<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Satu teks atau gambar situs yang diubah admin. Nilainya menimpa config/organisasi.php
 * (kunci "hero.lead" menimpa config('organisasi.hero.lead')), jadi semua view tetap membaca config().
 */
class Pengaturan extends Model
{
    protected $guarded = [];

    /** Dipanggil di AppServiceProvider::boot(). Aman bila tabel belum ada (sebelum migrasi). */
    public static function terapkan(): void
    {
        try {
            if (! Schema::hasTable('pengaturans')) {
                return;
            }
            foreach (static::pluck('nilai', 'kunci') as $kunci => $nilai) {
                config()->set('organisasi.' . $kunci, $nilai);
            }
        } catch (Throwable) {
            // Database belum siap (misalnya saat instalasi): pakai nilai bawaan config.
        }
    }
}
