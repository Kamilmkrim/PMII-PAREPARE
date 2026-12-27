<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wilayah administrasi Indonesia untuk dropdown alamat formulir kader:
 * provinsi (11), kabupaten/kota (11.01), kecamatan (11.01.01), kelurahan/desa (11.01.01.2001).
 * Data diisi dari database/data/wilayah.csv.gz (lihat WILAYAH-LISENSI.txt), tanpa layanan luar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->string('kode', 13)->primary();
            $table->string('induk', 8)->nullable()->index();
            $table->string('nama', 100);
        });

        if (! function_exists('gzopen')) {
            throw new RuntimeException('Ekstensi PHP zlib belum aktif. Aktifkan zlib di cPanel (Select PHP Version), lalu jalankan deploy lagi.');
        }
        $berkas = gzopen(database_path('data/wilayah.csv.gz'), 'r');
        $baris = [];
        DB::transaction(function () use ($berkas, &$baris) {
            while (($teks = gzgets($berkas)) !== false) {
                [$kode, $nama] = explode("\t", rtrim($teks, "\r\n"), 2);
                $titik = strrpos($kode, '.');
                $baris[] = ['kode' => $kode, 'induk' => $titik === false ? null : substr($kode, 0, $titik), 'nama' => $nama];
                if (count($baris) === 1000) {
                    DB::table('wilayahs')->insert($baris);
                    $baris = [];
                }
            }
            if ($baris) {
                DB::table('wilayahs')->insert($baris);
            }
        });
        gzclose($berkas);
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayahs');
    }
};
