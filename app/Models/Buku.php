<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use App\Models\Concerns\PunyaKode;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use PunyaGambar, PunyaKode;

    /** Jenis kode alamat, menentukan panjang kode (config/alamat.php). */
    public const JENIS_KODE = 'buku';

    protected $guarded = [];
}
