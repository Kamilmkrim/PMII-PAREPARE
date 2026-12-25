<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use PunyaGambar;

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function scopeAkanDatang(Builder $q): Builder
    {
        return $q->whereDate('tanggal', '>=', today());
    }

    public function scopeSelesai(Builder $q): Builder
    {
        return $q->whereDate('tanggal', '<', today());
    }

    public function sudahLewat(): bool
    {
        return $this->tanggal->lt(today());
    }
}
