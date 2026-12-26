<?php

namespace App\Support;

/**
 * Ubah teks sederhana dari admin menjadi HTML aman.
 *
 *  - Baris kosong memisahkan paragraf.
 *  - Baris yang diawali "- " menjadi daftar centang.
 *  - **teks** menjadi tebal.
 *  - Paragraf yang diawali "> " menjadi catatan kecil abu-abu.
 */
class Konten
{
    public static function html(?string $teks): string
    {
        $teks = trim(str_replace("\r\n", "\n", (string) $teks));
        if ($teks === '') {
            return '';
        }
        $html = '';
        foreach (preg_split('/\n\s*\n/', $teks) as $blok) {
            $baris = array_values(array_filter(array_map('trim', explode("\n", $blok)), fn ($b) => $b !== ''));
            if ($baris && collect($baris)->every(fn ($b) => str_starts_with($b, '- '))) {
                $html .= '<ul class="checklist">' . collect($baris)->map(fn ($b) => '<li>' . static::inline(substr($b, 2)) . '</li>')->implode('') . '</ul>';
            } elseif ($baris && str_starts_with($baris[0], '> ')) {
                $html .= '<p class="profil-catatan">' . static::inline(substr(implode(' ', $baris), 2)) . '</p>';
            } else {
                // Paragraf yang diikuti daftar dalam blok yang sama: pisahkan.
                $teksBiasa = [];
                $daftar = [];
                foreach ($baris as $b) {
                    str_starts_with($b, '- ') ? $daftar[] = substr($b, 2) : $teksBiasa[] = $b;
                }
                if ($teksBiasa) {
                    $html .= '<p>' . static::inline(implode(' ', $teksBiasa)) . '</p>';
                }
                if ($daftar) {
                    $html .= '<ul class="checklist">' . collect($daftar)->map(fn ($b) => '<li>' . static::inline($b) . '</li>')->implode('') . '</ul>';
                }
            }
        }

        return $html;
    }

    private static function inline(string $s): string
    {
        return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', e(trim($s)));
    }
}
