<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Menu pengaturan situs dan pengelolaan akun hanya untuk super admin. */
class HanyaSuper
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isSuper(), 403, 'Menu ini hanya untuk super admin.');

        return $next($request);
    }
}
