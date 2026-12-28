<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Kader PC PMII Kota Parepare. Status "aktif" tampil di halaman Data Kader;
 * "menunggu" berasal dari formulir publik dan belum diperiksa admin.
 *
 * Keanggotaan "kader" (kader aktif) mengisi komisariat, rayon, dan jenjang kaderisasi formal/informal;
 * "alumni" cukup tahun MAPABA dan nomor WhatsApp.
 */
class Kader extends Model
{
    public const STATUS = ['aktif' => 'Aktif', 'menunggu' => 'Menunggu verifikasi'];

    public const KEANGGOTAAN = ['kader' => 'Kader aktif', 'alumni' => 'Alumni'];

    protected $guarded = [];

    protected $casts = [
        'divalidasi_pada' => 'datetime',
        'sandi_awal' => 'encrypted',
        'tanggal_lahir' => 'date:Y-m-d',
        'tahun_mapaba' => 'integer',
        'jenjang_formal' => 'array',
        'jenjang_informal' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Kader $k) {
            if ($k->keanggotaan === 'alumni') {
                // Alumni tidak memakai isian kaderisasi aktif dan tidak perlu divalidasi.
                $k->fill(['komisariat' => null, 'rayon' => null, 'jenjang' => null, 'jenjang_formal' => null,
                    'jenjang_informal' => null, 'sosmed' => null, 'hobi' => null, 'minat_bakat' => null, 'motto' => null,
                    'status' => 'aktif', 'divalidasi_oleh' => null, 'divalidasi_nama' => null, 'divalidasi_pada' => null]);

                return;
            }

            // Jejak validasi: siapa yang mengubah status menjadi aktif, dan kapan.
            if ($k->isDirty('status')) {
                $u = auth()->user();
                $k->fill($k->status === 'aktif' && $u
                    ? ['divalidasi_oleh' => $u->id, 'divalidasi_nama' => $u->namaJejak(), 'divalidasi_pada' => now()]
                    : ['divalidasi_oleh' => null, 'divalidasi_nama' => null, 'divalidasi_pada' => null]);
            }

            // Jenjang formal disimpan urut sesuai daftar resmi; kolom "jenjang" = yang tertinggi, untuk saringan Data Kader.
            $urutan = Pilihan::daftar('jenjang');
            $formal = array_values(array_intersect($urutan, (array) $k->jenjang_formal));
            $k->jenjang_formal = $formal ?: null;
            $k->jenjang = $formal ? end($formal) : null;
            $informal = collect((array) $k->jenjang_informal)->map(fn ($j) => trim((string) $j))->filter()->unique()->values()->all();
            $k->jenjang_informal = $informal ?: null;
        });

        // Setelah divalidasi, akun login kader dibuat otomatis. Pindah ke alumni: akun kadernya dihapus.
        static::saved(function (Kader $k) {
            if ($k->keanggotaan === 'alumni') {
                User::where('kader_id', $k->id)->delete();
                if ($k->sandi_awal) {
                    $k->forceFill(['sandi_awal' => null])->saveQuietly();
                }
            } elseif ($k->status === 'aktif') {
                $k->buatAkun();
            }
        });
    }

    /** Akun login kader (dibuat otomatis setelah divalidasi). */
    public function akun()
    {
        return $this->hasOne(User::class);
    }

    /**
     * Membuat akun login untuk kader aktif yang sudah divalidasi, bila belum ada.
     * Email: dua kata pertama nama, huruf kecil tanpa spasi, @domain organisasi (ditambah angka bila sudah dipakai).
     * Sandi: 10 karakter acak, disimpan terenkripsi di sandi_awal supaya pengurus bisa menyalinnya.
     */
    public function buatAkun(): ?User
    {
        if ($this->keanggotaan !== 'kader' || $this->status !== 'aktif') {
            return null;
        }
        if ($ada = User::where('kader_id', $this->id)->first()) {
            return $ada;
        }

        $domain = config('organisasi.domain_email', 'pmiiparepare.id');
        $kata = array_slice(preg_split('/\s+/', trim(\Illuminate\Support\Str::ascii($this->nama))), 0, 2);
        $dasar = strtolower(preg_replace('/[^a-z0-9]/i', '', implode('', $kata))) ?: 'kader';
        $email = $dasar . '@' . $domain;
        for ($i = 2; User::where('email', $email)->exists(); $i++) {
            $email = $dasar . $i . '@' . $domain;
        }

        $sandi = static::sandiAcak();
        $user = User::create(['name' => $this->nama, 'email' => $email, 'password' => $sandi, 'peran' => 'kader', 'kader_id' => $this->id, 'aktif' => true]);
        $this->forceFill(['sandi_awal' => $sandi])->saveQuietly();

        return $user;
    }

    /** Membuat sandi baru untuk akun kader (misalnya kader lupa sandi); sandi tampil lagi untuk disalin pengurus. */
    public function aturUlangSandi(): ?string
    {
        $user = $this->akun ?? $this->buatAkun();
        if (! $user) {
            return null;
        }
        $sandi = static::sandiAcak();
        $user->forceFill(['password' => $sandi])->save();
        $this->forceFill(['sandi_awal' => $sandi])->saveQuietly();

        return $sandi;
    }

    /** Sandi mudah dibaca dan diketik ulang: tanpa huruf/angka yang mirip (0/O, 1/l/I). */
    public static function sandiAcak(int $panjang = 10): string
    {
        $huruf = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $hasil = '';
        for ($i = 0; $i < $panjang; $i++) {
            $hasil .= $huruf[random_int(0, strlen($huruf) - 1)];
        }

        return $hasil;
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Data yang boleh dilihat akun: super admin semuanya; akun komisariat kader aktif komisariatnya
     * (semua rayonnya); akun rayon kader aktif rayonnya saja. Alumni hanya untuk super admin.
     */
    public function scopeUntuk($query, ?User $u)
    {
        if (! $u || $u->isSuper()) {
            return $query;
        }
        if ($u->peran === 'kader') {
            return $query->where('keanggotaan', 'kader');
        }
        $kolom = ['komisariat' => 'komisariat', 'rayon' => 'rayon'][$u->peran] ?? null;
        $wilayah = $u->wilayah();
        // Akun yang belum terhubung ke komisariat/rayon tidak melihat data apa pun.
        if (! $kolom || ! $wilayah) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('keanggotaan', 'kader')->where($kolom, $wilayah);
    }

    /** Ringkasan jenjang untuk tabel: "Alumni", jenjang formal tertinggi, atau pelatihan informal pertama. */
    public function jenjangRingkas(): string
    {
        if ($this->keanggotaan === 'alumni') {
            return 'Alumni';
        }

        return $this->jenjang ?: (collect($this->jenjang_informal)->first() ?? '–');
    }
}
