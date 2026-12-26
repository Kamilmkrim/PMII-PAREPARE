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

    public static function lupakan(): void
    {
        self::$cache = [];
    }

    /** Berapa data yang memakai pilihan ini (artikel, agenda, kader, dan seterusnya). */
    public function jumlahDipakai(): int
    {
        $j = JenisPilihan::get($this->jenis);

        return $j ? $j['model']::where($j['kolom'], $this->nama)->count() : 0;
    }
}
