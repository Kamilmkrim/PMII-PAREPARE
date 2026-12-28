<?php

namespace App\Http\Middleware;

use App\Models\Artikel;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menambah angka kunjungan untuk halaman publik yang berhasil dibuka, dan angka "dilihat" untuk artikel.
 * Tidak dihitung: akun yang sedang login (admin, pengurus, kader), bot dan pratinjau tautan, serta prefetch peramban.
 */
class HitungKunjungan
{
    /** Nama rute yang dihitung, dengan label yang tampil di dasbor. */
    public const HALAMAN = [
        'beranda' => 'Beranda',
        'pengurus' => 'Pengurus',
        'galeri' => 'Galeri',
        'agenda' => 'Agenda',
        'agenda.show' => 'Detail agenda',
        'blog' => 'Blog',
        'blog.show' => 'Artikel',
        'perpus' => 'Perpustakaan',
        'perpus.show' => 'Detail buku',
        'isi-kader' => 'Formulir kader',
    ];

    private const BOT = '/bot|crawl|spider|slurp|facebookexternalhit|facebookcatalog|whatsapp|telegram|twitter|discord|slack|skype|preview|curl|wget|python|java\/|go-http|headless|lighthouse|pingdom|uptime|monitor|scan/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $rute = $request->route()?->getName();
        if (! isset(self::HALAMAN[$rute])
            || ! $request->isMethod('GET')
            || $response->getStatusCode() !== 200
            || $request->user()
            || $request->ajax()
            || in_array(strtolower((string) $request->header('Sec-Purpose', $request->header('Purpose', ''))), ['prefetch', 'prefetch;prerender'], true)
            || preg_match(self::BOT, (string) $request->userAgent() ?: 'bot')) {
            return $response;
        }

        try {
            DB::table('kunjungans')->upsert(
                [['tanggal' => now()->toDateString(), 'halaman' => $rute, 'jumlah' => 1]],
                ['tanggal', 'halaman'],
                ['jumlah' => DB::raw('kunjungans.jumlah + 1')],
            );

            // Hitungan per artikel. Lewat query builder supaya updated_at artikel tidak ikut berubah.
            if ($rute === 'blog.show' && ($artikel = $request->route('artikel')) instanceof Artikel) {
                DB::table('artikels')->where('id', $artikel->id)->increment('dilihat');
            }
        } catch (\Throwable $e) {
            report($e); // Hitungan gagal tidak boleh membuat halaman ikut gagal.
        }

        return $response;
    }
}
