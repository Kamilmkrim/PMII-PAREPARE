<?php

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Kolom `kode` untuk alamat acak halaman detail, lalu isi kode untuk data yang sudah ada. */
return new class extends Migration
{
    private array $tabel = ['artikels' => Artikel::class, 'agendas' => Agenda::class, 'bukus' => Buku::class];

    public function up(): void
    {
        foreach ($this->tabel as $tabel => $model) {
            Schema::table($tabel, fn (Blueprint $t) => $t->string('kode', 16)->nullable()->unique()->after('id'));
            DB::table($tabel)->whereNull('kode')->orderBy('id')->pluck('id')
                ->each(fn ($id) => DB::table($tabel)->where('id', $id)->update(['kode' => $model::kodeBaru()]));
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->tabel) as $tabel) {
            Schema::table($tabel, function (Blueprint $t) use ($tabel) {
                $t->dropUnique($tabel . '_kode_unique');
                $t->dropColumn('kode');
            });
        }
    }
};
