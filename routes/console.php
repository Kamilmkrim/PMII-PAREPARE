<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Kompres ulang foto yang sudah tersimpan (unggahan lama, foto slide awal). Aman dijalankan berkali-kali:
// foto yang sudah WebP dan ukurannya pas dilewati. Contoh: php artisan gambar:kompres --coba
Artisan::command('gambar:kompres {--coba : Hanya tampilkan perkiraan, tidak mengubah apa pun}', function () {
    $resource = \App\Admin\Resources::all();
    $hemat = 0;
    foreach ($resource as $r) {
        $f = $r['fields']['gambar'] ?? null;
        if (! $f || ($f['type'] ?? null) !== 'image') {
            continue;
        }
        $sisi = $f['sisi'] ?? \App\Support\KompresGambar::SISI;
        foreach ($r['model']::whereNotNull('gambar')->where('gambar', '!=', '')->get() as $item) {
            $disk = \Illuminate\Support\Facades\Storage::disk('public');
            if (str_starts_with($item->gambar, 'http') || ! $disk->exists($item->gambar)) {
                continue;
            }
            $lama = $disk->path($item->gambar);
            $ukuranLama = filesize($lama);
            try {
                $hasil = \App\Support\KompresGambar::olah($lama, $sisi);
            } catch (\RuntimeException $e) {
                $this->warn("Lewati {$item->gambar}: {$e->getMessage()}");
                continue;
            }
            $ukuranBaru = strlen($hasil['data']);
            if ($ukuranBaru >= $ukuranLama * 0.9) {
                $this->line("Sudah ringan  {$item->gambar} (" . round($ukuranLama / 1024) . ' KB)');
                continue;
            }
            $baru = preg_replace('/\.[^.\/]+$/', '', $item->gambar) . '.' . $hasil['ext'];
            $this->info(sprintf('%-40s %5d KB -> %4d KB  (%dx%d, kualitas %d)', $item->gambar, $ukuranLama / 1024, $ukuranBaru / 1024, $hasil['lebar'], $hasil['tinggi'], $hasil['kualitas']));
            $hemat += $ukuranLama - $ukuranBaru;
            if (! $this->option('coba')) {
                $pathLama = $item->gambar;
                $disk->put($baru, $hasil['data']);
                $item->forceFill(['gambar' => $baru])->saveQuietly();
                if ($baru !== $pathLama) {
                    $disk->delete($pathLama);
                }
            }
        }
    }
    $this->newLine();
    $this->info(($this->option('coba') ? 'Perkiraan hemat: ' : 'Total hemat: ') . round($hemat / 1024) . ' KB');
})->purpose('Kompres ulang foto yang sudah tersimpan menjadi WebP kualitas tinggi');
