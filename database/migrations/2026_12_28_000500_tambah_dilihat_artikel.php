<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Berapa kali tiap artikel dibuka pengunjung (dihitung oleh middleware HitungKunjungan). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artikels', function (Blueprint $table) {
            $table->unsignedInteger('dilihat')->default(0)->after('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('artikels', function (Blueprint $table) {
            $table->dropColumn('dilihat');
        });
    }
};
