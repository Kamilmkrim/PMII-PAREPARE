<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Akun yang dinonaktifkan super admin langsung keluar pada permintaan berikutnya. */
class AkunAktif
{
    public function handle(Request $request, Closure $next)
    {
        if (($u = $request->user()) && ! $u->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Akun ini sedang dinonaktifkan. Hubungi super admin.']);
        }

        return $next($request);
    }
}
