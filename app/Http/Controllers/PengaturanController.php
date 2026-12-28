<?php

namespace App\Http\Controllers;

use App\Admin\TeksSitus;
use App\Models\Pengaturan;
use App\Support\KompresGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/** Menu admin "Teks & gambar situs": ubah teks dan gambar halaman tanpa menyentuh kode. */
class PengaturanController extends Controller
{
    public function index()
    {
        $bagian = TeksSitus::bagian();
        $diubah = Pengaturan::pluck('kunci')->flip();

        return view('admin.teks-situs', compact('bagian', 'diubah'));
    }

    public function update(Request $request, string $bagian)
    {
        $b = TeksSitus::bagian()[$bagian] ?? abort(404);
        $nama = fn ($kunci) => str_replace('.', '__', $kunci);

        $rules = [];
        $label = [];
        foreach ($b['fields'] as $kunci => $f) {
            $label[$nama($kunci)] = strtolower($f['label']);
            $rules[$nama($kunci)] = match ($f['type']) {
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=8000,max_height=8000'],
                'url' => ['nullable', 'url', 'max:500'],
                'email' => ['nullable', 'email', 'max:255'],
                'konten', 'textarea' => ['nullable', 'string', 'max:10000'],
                default => ['nullable', 'string', 'max:' . ($f['max'] ?? 255)],
            };
        }
        $request->validate($rules, [], $label);

        $berubah = 0;
        foreach ($b['fields'] as $kunci => $f) {
            $input = $nama($kunci);
            $lama = Pengaturan::where('kunci', $kunci)->first();

            if ($f['type'] === 'image') {
                if ($request->hasFile($input)) {
                    try {
                        $path = KompresGambar::simpan($request->file($input), 'situs', $f['sisi'] ?? KompresGambar::SISI);
                    } catch (\RuntimeException $e) {
                        throw ValidationException::withMessages([$input => $e->getMessage()]);
                    }
                    $this->hapusFile($lama?->nilai);
                    Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $path]);
                    $berubah++;
                } elseif ($request->boolean('hapus_' . $input) && $lama) {
                    $this->hapusFile($lama->nilai);
                    $lama->delete();
                    $berubah++;
                }

                continue;
            }

            if (! $request->exists($input)) {
                continue; // Isian tidak ikut terkirim: biarkan apa adanya.
            }
            $nilai = trim(str_replace("\r\n", "\n", (string) $request->input($input, '')));
            $bawaan = (string) TeksSitus::bawaan($kunci);
            if ($nilai === trim(str_replace("\r\n", "\n", $bawaan))) {
                // Sama dengan bawaan: tidak perlu disimpan.
                if ($lama) {
                    $lama->delete();
                    $berubah++;
                }
            } elseif (! $lama || $lama->nilai !== $nilai) {
                Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
                $berubah++;
            }
        }

        return redirect()->to(route('admin.teks') . '#' . $bagian)
            ->with('toast', $berubah ? "{$b['judul']}: {$berubah} perubahan disimpan." : 'Tidak ada perubahan.');
    }

    public function reset(string $bagian)
    {
        $b = TeksSitus::bagian()[$bagian] ?? abort(404);
        $baris = Pengaturan::whereIn('kunci', array_keys($b['fields']))->get();
        foreach ($baris as $p) {
            if (($b['fields'][$p->kunci]['type'] ?? null) === 'image') {
                $this->hapusFile($p->nilai);
            }
            $p->delete();
        }

        return redirect()->to(route('admin.teks') . '#' . $bagian)
            ->with('toast', "{$b['judul']}: dikembalikan ke teks bawaan.");
    }

    private function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'situs/')) {
            \App\Support\Media::hapus($path);
        }
    }
}
