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
            $disk = \App\Support\Media::disk();
            if (str_starts_with($item->gambar, 'http') || ! $disk->exists($item->gambar)) {
                continue;
            }
            // Disalin ke file sementara supaya cara yang sama berlaku untuk hosting maupun R2.
            $lama = tempnam(sys_get_temp_dir(), 'kompres');
            file_put_contents($lama, $disk->get($item->gambar));
            $ukuranLama = filesize($lama);
            try {
                $hasil = \App\Support\KompresGambar::olah($lama, $sisi);
            } catch (\RuntimeException $e) {
                $this->warn("Lewati {$item->gambar}: {$e->getMessage()}");
                continue;
            } finally {
                @unlink($lama);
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

// Memindahkan semua file unggahan dari hosting (storage/app/public) ke Cloudflare R2, dengan jalur yang sama,
// jadi data di database tidak perlu diubah. Aman diulang: file yang sudah ada di R2 dengan ukuran sama dilewati.
// Urutan pakai: php artisan media:pindah --coba, lalu php artisan media:pindah, lalu set MEDIA_DISK=r2,
// lalu (setelah situs dicek) php artisan media:pindah --hapus-lokal untuk mengosongkan hosting.
Artisan::command('media:pindah {--coba : Hanya tampilkan daftar, tidak menyalin} {--hapus-lokal : Hapus file di hosting yang sudah pasti ada di R2}', function () {
    $lokal = \Illuminate\Support\Facades\Storage::disk('public');
    $r2 = \Illuminate\Support\Facades\Storage::disk('r2');
    if (! config('filesystems.disks.r2.bucket') || ! config('filesystems.disks.r2.key')) {
        $this->error('R2 belum diatur. Isi R2_ACCESS_KEY_ID, R2_SECRET_ACCESS_KEY, R2_BUCKET, R2_ENDPOINT, dan R2_URL di .env dulu.');

        return 1;
    }

    $files = collect($lokal->allFiles())->reject(fn ($f) => str_starts_with(basename($f), '.'))->values();
    $this->info("Ditemukan {$files->count()} file di hosting.");
    [$disalin, $dilewati, $dihapus, $gagal, $byte] = [0, 0, 0, 0, 0];

    foreach ($files as $f) {
        $ukuran = $lokal->size($f);
        try {
            $sudahAda = $r2->exists($f) && $r2->size($f) === $ukuran;
        } catch (\Throwable $e) {
            $this->error("Gagal mengecek R2 untuk $f: {$e->getMessage()}");
            $gagal++;
            continue;
        }

        if ($this->option('hapus-lokal')) {
            if ($sudahAda) {
                $this->option('coba') ? $this->line("Akan dihapus dari hosting  $f") : $lokal->delete($f);
                $dihapus++;
            } else {
                $this->warn("Tidak dihapus (belum ada di R2)  $f");
            }
            continue;
        }

        if ($sudahAda) {
            $dilewati++;
            continue;
        }
        if ($this->option('coba')) {
            $this->line(sprintf('Akan disalin  %-60s %6d KB', $f, $ukuran / 1024));
            $disalin++;
            $byte += $ukuran;
            continue;
        }
        try {
            $r2->writeStream($f, $lokal->readStream($f), ['mimetype' => $lokal->mimeType($f) ?: 'application/octet-stream']);
            $this->line("Disalin  $f");
            $disalin++;
            $byte += $ukuran;
        } catch (\Throwable $e) {
            $this->error("Gagal menyalin $f: {$e->getMessage()}");
            $gagal++;
        }
    }

    $this->newLine();
    if ($this->option('hapus-lokal')) {
        $this->info(($this->option('coba') ? 'Akan dihapus: ' : 'Dihapus dari hosting: ') . "$dihapus file.");
    } else {
        $this->info(($this->option('coba') ? 'Akan disalin: ' : 'Disalin: ') . "$disalin file (" . round($byte / 1048576, 1) . " MB). Sudah ada di R2: $dilewati file.");
    }
    if ($gagal) {
        $this->error("Gagal: $gagal file. Jalankan ulang perintah ini; file yang sudah berhasil akan dilewati.");

        return 1;
    }
})->purpose('Memindahkan file unggahan dari hosting ke Cloudflare R2');

// Cadangan database ke bucket R2 tertutup (R2_BUCKET_CADANGAN). Isinya seluruh tabel, termasuk data kader,
// sebagai file SQL terkompresi. Dijalankan otomatis tiap tanggal 1 lewat cron cPanel; disimpan 12 cadangan terakhir.
Artisan::command('db:cadangkan {--simpan=12 : Jumlah cadangan terbaru yang disimpan}', function () {
    if (! config('filesystems.disks.r2_cadangan.bucket') || ! config('filesystems.disks.r2_cadangan.key')) {
        $this->error('Bucket cadangan belum diatur. Isi R2_BUCKET_CADANGAN dan kunci R2 di .env dulu.');

        return 1;
    }

    $db = \Illuminate\Support\Facades\DB::connection();
    $driver = $db->getDriverName();
    $nama = config('app.name');
    $sementara = tempnam(sys_get_temp_dir(), 'cadangan');
    $gz = gzopen($sementara, 'wb6');
    $tulis = fn (string $teks) => gzwrite($gz, $teks);
    $kutip = fn (string $id) => $driver === 'mysql' ? '`' . str_replace('`', '``', $id) . '`' : '"' . str_replace('"', '""', $id) . '"';
    $nilai = function ($v) use ($db) {
        if ($v === null) {
            return 'NULL';
        }
        if (is_bool($v)) {
            return $v ? '1' : '0';
        }
        if (is_int($v) || is_float($v)) {
            return (string) $v;
        }

        return $db->getPdo()->quote((string) $v);
    };

    $tulis("-- Cadangan database $nama\n-- Dibuat " . now('Asia/Makassar')->format('Y-m-d H:i') . " WITA, driver $driver\n\n");
    if ($driver === 'mysql') {
        $tulis("SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");
    }

    $tabel = collect(\Illuminate\Support\Facades\Schema::getTables())->pluck('name')->reject(fn ($t) => str_starts_with($t, 'sqlite_'));
    $baris = 0;
    foreach ($tabel as $t) {
        $buat = $driver === 'mysql'
            ? $db->selectOne('SHOW CREATE TABLE ' . $kutip($t))->{'Create Table'}
            : $db->selectOne("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ?", [$t])->sql;
        $tulis("DROP TABLE IF EXISTS {$kutip($t)};\n$buat;\n\n");

        // Tabel wilayah (91 ribu baris) bisa dibuat ulang dari migrasi, jadi isinya tidak ikut dicadangkan.
        if ($t === 'wilayahs') {
            $tulis("-- Isi tabel wilayahs tidak dicadangkan: dibuat ulang oleh migrasi dari database/data/wilayah.csv.gz\n\n");
            continue;
        }

        $kolom = \Illuminate\Support\Facades\Schema::getColumnListing($t);
        $daftarKolom = implode(', ', array_map($kutip, $kolom));
        $offset = 0;
        do {
            $rows = $db->table($t)->orderBy($kolom[0])->offset($offset)->limit(500)->get();
            if ($rows->isNotEmpty()) {
                $isi = $rows->map(fn ($r) => '(' . implode(', ', array_map($nilai, array_values((array) $r))) . ')')->implode(",\n");
                $tulis("INSERT INTO {$kutip($t)} ($daftarKolom) VALUES\n$isi;\n");
                $baris += $rows->count();
            }
            $offset += 500;
        } while ($rows->count() === 500);
        $tulis("\n");
    }
    if ($driver === 'mysql') {
        $tulis("SET FOREIGN_KEY_CHECKS=1;\n");
    }
    gzclose($gz);

    $disk = \Illuminate\Support\Facades\Storage::disk('r2_cadangan');
    $berkas = 'database/' . \Illuminate\Support\Str::slug($nama) . '-' . now('Asia/Makassar')->format('Y-m-d-His') . '.sql.gz';
    $ukuran = filesize($sementara);
    try {
        $disk->writeStream($berkas, fopen($sementara, 'rb'), ['mimetype' => 'application/gzip']);
    } finally {
        @unlink($sementara);
    }
    $this->info("Cadangan tersimpan di R2: $berkas (" . round($ukuran / 1024) . " KB, {$tabel->count()} tabel, $baris baris).");

    // Hanya cadangan terbaru yang disimpan; nama file memuat tanggal, jadi urutan nama = urutan waktu.
    $lama = collect($disk->files('database'))->filter(fn ($f) => str_ends_with($f, '.sql.gz'))->sort()->values();
    $buang = $lama->slice(0, max(0, $lama->count() - (int) $this->option('simpan')));
    if ($buang->isNotEmpty()) {
        $disk->delete($buang->all());
        $this->line('Cadangan lama dihapus: ' . $buang->implode(', '));
    }
})->purpose('Mencadangkan seluruh database ke bucket Cloudflare R2 yang tertutup');
