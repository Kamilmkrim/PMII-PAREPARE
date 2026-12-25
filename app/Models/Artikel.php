<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use PunyaGambar;

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'tags' => 'array',
        'isi' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function badgeClass(): string
    {
        return 'b-' . str_replace('-', '', strtolower($this->kategori));
    }
}
