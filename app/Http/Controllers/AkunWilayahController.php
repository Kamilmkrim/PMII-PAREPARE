<?php

namespace App\Http\Controllers;

use App\Models\Pilihan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Panel super admin "Akun komisariat & rayon": satu akun login untuk setiap komisariat dan rayon
 * yang ada di menu Kategori & pilihan. Email dan sandi diisi super admin.
 */
class AkunWilayahController extends Controller
{
    public function index()
    {
        $akun = User::whereNotNull('pilihan_id')->get()->keyBy('pilihan_id');
        $komisariat = Pilihan::where('jenis', 'komisariat')->orderBy('urutan')->orderBy('id')
            ->with(['anak' => fn ($q) => $q->orderBy('urutan')->orderBy('id')])->get();
        $rayonLepas = Pilihan::where('jenis', 'rayon')->whereNull('induk_id')->orderBy('urutan')->get();

        return view('admin.akun-wilayah', [
            'komisariat' => $komisariat,
            'rayonLepas' => $rayonLepas,
            'akun' => $akun,
            'superAdmin' => User::where('peran', 'super')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, Pilihan $pilihan)
    {
        abort_unless(in_array($pilihan->jenis, ['komisariat', 'rayon'], true), 404);
        if (User::where('pilihan_id', $pilihan->id)->exists()) {
            return $this->kembali($pilihan, '"' . $pilihan->nama . '" sudah punya akun.', 'info');
        }

        $data = $request->validateWithBag('p' . $pilihan->id, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], ['name' => 'nama akun', 'password' => 'sandi']);

        User::create($data + ['peran' => $pilihan->jenis, 'pilihan_id' => $pilihan->id, 'aktif' => true]);

        return $this->kembali($pilihan, 'Akun ' . $pilihan->nama . ' dibuat. Bagikan email dan sandinya ke pengurus ' . $pilihan->jenis . ' tersebut.');
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isSuper(), 404);
        $data = $request->validateWithBag('u' . $user->id, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'aktif' => ['nullable', 'boolean'],
        ], [], ['name' => 'nama akun', 'password' => 'sandi baru']);

        $user->fill(['name' => $data['name'], 'email' => $data['email'], 'aktif' => $request->boolean('aktif')]);
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return $this->kembali($user->pilihan, 'Akun ' . $user->labelPeran() . ' disimpan' . (! empty($data['password']) ? ', sandi baru berlaku.' : '.'));
    }

    public function destroy(User $user)
    {
        abort_if($user->isSuper(), 404);
        $pilihan = $user->pilihan;
        $label = $user->labelPeran();
        $user->delete();

        return $this->kembali($pilihan, 'Akun ' . $label . ' dihapus. Jejak validasinya tetap tersimpan.');
    }

    private function kembali(?Pilihan $p, string $pesan, string $jenis = 'success')
    {
        return redirect()->to(route('admin.akun-wilayah') . ($p ? '#akun-' . $p->id : ''))->with(['toast' => $pesan, 'toast_jenis' => $jenis]);
    }
}
