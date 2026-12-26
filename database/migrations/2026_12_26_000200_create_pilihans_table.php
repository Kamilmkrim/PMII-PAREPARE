<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daftar pilihan yang bisa diatur admin: kategori artikel/agenda/galeri/buku, komisariat, rayon, jenjang.
        Schema::create('pilihans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 40)->index();
            $table->string('nama', 100);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
            $table->unique(['jenis', 'nama']);
        });

        // Isi awal dari config/organisasi.php supaya data lama tetap cocok.
        $sekarang = now();
        foreach (['kategori_artikel', 'kategori_agenda', 'kategori_galeri', 'kategori_buku', 'komisariat', 'rayon', 'jenjang'] as $jenis) {
            foreach (array_values(config("organisasi.$jenis", [])) as $i => $nama) {
                DB::table('pilihans')->insert(['jenis' => $jenis, 'nama' => $nama, 'urutan' => $i + 1, 'created_at' => $sekarang, 'updated_at' => $sekarang]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pilihans');
    }
};
