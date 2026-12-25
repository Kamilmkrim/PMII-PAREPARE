<?php

namespace App\Models;

use App\Models\Concerns\PunyaGambar;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use PunyaGambar;

    protected $guarded = [];
}
