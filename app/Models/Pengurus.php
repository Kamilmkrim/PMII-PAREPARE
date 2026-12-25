<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    use PunyaGambar;

    protected $table = 'pengurus';

    protected $guarded = [];
}
