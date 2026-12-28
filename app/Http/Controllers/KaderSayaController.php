<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Halaman ubah data pribadi untuk akun kader: memperbarui biodata dan jenjang kaderisasi sendiri, serta mengganti sandi.
 * Komisariat, rayon, tahun MAPABA, dan status validasi dikunci (diatur pengurus).
 */
class KaderSayaController extends Controller
{
    public function tampil(Request $request)
    {
        $kader = $this->kader($request);

        return view('pages.kader-saya', ['kader' => $kader, 'user' => $request->user(), 'jenjang' => \App\Models\Pilihan::daftar('jenjang')]);
    }

    public function simpan(Request $request)
    {
        $kader = $this->kader($request);
        $aturan = IsiKaderController::aturan(false, $kader->komisariat);
        $boleh = ['nama', 'tempat_lahir', 'tanggal_lahir', 'kode_wilayah', 'jalan', 'no_wa', 'sosmed', 'hobi', 'minat_bakat', 'motto',
            'jenis_formal', 'jenis_informal', 'jenjang_formal', 'jenjang_formal.*', 'jenjang_informal', 'jenjang_informal.*'];
        $data = $request->validate(array_intersect_key($aturan, array_flip($boleh)), IsiKaderController::pesan(), IsiKaderController::label());

        // Jenjang: hanya jenis yang dicentang yang dipakai; informal dibersihkan dari baris kosong.
        $data['jenjang_formal'] = ! empty($data['jenis_formal']) ? $data['jenjang_formal'] ?? [] : [];
        $data['jenjang_informal'] = ! empty($data['jenis_informal'])
            ? collect($data['jenjang_informal'] ?? [])->map(fn ($j) => trim((string) $j))->filter()->unique()->values()->all()
            : [];
        if (! empty($data['jenis_informal']) && ! $data['jenjang_informal']) {
            throw ValidationException::withMessages(['jenjang_informal' => 'Tulis minimal satu kaderisasi informal yang sudah diikuti.']);
        }
        unset($data['jenis_formal'], $data['jenis_informal']);

        $wilayah = Wilayah::rincian($data['kode_wilayah']);
        if (! $wilayah) {
            throw ValidationException::withMessages(['kode_wilayah' => 'Pilih alamat sampai kelurahan/desa dari daftar.']);
        }
        $data['nama'] = preg_replace('/\s+/', ' ', trim($data['nama']));
        $data['no_wa'] = IsiKaderController::rapikanWa($data['no_wa']);

        $kader->fill($data + $wilayah)->save();
        $request->user()->forceFill(['name' => $kader->nama])->save();

        return redirect()->route('kader')->with('toast', 'Data pribadi Anda sudah disimpan.');
    }

    public function sandi(Request $request)
    {
        $kader = $this->kader($request);
        $data = $request->validateWithBag('sandi', [
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], ['password_lama' => 'sandi saat ini', 'password' => 'sandi baru']);

        $request->user()->forceFill(['password' => $data['password']])->save();
        // Sandi awal tidak lagi berlaku, jadi tidak perlu disimpan untuk disalin pengurus.
        $kader->forceFill(['sandi_awal' => null])->saveQuietly();

        return redirect()->route('kader')->with('toast', 'Sandi baru sudah berlaku.');
    }

    private function kader(Request $request)
    {
        $u = $request->user();
        abort_unless($u->isKader() && $u->kader, 403, 'Halaman ini untuk akun kader.');

        return $u->kader;
    }
}
