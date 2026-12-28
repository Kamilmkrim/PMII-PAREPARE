<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hitungan kunjungan halaman publik: satu baris per tanggal per halaman, isinya hanya angka.
 * Tidak ada IP, perangkat, atau data lain tentang pengunjung.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('halaman', 40);
            $table->unsignedInteger('jumlah')->default(0);
            $table->unique(['tanggal', 'halaman']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
