<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan untuk setiap halaman:
 * - X-Frame-Options: halaman (terutama panel admin) tidak bisa dipasang di iframe situs lain (clickjacking).
 * - X-Content-Type-Options: browser tidak menebak jenis file sendiri.
 * - Referrer-Policy: alamat lengkap (termasuk kode admin) tidak bocor ke situs lain lewat tautan keluar.
 * - Strict-Transport-Security: setelah sekali dibuka lewat HTTPS, browser selalu memakai HTTPS.
 * Versi PHP (X-Powered-By) juga tidak ditampilkan.
 */
class HeaderKeamanan
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }
        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        return $response;
    }
}
