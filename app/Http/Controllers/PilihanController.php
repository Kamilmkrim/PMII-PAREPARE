<?php

namespace App\Http\Controllers;

use App\Admin\JenisPilihan;
use App\Models\Pilihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Menu admin "Kategori & pilihan": tambah, ganti nama, ubah urutan, dan hapus isi daftar pilihan. */
class PilihanController extends Controller
{
    public function index()
    {
        $kelompok = [];
        foreach (JenisPilihan::all() as $jenis => $j) {
            $item = Pilihan::where('jenis', $jenis)->orderBy('urutan')->orderBy('id')->get();
            $pakai = $j['model']::query()->selectRaw("{$j['kolom']} as nama, count(*) as jumlah")->groupBy($j['kolom'])->pluck('jumlah', 'nama');
            // Daftar induk (misalnya komisariat untuk rayon) untuk dropdown di tiap baris.
            $induk = isset($j['induk']) ? Pilihan::where('jenis', $j['induk'])->orderBy('urutan')->orderBy('id')->get(['id', 'nama']) : null;
            $kelompok[$jenis] = $j + ['item' => $item, 'pakai' => $pakai, 'daftar_induk' => $induk];
        }

        return view('admin.pilihan', compact('kelompok'));
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis');
        abort_unless(JenisPilihan::get($jenis), 404);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('pilihans', 'nama')->where('jenis', $jenis)],
        ] + $this->aturanInduk($jenis), [], ['nama' => 'nama pilihan', 'induk_id' => 'komisariat']);

        Pilihan::create(['jenis' => $jenis, 'nama' => trim($data['nama']), 'induk_id' => $data['induk_id'] ?? null, 'urutan' => (int) Pilihan::where('jenis', $jenis)->max('urutan') + 1]);

        return $this->kembali($jenis, '"' . trim($data['nama']) . '" ditambahkan.');
    }

    public function update(Request $request, Pilihan $pilihan)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('pilihans', 'nama')->where('jenis', $pilihan->jenis)->ignore($pilihan->id)],
        ] + $this->aturanInduk($pilihan->jenis), [], ['nama' => 'nama pilihan', 'induk_id' => 'komisariat']);
        $baru = trim($data['nama']);
        $lama = $pilihan->nama;
        $indukBerubah = array_key_exists('induk_id', $data) && (int) $data['induk_id'] !== (int) $pilihan->induk_id;

        // Data yang memakai nama lama ikut diganti, supaya artikel/kader tidak kehilangan kategorinya.
        DB::transaction(function () use ($pilihan, $baru, $lama) {
            $j = JenisPilihan::get($pilihan->jenis);
            $j['model']::where($j['kolom'], $lama)->update([$j['kolom'] => $baru]);
            $pilihan->update(['nama' => $baru] + (array_key_exists('induk_id', $data) ? ['induk_id' => $data['induk_id']] : []));
        });

        $pesan = match (true) {
            $lama !== $baru => '"' . $lama . '" diganti menjadi "' . $baru . '".',
            $indukBerubah => '"' . $baru . '" dipindah ke ' . (Pilihan::find($data['induk_id'])?->nama ?? 'tanpa komisariat') . '.',
            default => 'Tidak ada perubahan.',
        };

        return $this->kembali($pilihan->jenis, $pesan);
    }

    public function geser(Request $request, Pilihan $pilihan)
    {
        $naik = $request->input('arah') === 'naik';
        $semua = Pilihan::where('jenis', $pilihan->jenis)->orderBy('urutan')->orderBy('id')->get()->values();
        $i = $semua->search(fn ($p) => $p->id === $pilihan->id);
        $j = $naik ? $i - 1 : $i + 1;
        if ($j >= 0 && $j < $semua->count()) {
            $urut = $semua->pluck('id')->all();
            [$urut[$i], $urut[$j]] = [$urut[$j], $urut[$i]];
            foreach ($urut as $n => $id) {
                Pilihan::whereKey($id)->update(['urutan' => $n + 1]);
            }
        }

        return $this->kembali($pilihan->jenis, 'Urutan disimpan.');
    }

    public function destroy(Pilihan $pilihan)
    {
        if ($n = $pilihan->anak()->count()) {
            return $this->kembali($pilihan->jenis, '"' . $pilihan->nama . '" masih punya ' . $n . ' rayon. Pindahkan atau hapus rayonnya dulu.');
        }
        if ($n = $pilihan->jumlahDipakai()) {
            return $this->kembali($pilihan->jenis, '"' . $pilihan->nama . '" masih dipakai ' . $n . ' data. Pindahkan dulu datanya ke pilihan lain.');
        }
        $pilihan->delete();

        return $this->kembali($pilihan->jenis, '"' . $pilihan->nama . '" dihapus.');
    }

    /** Pilihan yang punya induk (rayon) wajib memilih induknya (komisariat). */
    private function aturanInduk(string $jenis): array
    {
        $induk = JenisPilihan::get($jenis)['induk'] ?? null;

        return $induk ? ['induk_id' => ['required', Rule::exists('pilihans', 'id')->where('jenis', $induk)]] : [];
    }

    private function kembali(string $jenis, string $pesan)
    {
        return redirect()->to(route('admin.pilihan') . '#' . $jenis)->with('toast', $pesan);
    }
}
