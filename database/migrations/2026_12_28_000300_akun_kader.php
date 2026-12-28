<?php

use App\Models\Kader;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Peran keempat: akun kader. Dibuat otomatis saat kader aktif divalidasi (email dari dua kata pertama nama,
 * sandi acak). Sandi awal disimpan terenkripsi supaya pengurus bisa menyalinnya, lalu dihapus begitu kader
 * mengganti sandinya sendiri.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('kader_id')->nullable()->after('pilihan_id')->constrained('kaders')->cascadeOnDelete();
        });
        Schema::table('kaders', function (Blueprint $table) {
            $table->text('sandi_awal')->nullable()->after('divalidasi_pada');
        });

        // Kader aktif yang sudah divalidasi sebelum fitur ini ada ikut dibuatkan akun.
        Kader::where('keanggotaan', 'kader')->where('status', 'aktif')->orderBy('id')->get()->each->buatAkun();
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropConstrainedForeignId('kader_id'));
        Schema::table('kaders', fn (Blueprint $t) => $t->dropColumn('sandi_awal'));
    }
};
