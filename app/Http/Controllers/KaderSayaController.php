<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Halaman "Data pribadi saya" untuk akun kader: melihat biodata sendiri, memperbaruinya, dan mengganti sandi.
 * Komisariat, rayon, jenjang formal, tahun MAPABA, dan status validasi dikunci (diatur pengurus).
 */
class KaderSayaController extends Controller
{
    public function tampil(Request $request)
    {
        $kader = $this->kader($request);

        return view('pages.kader-saya', ['kader' => $kader, 'user' => $request->user()]);
    }

    public function simpan(Request $request)
    {
        $kader = $this->kader($request);
        $aturan = IsiKaderController::aturan(false, $kader->komisariat);
        $data = $request->validate(array_intersect_key($aturan, array_flip(['nama', 'tempat_lahir', 'tanggal_lahir', 'kode_wilayah', 'jalan', 'no_wa', 'sosmed', 'hobi', 'minat_bakat', 'motto'])) + [
            'jenjang_informal' => ['nullable', 'string', 'max:1000'],
        ], IsiKaderController::pesan(), IsiKaderController::label());

        $wilayah = Wilayah::rincian($data['kode_wilayah']);
        if (! $wilayah) {
            throw ValidationException::withMessages(['kode_wilayah' => 'Pilih alamat sampai kelurahan/desa dari daftar.']);
        }
        $data['nama'] = preg_replace('/\s+/', ' ', trim($data['nama']));
        $data['no_wa'] = IsiKaderController::rapikanWa($data['no_wa']);
        $data['jenjang_informal'] = collect(explode(',', (string) ($data['jenjang_informal'] ?? '')))->map(fn ($j) => trim($j))->filter()->unique()->values()->all();

        $kader->fill($data + $wilayah)->save();
        $request->user()->forceFill(['name' => $kader->nama])->save();

        return redirect()->route('kader.saya')->with('toast', 'Data pribadi Anda sudah disimpan.');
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

        return redirect()->route('kader.saya')->with('toast', 'Sandi baru sudah berlaku.');
    }

    private function kader(Request $request)
    {
        $u = $request->user();
        abort_unless($u->isKader() && $u->kader, 403, 'Halaman ini untuk akun kader.');

        return $u->kader;
    }
}
