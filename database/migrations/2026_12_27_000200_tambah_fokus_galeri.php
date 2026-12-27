<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Posisi potongan foto galeri di kisi (CSS object-position, misalnya "50% 30%"). Kosong = tengah. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeris', fn (Blueprint $t) => $t->string('fokus', 20)->nullable()->after('gambar'));
    }

    public function down(): void
    {
        Schema::table('galeris', fn (Blueprint $t) => $t->dropColumn('fokus'));
    }
};
