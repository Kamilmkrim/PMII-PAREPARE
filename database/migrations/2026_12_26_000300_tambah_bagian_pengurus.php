<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Bagian struktur: Badan Pengurus Harian, Biro, atau Badan Semi Otonom. Menentukan tata letak di halaman Struktur Pengurus.
    public function up(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            $table->string('bagian', 60)->default('Badan Pengurus Harian')->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            $table->dropColumn('bagian');
        });
    }
};
