<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Status keanggotaan (kader aktif atau alumni) dan jenjang kaderisasi formal/informal yang bisa lebih dari satu.
 * Alumni tidak mengisi komisariat, rayon, dan jenjang, jadi ketiga kolom itu boleh kosong.
 * Kolom "jenjang" tetap dipakai sebagai jenjang formal tertinggi untuk daftar dan saringan Data Kader.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kaders', function (Blueprint $table) {
            $table->string('keanggotaan', 10)->default('kader')->after('status');
            $table->json('jenjang_formal')->nullable()->after('jenjang');
            $table->json('jenjang_informal')->nullable()->after('jenjang_formal');
            $table->string('komisariat')->nullable()->change();
            $table->string('rayon')->nullable()->change();
            $table->string('jenjang', 10)->nullable()->change();
        });

        // Data lama: jenjang tunggal menjadi daftar jenjang formal.
        DB::table('kaders')->whereNotNull('jenjang')->where('jenjang', '!=', '')->orderBy('id')->each(function ($k) {
            DB::table('kaders')->where('id', $k->id)->update(['jenjang_formal' => json_encode([$k->jenjang])]);
        });
    }

    public function down(): void
    {
        Schema::table('kaders', function (Blueprint $table) {
            $table->dropColumn(['keanggotaan', 'jenjang_formal', 'jenjang_informal']);
        });
    }
};
