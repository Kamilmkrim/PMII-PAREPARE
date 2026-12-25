<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['artikels', 'agendas', 'galeris', 'pengurus', 'bukus'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->string('gambar')->nullable();
            });
        }

        Schema::table('agendas', function (Blueprint $table) {
            $table->text('deskripsi')->nullable();
        });

        Schema::table('pengurus', function (Blueprint $table) {
            $table->unsignedSmallInteger('urutan')->default(0);
        });

        Schema::table('kaders', function (Blueprint $table) {
            $table->string('status', 10)->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('kaders', fn (Blueprint $t) => $t->dropColumn('status'));
        Schema::table('pengurus', fn (Blueprint $t) => $t->dropColumn('urutan'));
        Schema::table('agendas', fn (Blueprint $t) => $t->dropColumn('deskripsi'));
        foreach (['artikels', 'agendas', 'galeris', 'pengurus', 'bukus'] as $tabel) {
            Schema::table($tabel, fn (Blueprint $t) => $t->dropColumn('gambar'));
        }
    }
};
