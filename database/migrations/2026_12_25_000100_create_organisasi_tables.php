<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('kategori', 20);
            $table->string('foto', 20)->default('class');
            $table->string('judul');
            $table->string('penulis');
            $table->date('tanggal');
            $table->text('ringkasan');
            $table->json('tags')->nullable();
            $table->json('isi');
            $table->timestamps();
        });

        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori', 20);
            $table->string('foto', 20)->default('crowd');
            $table->string('judul');
            $table->string('penyelenggara');
            $table->string('lokasi');
            $table->string('waktu', 20);
            $table->timestamps();
        });

        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('caption');
            $table->string('kategori', 30);
            $table->string('foto', 20)->default('crowd');
            $table->timestamps();
        });

        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->string('grup');
            $table->unsignedSmallInteger('urutan_grup')->default(0);
            $table->string('nama');
            $table->string('jabatan');
            $table->string('instagram')->nullable();
            $table->timestamps();
        });

        Schema::create('kaders', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nim')->unique();
            $table->string('komisariat');
            $table->string('rayon');
            $table->string('jenjang', 10);
            $table->timestamps();
        });

        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->unsignedSmallInteger('tahun');
            $table->string('kategori', 30);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
        Schema::dropIfExists('kaders');
        Schema::dropIfExists('pengurus');
        Schema::dropIfExists('galeris');
        Schema::dropIfExists('agendas');
        Schema::dropIfExists('artikels');
    }
};
