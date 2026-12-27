<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Wilayah administrasi Indonesia (provinsi sampai kelurahan/desa), kode bertitik sesuai Kepmendagri. */
class Wilayah extends Model
{
    protected $primaryKey = 'kode';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    /**
     * Nama keempat tingkat untuk satu kode kelurahan/desa, atau null bila kode tidak sah.
     *
     * @return array{provinsi: string, kabupaten: string, kecamatan: string, kelurahan: string}|null
     */
    public static function rincian(?string $kodeDesa): ?array
    {
        if (! $kodeDesa || ! preg_match('/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/', $kodeDesa)) {
            return null;
        }
        $p = explode('.', $kodeDesa);
        $kode = [$p[0], "$p[0].$p[1]", "$p[0].$p[1].$p[2]", $kodeDesa];
        $nama = static::whereIn('kode', $kode)->pluck('nama', 'kode');
        if ($nama->count() !== 4) {
            return null;
        }

        return ['provinsi' => $nama[$kode[0]], 'kabupaten' => $nama[$kode[1]], 'kecamatan' => $nama[$kode[2]], 'kelurahan' => $nama[$kode[3]]];
    }
}
