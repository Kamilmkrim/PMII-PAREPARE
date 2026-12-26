<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Kompres foto unggahan di server dengan GD.
 *
 * Langkahnya: putar sesuai EXIF (foto HP sering tersimpan miring), kecilkan bila sisi terpanjang melebihi batas,
 * lalu simpan ulang sebagai WebP kualitas tinggi. Metadata (lokasi GPS, merek kamera) ikut terbuang.
 * Bila server tidak mendukung WebP, dipakai JPEG progresif. Bila hasilnya malah lebih besar dari file asli
 * yang ukurannya sudah pas, file asli yang disimpan.
 */
class KompresGambar
{
    /** Sisi terpanjang default: Full HD. Slide beranda memakai 2560 supaya tetap tajam di layar lebar. */
    public const SISI = 1920;

    public const KUALITAS = 82;

    /** Target ukuran hasil. Kualitas diturunkan bertahap (tidak di bawah KUALITAS_MIN) sampai di bawah target. */
    public const TARGET_BYTE = 600 * 1024;

    public const KUALITAS_MIN = 70;

    public static function simpan(UploadedFile $file, string $folder, int $sisi = self::SISI): string
    {
        $hasil = static::olah($file->getRealPath(), $sisi);
        $asliPas = $hasil['asli_pas'] && $file->getSize() <= strlen($hasil['data']);

        if ($asliPas) {
            return $file->store($folder, 'public');
        }

        $path = trim($folder, '/') . '/' . Str::random(40) . '.' . $hasil['ext'];
        Storage::disk('public')->put($path, $hasil['data']);

        return $path;
    }

    /**
     * @return array{data: string, ext: string, lebar: int, tinggi: int, kualitas: int, asli_pas: bool}
     */
    public static function olah(string $sumber, int $sisi = self::SISI): array
    {
        $info = @getimagesize($sumber);
        if (! $info) {
            throw new RuntimeException('File bukan gambar yang bisa dibaca.');
        }
        [$w, $h] = $info;

        // Foto besar butuh memori lebar x tinggi x 4 byte (lebih untuk salinan). Naikkan batas seperlunya.
        $butuh = (int) ($w * $h * 4 * 2.5) + 64 * 1024 * 1024;
        if (static::byte(ini_get('memory_limit')) < $butuh) {
            @ini_set('memory_limit', (string) $butuh);
        }

        $img = @imagecreatefromstring(file_get_contents($sumber));
        if (! $img) {
            throw new RuntimeException('Gambar rusak atau formatnya tidak didukung.');
        }

        $img = static::putarSesuaiExif($img, $sumber, $info[2]);
        $w = imagesx($img);
        $h = imagesy($img);

        $skala = min(1, $sisi / max($w, $h));
        $asliPas = $skala === 1 && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_WEBP], true);
        if ($skala < 1) {
            $nw = (int) round($w * $skala);
            $nh = (int) round($h * $skala);
            $baru = imagecreatetruecolor($nw, $nh);
            imagealphablending($baru, false);
            imagesavealpha($baru, true);
            imagefill($baru, 0, 0, imagecolorallocatealpha($baru, 0, 0, 0, 127));
            imagecopyresampled($baru, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $baru;
            [$w, $h] = [$nw, $nh];
        } elseif (! imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }
        imagesavealpha($img, true);

        $webp = function_exists('imagewebp') && (gd_info()['WebP Support'] ?? false);
        if (! $webp) {
            // JPEG tidak punya transparansi: tempel di atas latar putih.
            $latar = imagecreatetruecolor($w, $h);
            imagefill($latar, 0, 0, imagecolorallocate($latar, 255, 255, 255));
            imagecopy($latar, $img, 0, 0, 0, 0, $w, $h);
            imagedestroy($img);
            $img = $latar;
            imageinterlace($img, true);
        }

        // Target ikut membesar untuk sisi yang lebih panjang (2560 px kira-kira 1,8x luas Full HD).
        $target = (int) (self::TARGET_BYTE * max(1, ($sisi / self::SISI) ** 2));
        $kualitas = self::KUALITAS;
        do {
            ob_start();
            $webp ? imagewebp($img, null, $kualitas) : imagejpeg($img, null, $kualitas + 3);
            $data = ob_get_clean();
            $kualitas -= 4;
        } while (strlen($data) > $target && $kualitas >= self::KUALITAS_MIN);
        imagedestroy($img);

        return ['data' => $data, 'ext' => $webp ? 'webp' : 'jpg', 'lebar' => $w, 'tinggi' => $h, 'kualitas' => $kualitas + 4, 'asli_pas' => $asliPas];
    }

    private static function putarSesuaiExif($img, string $sumber, int $tipe)
    {
        if ($tipe !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $img;
        }
        $o = (int) (@exif_read_data($sumber)['Orientation'] ?? 1);
        if ($o <= 1) {
            return $img;
        }
        if (in_array($o, [2, 4, 5, 7], true)) {
            imageflip($img, IMG_FLIP_HORIZONTAL);
        }
        $sudut = [3 => 180, 4 => 180, 5 => 270, 6 => 270, 7 => 90, 8 => 90][$o] ?? 0;

        return $sudut ? imagerotate($img, $sudut, 0) : $img;
    }

    private static function byte(string $v): int
    {
        $v = trim($v);
        if ($v === '-1') {
            return PHP_INT_MAX;
        }
        $n = (int) $v;

        return match (strtolower(substr($v, -1))) {
            'g' => $n * 1024 ** 3,
            'm' => $n * 1024 ** 2,
            'k' => $n * 1024,
            default => $n,
        };
    }
}
