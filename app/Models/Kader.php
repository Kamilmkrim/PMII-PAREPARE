<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Kader PC PMII Kota Parepare. Status "aktif" tampil di halaman Data Kader;
 * "menunggu" berasal dari formulir publik dan belum diperiksa admin.
 */
class Kader extends Model
{
    public const STATUS = ['aktif' => 'Aktif', 'menunggu' => 'Menunggu verifikasi'];

    protected $guarded = [];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tahun_mapaba' => 'integer',
    ];

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
