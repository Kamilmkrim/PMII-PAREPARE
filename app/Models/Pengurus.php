<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    use PunyaGambar;

    protected $table = 'pengurus';

    protected $guarded = [];

    /** Dua huruf awal nama untuk avatar tanpa foto, misalnya "Muh. Al Amin" menjadi "MA". */
    public function inisial(): string
    {
        return collect(preg_split('/\s+/', str_replace('.', '', $this->nama)))
            ->filter(fn ($k) => $k !== '' && ! in_array(strtolower($k), ['dg', 'm'], true))
            ->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') ?: mb_strtoupper(mb_substr($this->nama, 0, 1));
    }
}
