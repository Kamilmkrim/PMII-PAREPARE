<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Akun kader tidak masuk panel admin; diarahkan ke halaman data pribadinya. */
class BukanKader
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->isKader()) {
            return redirect()->route('kader.saya');
        }

        return $next($request);
    }
}
