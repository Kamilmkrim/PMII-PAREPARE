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
            $kelompok[$jenis] = $j + ['item' => $item, 'pakai' => $pakai];
        }

        return view('admin.pilihan', compact('kelompok'));
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis');
        abort_unless(JenisPilihan::get($jenis), 404);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('pilihans', 'nama')->where('jenis', $jenis)],
        ], [], ['nama' => 'nama pilihan']);

        Pilihan::create(['jenis' => $jenis, 'nama' => trim($data['nama']), 'urutan' => (int) Pilihan::where('jenis', $jenis)->max('urutan') + 1]);

        return $this->kembali($jenis, '"' . trim($data['nama']) . '" ditambahkan.');
    }

    public function update(Request $request, Pilihan $pilihan)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('pilihans', 'nama')->where('jenis', $pilihan->jenis)->ignore($pilihan->id)],
        ], [], ['nama' => 'nama pilihan']);
        $baru = trim($data['nama']);
        $lama = $pilihan->nama;

        // Data yang memakai nama lama ikut diganti, supaya artikel/kader tidak kehilangan kategorinya.
        DB::transaction(function () use ($pilihan, $baru, $lama) {
            $j = JenisPilihan::get($pilihan->jenis);
            $j['model']::where($j['kolom'], $lama)->update([$j['kolom'] => $baru]);
            $pilihan->update(['nama' => $baru]);
        });

        return $this->kembali($pilihan->jenis, $lama === $baru ? 'Tidak ada perubahan.' : '"' . $lama . '" diganti menjadi "' . $baru . '".');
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
        if ($n = $pilihan->jumlahDipakai()) {
            return $this->kembali($pilihan->jenis, '"' . $pilihan->nama . '" masih dipakai ' . $n . ' data. Pindahkan dulu datanya ke pilihan lain.');
        }
        $pilihan->delete();

        return $this->kembali($pilihan->jenis, '"' . $pilihan->nama . '" dihapus.');
    }

    private function kembali(string $jenis, string $pesan)
    {
        return redirect()->to(route('admin.pilihan') . '#' . $jenis)->with('toast', $pesan);
    }
}
