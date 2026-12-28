<?php

namespace App\Http\Controllers;

use App\Admin\Resources;
use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Pengurus;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Support\KompresGambar;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard()
    {
        $isi = [];
        $semua = Resources::all();
        foreach (['artikel', 'agenda', 'galeri', 'slide', 'pengurus', 'kader', 'buku'] as $key) {
            $r = $semua[$key];
            $isi[$key] = [
                'label' => $r['label'],
                'singular' => $r['singular'],
                'jumlah' => $r['model']::count(),
                'terakhir' => $r['model']::max('updated_at'),
            ];
        }

        $agenda = Agenda::akanDatang()->orderBy('tanggal')->take(4)->get();

        // Daftar hal yang sebaiknya segera dibereskan, urut dari yang paling penting.
        $perhatian = array_values(array_filter([
            auth()->user()->email === 'admin@contoh.test'
                ? ['Akun admin masih memakai email dan password bawaan.', route('admin.akun'), 'Ganti sekarang', true] : null,
            $agenda->isEmpty()
                ? ['Belum ada agenda mendatang. Kotak "Agenda terdekat" di beranda sedang kosong.', route('admin.create', 'agenda'), 'Tambah agenda', false] : null,
            $isi['galeri']['jumlah'] === 0
                ? ['Galeri masih kosong. Unggah dokumentasi kegiatan.', route('admin.create', 'galeri'), 'Unggah foto', false] : null,
            ($n = Artikel::whereNull('gambar')->count())
                ? [$n . ' artikel masih memakai ilustrasi, belum ada foto asli.', route('admin.index', 'artikel'), 'Lihat artikel', false] : null,
            ($n = Pengurus::whereNull('gambar')->count())
                ? [$n . ' pengurus belum punya foto.', route('admin.index', 'pengurus'), 'Lihat pengurus', false] : null,
            $isi['kader']['jumlah'] === 0
                ? ['Data kader belum diisi.', route('admin.create', 'kader'), 'Tambah kader', false] : null,
            $isi['buku']['jumlah'] === 0
                ? ['Koleksi perpustakaan masih kosong.', route('admin.create', 'buku'), 'Tambah buku', false] : null,
        ]));

        return view('admin.dashboard', [
            'isi' => $isi,
            'agenda' => $agenda,
            'artikel' => Artikel::orderByDesc('tanggal')->take(5)->get(),
            'perhatian' => $perhatian,
        ]);
    }

    public function akun()
    {
        return view('admin.akun', ['user' => auth()->user()]);
    }

    public function simpanAkun(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'password_lama' => ['required', 'current_password'],
        ], [], ['name' => 'nama', 'password' => 'password baru', 'password_lama' => 'password saat ini']);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('admin.akun')->with('toast', 'Akun berhasil diperbarui.');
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
            ->when(isset($r['order_awal']), fn ($w) => $w->orderBy(...$r['order_awal']))
            ->orderBy(...$r['order'])
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        // Setelah data terakhir di halaman terakhir dihapus, halaman itu kosong: pindah ke halaman terakhir yang masih ada.
        if ($items->isEmpty() && $items->currentPage() > 1) {
            return redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request, $items->lastPage()));
        }

        $daftar = $this->posisiDaftar($request, $items->currentPage());

        $menunggu = ($r['setujui'] ?? false) ? $r['model']::where('status', 'menunggu')->count() : 0;

        return view('admin.index', compact('r', 'resource', 'items', 'q', 'daftar', 'menunggu'));
    }

    public function create(string $resource)
    {
        $r = $this->resource($resource);

        return view('admin.form', ['r' => $r, 'resource' => $resource, 'item' => new $r['model'], 'datalist' => $this->datalist($r), 'daftar' => $this->posisiDaftar(request())]);
    }

    public function store(Request $request, string $resource)
    {
        $r = $this->resource($resource);
        $item = new $r['model'];

        if (($kolom = $r['unggah_banyak'] ?? null) && is_array($request->file($kolom))) {
            return $this->simpanBanyak($request, $r, $resource, $kolom);
        }
        $item->fill($this->validated($request, $r, $item))->save();

        return redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request))->with('toast', ucfirst($r['singular']) . ' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id)
    {
        $r = $this->resource($resource);

        return view('admin.form', ['r' => $r, 'resource' => $resource, 'item' => $r['model']::findOrFail($id), 'datalist' => $this->datalist($r), 'daftar' => $this->posisiDaftar(request())]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $r = $this->resource($resource);
        $item = $r['model']::findOrFail($id);
        $item->fill($this->validated($request, $r, $item))->save();

        // Kembali ke halaman daftar yang sama, langsung ke baris yang baru diubah.
        return redirect()->to(route('admin.index', [$resource] + $this->posisiDaftar($request)) . '#data-' . $item->id)
            ->with('toast', ucfirst($r['singular']) . ' berhasil disimpan.')->with('diubah', $item->id);
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $r = $this->resource($resource);
        $item = $r['model']::find($id);
        $kembali = redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request));

        // Data yang sudah tidak ada (tombol hapus terkirim dua kali, atau halaman daftar lama dari
        // tombol kembali) tidak lagi berujung 404: cukup kembali ke daftar dengan keterangan.
        if (! $item) {
            return $kembali->with(['toast' => ucfirst($r['singular']) . ' ini sudah terhapus sebelumnya.', 'toast_jenis' => 'info']);
        }
        $this->hapusItem($item);

        return $kembali->with('toast', ucfirst($r['singular']) . ' sudah dihapus.');
    }

    /** Menyetujui isian formulir publik (status "menunggu" menjadi "aktif"), satu atau beberapa sekaligus. */
    public function setujui(Request $request, string $resource, ?int $id = null)
    {
        $r = $this->resource($resource);
        abort_unless($r['setujui'] ?? false, 404);

        $ids = $id ? [$id] : array_slice(array_unique(array_map('intval', array_filter((array) $request->input('ids'), 'is_numeric'))), 0, 500);
        $jumlah = $ids ? $r['model']::whereIn('id', $ids)->where('status', 'menunggu')->update(['status' => 'aktif']) : 0;

        $pesan = $jumlah
            ? $jumlah . ' ' . $r['singular'] . ' disetujui dan kini tampil di halaman Data Kader.'
            : 'Tidak ada data menunggu verifikasi yang dipilih.';
        $kembali = redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request))
            ->with(['toast' => $pesan, 'toast_jenis' => $jumlah ? 'success' : 'info']);

        return $id && $jumlah ? $kembali->with('diubah', $id) : $kembali;
    }

    /** Menghapus beberapa data sekaligus dari kotak centang di daftar admin. */
    public function destroyBanyak(Request $request, string $resource)
    {
        $r = $this->resource($resource);
        // Hanya angka yang dipakai; paling banyak 500 sekali hapus (satu halaman daftar jauh di bawah itu).
        $ids = array_slice(array_unique(array_map('intval', array_filter((array) $request->input('ids'), 'is_numeric'))), 0, 500);
        if (! $ids) {
            return redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request))
                ->with(['toast' => 'Pilih minimal satu ' . $r['singular'] . ' untuk dihapus.', 'toast_jenis' => 'info']);
        }

        $items = $r['model']::whereIn('id', $ids)->get();
        $items->each(fn ($item) => $this->hapusItem($item));

        $pesan = $items->isEmpty()
            ? 'Data yang dipilih sudah terhapus sebelumnya.'
            : $items->count() . ' ' . $r['singular'] . ' sudah dihapus.';

        return redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request))->with(['toast' => $pesan, 'toast_jenis' => $items->isEmpty() ? 'info' : 'success']);
    }

    private function hapusItem(\Illuminate\Database\Eloquent\Model $item): void
    {
        if (! empty($item->gambar)) {
            \App\Support\Media::hapus($item->gambar);
        }
        $item->delete();
    }

    /**
     * Menambah beberapa foto sekaligus (galeri): satu baris data per foto, dengan isian lain
     * (keterangan, kategori, ilustrasi cadangan) yang sama untuk semua foto.
     */
    private function simpanBanyak(Request $request, array $r, string $resource, string $kolom): \Illuminate\Http\RedirectResponse
    {
        $data = $this->validated($request, $r, new $r['model']);
        $folder = $r['singular'] === 'foto' ? 'galeri' : Str::slug($r['label']);
        $sisi = $r['fields'][$kolom]['sisi'] ?? KompresGambar::SISI;

        // Kompres semua foto dulu; bila satu gagal, foto yang sudah tersimpan dihapus lagi dan tidak ada data yang masuk.
        $berkas = [];
        try {
            foreach ($request->file($kolom) as $file) {
                $berkas[] = KompresGambar::simpan($file, $folder, $sisi);
            }
        } catch (\RuntimeException $e) {
            \App\Support\Media::hapus($berkas);
            throw ValidationException::withMessages([$kolom => $e->getMessage()]);
        }

        // Posisi potongan tiap foto (bila resource punya isian fokus untuk kolom foto ini), urutannya sama dengan foto.
        $kolomFokus = collect($r['fields'])->search(fn ($f) => $f['type'] === 'fokus' && ($f['untuk'] ?? null) === $kolom);
        $fokus = $kolomFokus ? array_values((array) $request->input($kolomFokus, [])) : [];

        foreach ($berkas as $i => $path) {
            $baris = $data + [$kolom => $path];
            if ($kolomFokus) {
                $baris[$kolomFokus] = $fokus[$i] ?? null;
            }
            (new $r['model'])->fill($baris)->save();
        }

        $jumlah = count($berkas);
        $pesan = $jumlah === 1 ? ucfirst($r['singular']) . ' berhasil ditambahkan.' : "{$jumlah} {$r['singular']} berhasil ditambahkan.";

        return redirect()->route('admin.index', [$resource] + $this->posisiDaftar($request))->with('toast', $pesan);
    }

    /** Batas unggah dari pengaturan PHP server, dipakai formulir untuk menolak pilihan yang pasti gagal terkirim. */
    public static function batasUnggah(): array
    {
        $keByte = function (string $v): int {
            $v = trim($v);
            $n = (int) $v;
            return match (strtolower(substr($v, -1))) {
                'g' => $n * 1024 ** 3, 'm' => $n * 1024 ** 2, 'k' => $n * 1024, default => $n,
            };
        };
        $post = $keByte((string) ini_get('post_max_size'));

        return [
            'jumlah' => max(1, (int) ini_get('max_file_uploads') ?: 20),
            // Sisakan 256 KB untuk isian teks dan data formulir lain.
            'total' => $post > 0 ? max(1024 * 1024, $post - 256 * 1024) : 0,
        ];
    }

    /**
     * Posisi daftar (nomor halaman dan kata pencarian) yang dibawa dari daftar ke formulir lalu kembali lagi,
     * supaya setelah simpan atau hapus admin tidak dilempar ke halaman 1.
     */
    private function posisiDaftar(Request $request, ?int $halaman = null): array
    {
        $halaman ??= (int) $request->input('page', 1);
        $q = Str::limit(trim((string) $request->input('q', '')), 100, '');

        return array_filter([
            'page' => $halaman > 1 ? $halaman : null,
            'q' => $q !== '' ? $q : null,
        ]);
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
                // Batas unggah 2 MB per foto. Browser sudah mengecilkan foto besar sebelum dikirim (lihat app.js).
                $aturanFoto = ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=8000,max_height=8000'];
                if (! $item->exists && ($r['unggah_banyak'] ?? null) === $name && is_array($request->file($name))) {
                    $rules[$name] = ['array', 'max:' . static::batasUnggah()['jumlah']];
                    $rules[$name . '.*'] = $aturanFoto;
                    $labels[$name . '.*'] = 'foto';
                } else {
                    $rules[$name] = ['nullable', ...$aturanFoto];
                }
                continue;
            }
            if ($f['type'] === 'fokus') {
                // Nilai object-position "x% y%". Saat unggah banyak foto, satu nilai per foto (urutan sama dengan foto).
                $polaFokus = ['nullable', 'string', 'regex:/^\d{1,3}(\.\d)?% \d{1,3}(\.\d)?%$/'];
                if (is_array($request->input($name))) {
                    $rules[$name] = ['array'];
                    $rules[$name . '.*'] = $polaFokus;
                } else {
                    $rules[$name] = $polaFokus;
                }
                continue;
            }
            if ($f['type'] === 'wilayah') {
                $rules[$name] = ['nullable', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'];
                continue;
            }
            if ($f['type'] === 'centang') {
                $rules[$name] = ['nullable', 'array'];
                $rules[$name . '.*'] = [Rule::in(array_map('strval', array_keys($f['options'])))];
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
                case 'centang':
                    // Tidak ada yang dicentang = tidak terkirim sama sekali, jadi diisi daftar kosong.
                    $data[$name] = array_values($data[$name] ?? []);
                    break;
                case 'tags':
                    $data[$name] = collect(explode(',', (string) ($data[$name] ?? '')))
                        ->map(fn ($t) => trim($t))->filter()->unique()->values()->all();
                    break;
                case 'paragraphs':
                    $data[$name] = collect(preg_split('/\R\s*\R/', (string) $data[$name]))
                        ->map(fn ($p) => trim(preg_replace('/\s*\R\s*/', ' ', $p)))->filter()->values()->all();
                    break;
                case 'wilayah':
                    // Simpan juga nama provinsi sampai kelurahan supaya data mudah dibaca tanpa tabel wilayah.
                    $rincian = filled($data[$name] ?? null) ? Wilayah::rincian($data[$name]) : null;
                    if (filled($data[$name] ?? null) && ! $rincian) {
                        throw ValidationException::withMessages([$name => 'Pilih alamat sampai kelurahan/desa dari daftar.']);
                    }
                    $data += $rincian ?? ['provinsi' => null, 'kabupaten' => null, 'kecamatan' => null, 'kelurahan' => null];
                    break;
                case 'fokus':
                    if (is_array($data[$name] ?? null)) {
                        unset($data[$name]); // banyak foto: dipasang per foto oleh simpanBanyak()
                    }
                    break;
                case 'image':
                    unset($data[$name]);
                    if (is_array($request->file($name))) {
                        break; // banyak foto: disimpan satu per satu oleh simpanBanyak()
                    }
                    if ($request->hasFile($name)) {
                        $this->hapusGambar($item);
                        try {
                            $data[$name] = KompresGambar::simpan($request->file($name), $r['singular'] === 'foto' ? 'galeri' : Str::slug($r['label']), $f['sisi'] ?? KompresGambar::SISI);
                        } catch (\RuntimeException $e) {
                            throw ValidationException::withMessages([$name => $e->getMessage()]);
                        }
                    } elseif ($request->boolean('hapus_' . $name)) {
                        $this->hapusGambar($item);
                        $data[$name] = null;
                    }
                    break;
            }
        }

        // Isian yang mengikuti isian lain (rayon mengikuti komisariat): harus cocok dengan induknya.
        foreach ($r['fields'] as $name => $f) {
            if (empty($f['ikut']) || ! array_key_exists($name, $data)) {
                continue;
            }
            $boleh = $f['peta'][$data[$f['ikut']] ?? null] ?? [];
            if (! $boleh) {
                $data[$name] = null;
            } elseif (filled($data[$name]) && ! in_array($data[$name], $boleh, true)) {
                throw ValidationException::withMessages([$name => $f['label'] . ' ini bukan bagian dari ' . strtolower($r['fields'][$f['ikut']]['label'] ?? $f['ikut']) . ' yang dipilih.']);
            }
        }

        // Isian pilihan tidak wajib yang punya nilai bawaan (misalnya ilustrasi cadangan): kosong = nilai lama atau bawaan.
        foreach ($r['fields'] as $name => $f) {
            if (isset($f['bawaan']) && array_key_exists($name, $data) && blank($data[$name])) {
                $data[$name] = $item->{$name} ?: $f['bawaan'];
            }
        }

        if (filled($data['no_wa'] ?? null)) {
            $data['no_wa'] = IsiKaderController::rapikanWa($data['no_wa']);
        }

        if (array_key_exists('slug', $r['fields']) && empty($data['slug'])) {
            $data['slug'] = $this->slugUnik($r['model'], $data['judul'], $item);
        }

        return $data;
    }

    private function hapusGambar(Model $item): void
    {
        if (! empty($item->gambar)) {
            \App\Support\Media::hapus($item->gambar);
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
