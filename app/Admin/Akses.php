<?php

namespace App\Admin;

use App\Models\Kader;
use App\Models\Pilihan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Aturan akses panel admin menurut peran akun.
 *
 * Super admin: semua menu dan semua data.
 * Komisariat dan rayon: hanya menu Kader Aktif dan Galeri. Kader yang tampil hanya milik wilayahnya
 * (komisariat: semua rayonnya; rayon: rayonnya sendiri). Galeri hanya foto yang diunggah akun itu.
 */
class Akses
{
    public const MENU_WILAYAH = ['kader', 'galeri'];

    public static function boleh(string $resource, ?User $u = null): bool
    {
        $u ??= auth()->user();

        return $u && ($u->isSuper() || in_array($resource, self::MENU_WILAYAH, true));
    }

    /** Query data sebuah menu yang sudah dibatasi sesuai menu (kader/alumni) dan akun yang login. */
    public static function query(string $resource, ?array $r = null, ?User $u = null): Builder
    {
        $u ??= auth()->user();
        $r ??= Resources::get($resource);
        $q = $r['model']::query();
        foreach ($r['where'] ?? [] as $kolom => $nilai) {
            $q->where($kolom, $nilai);
        }
        if ($r['model'] === Kader::class) {
            $q->untuk($u);
        }
        if (($kolom = $r['catat_pembuat'] ?? null) && $u && ! $u->isSuper()) {
            $q->where($kolom, $u->id);
        }

        return $q;
    }

    /**
     * Menyesuaikan definisi menu untuk akun wilayah: kader rayon terkunci ke rayonnya,
     * kader komisariat hanya bisa memilih rayon di komisariatnya, dan keanggotaan selalu kader aktif.
     */
    public static function sesuaikan(string $resource, array $r, ?User $u = null): array
    {
        $u ??= auth()->user();
        if (! $u || $u->isSuper() || $r['model'] !== Kader::class) {
            return $r;
        }

        unset($r['fields']['keanggotaan'], $r['fields']['komisariat'], $r['columns']['komisariat']);
        $r['saring'] = array_values(array_diff($r['saring'] ?? [], ['komisariat']));

        if ($u->peran === 'rayon') {
            unset($r['fields']['rayon'], $r['columns']['rayon']);
            $r['saring'] = array_values(array_diff($r['saring'], ['rayon']));
        } else {
            $rayon = Pilihan::rayonUntuk($u->wilayah());
            $r['fields']['rayon'] = ['type' => 'select', 'label' => 'Rayon', 'options' => array_combine($rayon, $rayon) ?: [], 'rules' => ['nullable'],
                'help' => $rayon ? 'Kosongkan bila kader belum masuk rayon.' : 'Komisariat ini belum punya rayon.'];
        }

        return $r;
    }

    /** Nilai yang dipaksakan saat akun wilayah menyimpan kader: wilayahnya sendiri, selalu kader aktif. */
    public static function paksa(string $resource, array $r, array $data, ?User $u = null): array
    {
        $u ??= auth()->user();
        if (! $u || $u->isSuper() || $r['model'] !== Kader::class) {
            return $data;
        }
        $data['keanggotaan'] = 'kader';
        $data['komisariat'] = $u->komisariat();
        if ($u->peran === 'rayon') {
            $data['rayon'] = $u->wilayah();
        }

        return $data;
    }

    /** Menu samping admin untuk akun yang login, lengkap dengan jumlah data dan antrean verifikasi. */
    public static function menu(?User $u = null): array
    {
        $u ??= auth()->user();
        $semua = Resources::all();
        $kelompok = $u?->isSuper()
            ? ['Konten website' => ['artikel', 'agenda', 'galeri', 'slide'], 'Organisasi' => ['pengurus', 'kader', 'alumni', 'buku']]
            : ['Wilayah ' . ($u?->wilayah() ?? '') => ['kader', 'galeri']];

        $hasil = [];
        foreach ($kelompok as $judul => $kunci) {
            foreach ($kunci as $key) {
                $r = static::sesuaikan($key, $semua[$key], $u);
                $hasil[$judul][$key] = [
                    'label' => $r['label'],
                    'jumlah' => static::query($key, $r, $u)->count(),
                    'antre' => ($r['setujui'] ?? false) ? static::query($key, $r, $u)->where('status', 'menunggu')->count() : 0,
                ];
            }
        }

        return $hasil;
    }
}
