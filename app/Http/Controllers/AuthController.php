<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        // Pengurus biro yang dihubungi bila lupa password (koordinator lebih dulu).
        $biro = \App\Models\Pengurus::where('grup', config('organisasi.login.lupa_biro'))->orderBy('urutan')->get();

        return view('pages.login', compact('biro'));
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($data + ['aktif' => true], $request->boolean('ingat'))) {
            // Sandi benar tapi akun dinonaktifkan super admin: beri tahu dengan jelas.
            $nonaktif = Auth::validate($data) && ! \App\Models\User::where('email', $data['email'])->value('aktif');

            return redirect()->route('login')
                ->withErrors(['email' => $nonaktif ? 'Akun ini sedang dinonaktifkan. Hubungi super admin.' : 'Email atau password tidak cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Akun kader langsung ke data pribadinya; pengurus ke panel admin.
        if (Auth::user()->isKader()) {
            return redirect()->route('kader.saya')->with('toast', 'Selamat datang, Sahabat ' . Auth::user()->name . '.');
        }

        return redirect()->intended(route('admin.dashboard'))->with('toast', 'Selamat datang, ' . Auth::user()->name . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('toast', 'Anda sudah keluar.');
    }
}
