<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['super' => \App\Http\Middleware\HanyaSuper::class, 'pengurus' => \App\Http\Middleware\BukanKader::class]);
        $middleware->appendToGroup('web', \App\Http\Middleware\BuangQueryArray::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\HeaderKeamanan::class);
        // Sandi diganti atau direset: sesi dan cookie "ingat saya" lain milik akun itu ikut keluar.
        $middleware->appendToGroup('web', \Illuminate\Session\Middleware\AuthenticateSession::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\AkunAktif::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\HitungKunjungan::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Form dikirim dengan token sesi lama (halaman terlalu lama terbuka, atau sesi berganti karena login/keluar di tab lain).
        // Ganti halaman "419 Page Expired" dengan kembali ke form, isian tetap ada, dan pesan yang jelas.
        // Laravel mengubah TokenMismatchException menjadi HttpException 419 sebelum callback ini dipanggil.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi habis. Muat ulang halaman lalu coba lagi.'], 419);
            }
            if ($request->routeIs('logout')) {
                return redirect()->route('beranda');
            }
            $pesan = 'Sesi halaman ini sudah habis. Silakan kirim ulang.';

            $kembali = redirect()->back(fallback: route('beranda'))
                ->withInput($request->except(['_token', '_method', 'password', 'password_confirmation', 'password_lama']))
                ->withErrors(['sesi' => $pesan]);

            // Halaman login sudah menampilkan pesan error di atas form; halaman lain memakai toast.
            return $request->routeIs('login') ? $kembali : $kembali->with('toast', $pesan);
        });
    })->create();
