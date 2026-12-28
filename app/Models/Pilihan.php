<?php

namespace App\Models;

use App\Admin\JenisPilihan;
use Illuminate\Database\Eloquent\Model;

/** Satu item daftar pilihan, misalnya kategori artikel "OPINI" atau komisariat "Komisariat IAIN Parepare". */
class Pilihan extends Model
{
    protected $guarded = [];

    private static array $cache = [];

    /**
     * Nama-nama pilihan untuk satu jenis, urut sesuai pengaturan admin.
     * Bila tabel belum ada isinya (misalnya sebelum migrasi), dipakai daftar dari config/organisasi.php.
     */
    public static function daftar(string $jenis): array
    {
        if (! array_key_exists($jenis, self::$cache)) {
            $isi = static::where('jenis', $jenis)->orderBy('urutan')->orderBy('id')->pluck('nama')->all();
            self::$cache[$jenis] = $isi ?: array_values(config("organisasi.$jenis", []));
        }

        return self::$cache[$jenis];
    }

    /**
     * Rayon milik tiap komisariat: ['Komisariat IAIN Parepare' => ['Rayon FUAD IAIN Parepare', ...]].
     * Komisariat tanpa rayon tetap tercantum dengan daftar kosong.
     */
    public static function rayonPerKomisariat(): array
    {
        if (! array_key_exists('_peta_rayon', self::$cache)) {
            $komisariat = static::where('jenis', 'komisariat')->orderBy('urutan')->orderBy('id')->get(['id', 'nama']);
            $rayon = static::where('jenis', 'rayon')->whereNotNull('induk_id')->orderBy('urutan')->orderBy('id')->get(['nama', 'induk_id'])->groupBy('induk_id');
            self::$cache['_peta_rayon'] = $komisariat->mapWithKeys(fn ($k) => [$k->nama => ($rayon[$k->id] ?? collect())->pluck('nama')->all()])->all();
        }

        return self::$cache['_peta_rayon'];
    }

    /** Rayon yang boleh dipilih untuk satu komisariat (kosong bila komisariat belum punya rayon). */
    public static function rayonUntuk(?string $komisariat): array
    {
        return static::rayonPerKomisariat()[$komisariat] ?? [];
    }

    public static function lupakan(): void
    {
        self::$cache = [];
    }

    public function induk()
    {
        return $this->belongsTo(Pilihan::class, 'induk_id');
    }

    public function anak()
    {
        return $this->hasMany(Pilihan::class, 'induk_id');
    }

    /** Berapa data yang memakai pilihan ini (artikel, agenda, kader, dan seterusnya). */
    public function jumlahDipakai(): int
    {
        $j = JenisPilihan::get($this->jenis);

        if (! $j) {
            return 0;
        }
        $q = $j['model']::where($j['kolom'], $this->nama);
        // Kolom jenjang hanya menyimpan jenjang tertinggi; jenjang lain ada di daftar jenjang_formal.
        if ($this->jenis === 'jenjang') {
            $q->orWhere('jenjang_formal', 'like', '%' . json_encode($this->nama) . '%');
        }

        return $q->count();
    }
}
