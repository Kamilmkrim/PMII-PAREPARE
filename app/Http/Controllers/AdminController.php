<?php

namespace App\Http\Controllers;

use App\Admin\Resources;
use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Kader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $hitung = [];
        foreach (Resources::all() as $key => $r) {
            $hitung[$key] = ['label' => $r['label'], 'jumlah' => $r['model']::count()];
        }

        return view('admin.dashboard', [
            'hitung' => $hitung,
            'agenda' => Agenda::akanDatang()->orderBy('tanggal')->take(5)->get(),
            'artikel' => Artikel::orderByDesc('tanggal')->take(5)->get(),
            'alumni' => Kader::where('status', 'alumni')->count(),
        ]);
    }

    public function index(Request $request, string $resource)
    {
        $r = $this->resource($resource);
        $q = trim((string) $request->query('q', ''));

        $items = $r['model']::query()
            ->when($q !== '', fn ($w) => $w->where(function ($s) use ($r, $q) {
                foreach ($r['search'] as $kolom) {
                    $s->orWhere($kolom, 'like', "%{$q}%");
                }
            }))
            ->orderBy(...$r['order'])
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.index', compact('r', 'resource', 'items', 'q'));
    }

    public function create(string $resource)
    {
        $r = $this->resource($resource);

        return view('admin.form', ['r' => $r, 'resource' => $resource, 'item' => new $r['model'], 'datalist' => $this->datalist($r)]);
    }

    public function store(Request $request, string $resource)
    {
        $r = $this->resource($resource);
        $item = new $r['model'];
        $item->fill($this->validated($request, $r, $item))->save();

        return redirect()->route('admin.index', $resource)->with('toast', ucfirst($r['singular']) . ' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id)
    {
        $r = $this->resource($resource);

        return view('admin.form', ['r' => $r, 'resource' => $resource, 'item' => $r['model']::findOrFail($id), 'datalist' => $this->datalist($r)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $r = $this->resource($resource);
        $item = $r['model']::findOrFail($id);
        $item->fill($this->validated($request, $r, $item))->save();

        return redirect()->route('admin.index', $resource)->with('toast', ucfirst($r['singular']) . ' berhasil disimpan.');
    }

    public function destroy(string $resource, int $id)
    {
        $r = $this->resource($resource);
        $item = $r['model']::findOrFail($id);
        if (! empty($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }
        $item->delete();

        return redirect()->route('admin.index', $resource)->with('toast', ucfirst($r['singular']) . ' sudah dihapus.');
    }

    private function resource(string $key): array
    {
        $r = Resources::get($key);
        abort_unless($r, 404);

        return $r;
    }

    /** Saran isian untuk field teks yang memakai datalist (misalnya daftar kelompok pengurus). */
    private function datalist(array $r): array
    {
        $out = [];
        foreach ($r['fields'] as $name => $f) {
            if (! empty($f['datalist'])) {
                $out[$name] = $r['model']::query()->distinct()->orderBy($name)->pluck($name)->all();
            }
        }

        return $out;
    }

    private function validated(Request $request, array $r, Model $item): array
    {
        $rules = [];
        $labels = [];
        foreach ($r['fields'] as $name => $f) {
            // Singkatan seperti "NIM" tetap huruf besar, label lain jadi huruf kecil di pesan galat.
            $labels[$name] = mb_strtoupper($f['label']) === $f['label'] ? $f['label'] : mb_strtolower($f['label']);
            if ($f['type'] === 'image') {
                $rules[$name] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . ($f['max'] ?? 2048)];
                continue;
            }
            $aturan = $f['rules'] ?? ['nullable'];
            if ($f['type'] === 'select') {
                $aturan[] = Rule::in(array_keys($f['options']));
            }
            $rules[$name] = array_map(
                fn ($a) => is_string($a) ? str_replace('{id}', $item->exists ? (string) $item->getKey() : 'NULL', $a) : $a,
                $aturan
            );
        }

        $data = $request->validate($rules, [], $labels);

        foreach ($r['fields'] as $name => $f) {
            switch ($f['type']) {
                case 'tags':
                    $data[$name] = collect(explode(',', (string) ($data[$name] ?? '')))
                        ->map(fn ($t) => trim($t))->filter()->unique()->values()->all();
                    break;
                case 'paragraphs':
                    $data[$name] = collect(preg_split('/\R\s*\R/', (string) $data[$name]))
                        ->map(fn ($p) => trim(preg_replace('/\s*\R\s*/', ' ', $p)))->filter()->values()->all();
                    break;
                case 'image':
                    unset($data[$name]);
                    if ($request->hasFile($name)) {
                        $this->hapusGambar($item);
                        $data[$name] = $request->file($name)->store($r['singular'] === 'foto' ? 'galeri' : Str::slug($r['label']), 'public');
                    } elseif ($request->boolean('hapus_' . $name)) {
                        $this->hapusGambar($item);
                        $data[$name] = null;
                    }
                    break;
            }
        }

        if (array_key_exists('slug', $r['fields']) && empty($data['slug'])) {
            $data['slug'] = $this->slugUnik($r['model'], $data['judul'], $item);
        }

        return $data;
    }

    private function hapusGambar(Model $item): void
    {
        if (! empty($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }
    }

    private function slugUnik(string $model, string $judul, Model $item): string
    {
        $dasar = Str::slug($judul) ?: 'artikel';
        $slug = $dasar;
        $i = 2;
        while ($model::where('slug', $slug)->when($item->exists, fn ($q) => $q->whereKeyNot($item->getKey()))->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}
