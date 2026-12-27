<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Mengalihkan alamat lama yang terbaca (/pengurus, /blog/judul-artikel, ...) ke alamat kode acak yang baru,
 * supaya tautan yang sudah terlanjur dibagikan tidak mati. Pengalihan permanen (301).
 */
class AlamatLamaController extends Controller
{
    public function halaman(Request $request, string $halaman): RedirectResponse
    {
        return $this->ke(route($halaman, $request->query()));
    }

    public function artikel(string $slug): RedirectResponse
    {
        return $this->ke(route('blog.show', Artikel::where('slug', $slug)->firstOrFail()));
    }

    public function agenda(int $id): RedirectResponse
    {
        return $this->ke(route('agenda.show', Agenda::findOrFail($id)));
    }

    public function buku(int $id): RedirectResponse
    {
        return $this->ke(route('perpus.show', Buku::findOrFail($id)));
    }

    private function ke(string $url): RedirectResponse
    {
        return redirect()->to($url, 301);
    }
}
