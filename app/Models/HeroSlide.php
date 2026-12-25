<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use PunyaGambar;

    protected $guarded = [];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /** Slide yang tampil di beranda: aktif, punya foto, urut sesuai kolom urutan. */
    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('aktif', true)->whereNotNull('gambar')->orderBy('urutan')->orderBy('id');
    }
}
