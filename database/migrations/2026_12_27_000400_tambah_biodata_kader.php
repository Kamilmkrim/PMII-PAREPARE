<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Biodata kader dari formulir publik. NIM tidak lagi wajib (formulir tidak memintanya).
 * Isian publik masuk dengan status "menunggu" sampai disetujui admin (status "aktif").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kaders', function (Blueprint $table) {
            $table->string('nim')->nullable()->change();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('kode_wilayah', 13)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kabupaten', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('jalan', 255)->nullable();
            $table->string('no_wa', 20)->nullable();
            $table->string('sosmed', 255)->nullable();
            $table->unsignedSmallInteger('tahun_mapaba')->nullable();
            $table->string('hobi', 255)->nullable();
            $table->string('minat_bakat', 255)->nullable();
            $table->string('motto', 255)->nullable();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('kaders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['tempat_lahir', 'tanggal_lahir', 'kode_wilayah', 'provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'jalan', 'no_wa', 'sosmed', 'tahun_mapaba', 'hobi', 'minat_bakat', 'motto']);
        });
    }
};
