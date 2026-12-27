<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use App\Models\Concerns\PunyaKode;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use PunyaGambar, PunyaKode;

    /** Jenis kode alamat, menentukan panjang kode (config/alamat.php). */
    public const JENIS_KODE = 'artikel';

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'tags' => 'array',
        'isi' => 'array',
    ];

    public function badgeClass(): string
    {
        return 'b-' . str_replace('-', '', strtolower($this->kategori));
    }
}
