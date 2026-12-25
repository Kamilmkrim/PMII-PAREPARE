<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use PunyaGambar;

    protected $guarded = [];
}
