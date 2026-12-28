<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Parameter alamat (query string) di situs ini selalu satu nilai: ?q=, ?kat=, ?page=, dan seterusnya.
 * Nilai berbentuk array (?q[]=x) dibuang sebelum sampai ke controller, supaya tidak memicu error 500
 * di kode yang membaca nilainya sebagai teks atau meneruskannya ke route().
 */
class BuangQueryArray
{
    public function handle(Request $request, Closure $next): Response
    {
        $query = $request->query->all();
        $bersih = array_filter($query, fn ($nilai) => ! is_array($nilai));
        if (count($bersih) !== count($query)) {
            $request->query->replace($bersih);
        }

        return $next($request);
    }
}
