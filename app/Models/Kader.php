<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Kader PC PMII Kota Parepare. Status "aktif" tampil di halaman Data Kader;
 * "menunggu" berasal dari formulir publik dan belum diperiksa admin.
 *
 * Keanggotaan "kader" (kader aktif) mengisi komisariat, rayon, dan jenjang kaderisasi formal/informal;
 * "alumni" cukup tahun MAPABA dan nomor WhatsApp.
 */
class Kader extends Model
{
    public const STATUS = ['aktif' => 'Aktif', 'menunggu' => 'Menunggu verifikasi'];

    public const KEANGGOTAAN = ['kader' => 'Kader aktif', 'alumni' => 'Alumni'];

    protected $guarded = [];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tahun_mapaba' => 'integer',
        'jenjang_formal' => 'array',
        'jenjang_informal' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Kader $k) {
            if ($k->keanggotaan === 'alumni') {
                // Alumni tidak memakai isian kaderisasi aktif.
                $k->fill(['komisariat' => null, 'rayon' => null, 'jenjang' => null, 'jenjang_formal' => null,
                    'jenjang_informal' => null, 'sosmed' => null, 'hobi' => null, 'minat_bakat' => null, 'motto' => null]);

                return;
            }

            // Jenjang formal disimpan urut sesuai daftar resmi; kolom "jenjang" = yang tertinggi, untuk saringan Data Kader.
            $urutan = Pilihan::daftar('jenjang');
            $formal = array_values(array_intersect($urutan, (array) $k->jenjang_formal));
            $k->jenjang_formal = $formal ?: null;
            $k->jenjang = $formal ? end($formal) : null;
            $informal = collect((array) $k->jenjang_informal)->map(fn ($j) => trim((string) $j))->filter()->unique()->values()->all();
            $k->jenjang_informal = $informal ?: null;
        });
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /** Ringkasan jenjang untuk tabel: "Alumni", jenjang formal tertinggi, atau pelatihan informal pertama. */
    public function jenjangRingkas(): string
    {
        if ($this->keanggotaan === 'alumni') {
            return 'Alumni';
        }

        return $this->jenjang ?: (collect($this->jenjang_informal)->first() ?? '–');
    }
}
