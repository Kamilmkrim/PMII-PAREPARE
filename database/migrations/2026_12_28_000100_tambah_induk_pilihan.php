<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pilihan bisa punya induk: setiap rayon milik satu komisariat, jadi dropdown rayon
 * di formulir kader hanya menampilkan rayon dari komisariat yang dipilih.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilihans', function (Blueprint $table) {
            $table->foreignId('induk_id')->nullable()->after('nama')->constrained('pilihans')->nullOnDelete();
        });

        // Rayon lama dipasangkan otomatis bila namanya memuat nama kampus komisariat,
        // misalnya "Rayon FUAD IAIN Parepare" ke "Komisariat IAIN Parepare". Sisanya diatur admin.
        $komisariat = DB::table('pilihans')->where('jenis', 'komisariat')->get(['id', 'nama']);
        foreach (DB::table('pilihans')->where('jenis', 'rayon')->get(['id', 'nama']) as $r) {
            $cocok = $komisariat->filter(function ($k) use ($r) {
                $kampus = trim(preg_replace('/^komisariat\s+/i', '', $k->nama));

                return $kampus !== '' && stripos($r->nama, $kampus) !== false;
            });
            if ($cocok->count() === 1) {
                DB::table('pilihans')->where('id', $r->id)->update(['induk_id' => $cocok->first()->id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('pilihans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('induk_id');
        });
    }
};
