<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tiga peran akun: super admin, komisariat, dan rayon (akun wilayah terhubung ke satu pilihan komisariat/rayon).
 * Kader mencatat siapa yang memvalidasi dan kapan; galeri mencatat siapa yang mengunggah.
 * Alumni dari formulir publik tidak perlu divalidasi, jadi alumni yang masih menunggu langsung aktif.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('peran', 12)->default('super')->after('email');
            $table->foreignId('pilihan_id')->nullable()->after('peran')->constrained('pilihans')->nullOnDelete();
            $table->boolean('aktif')->default(true)->after('pilihan_id');
        });

        Schema::table('kaders', function (Blueprint $table) {
            $table->foreignId('divalidasi_oleh')->nullable()->after('status')->constrained('users')->nullOnDelete();
            // Nama disalin supaya jejak validasi tetap terbaca walau akunnya kelak dihapus.
            $table->string('divalidasi_nama')->nullable()->after('divalidasi_oleh');
            $table->timestamp('divalidasi_pada')->nullable()->after('divalidasi_nama');
        });

        Schema::table('galeris', function (Blueprint $table) {
            $table->foreignId('dibuat_oleh')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        DB::table('kaders')->where('keanggotaan', 'alumni')->where('status', 'menunggu')->update(['status' => 'aktif']);
    }

    public function down(): void
    {
        Schema::table('galeris', fn (Blueprint $t) => $t->dropConstrainedForeignId('dibuat_oleh'));
        Schema::table('kaders', function (Blueprint $t) {
            $t->dropConstrainedForeignId('divalidasi_oleh');
            $t->dropColumn(['divalidasi_nama', 'divalidasi_pada']);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('pilihan_id');
            $t->dropColumn(['peran', 'aktif']);
        });
    }
};
