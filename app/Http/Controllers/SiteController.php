<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Buku;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Kader;
use App\Models\Pengurus;
use App\Models\Pilihan;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function beranda()
    {
        return view('pages.beranda', [
            'artikel' => Artikel::orderByDesc('tanggal')->orderBy('id')->take(3)->get(),
            'agenda' => Agenda::akanDatang()->orderBy('tanggal')->take(2)->get(),
            'galeri' => $this->galeriPilihan(),
            'slides' => HeroSlide::tampil()->get(),
            'stat' => [
                // Angka resmi dari config, kecuali daftar di admin sudah lebih lengkap.
                'komisariat' => max(config('organisasi.jumlah_komisariat', 0), count(Pilihan::daftar('komisariat'))),
                'rayon' => max(config('organisasi.jumlah_rayon', 0), count(Pilihan::daftar('rayon'))),
                'kader' => Kader::aktif()->count(),
            ],
        ]);
    }

    public function pengurus()
    {
        // Bagian (BPH, Biro, Badan Semi Otonom) berisi beberapa kelompok; urutan bagian mengikuti kelompok pertamanya.
        $bagian = Pengurus::orderBy('urutan_grup')->orderBy('urutan')->orderBy('id')->get()
            ->groupBy('bagian')->map(fn ($orang) => $orang->groupBy('grup'));
        $jumlah = Pengurus::count();

        return view('pages.pengurus', compact('bagian', 'jumlah'));
    }

    /**
     * Empat foto acak untuk "Galeri Pilihan" di beranda, berganti setiap halaman dibuka.
     * Foto asli didahulukan; ilustrasi hanya mengisi bila foto asli kurang dari empat.
     */
    private function galeriPilihan()
    {
        $foto = Galeri::whereNotNull('gambar')->inRandomOrder()->take(4)->get();
        if ($foto->count() < 4) {
            $foto = $foto->concat(Galeri::whereNull('gambar')->inRandomOrder()->take(4 - $foto->count())->get());
        }

        return $foto;
    }

    public function galeri(Request $request)
    {
        $kat = $request->query('kat');
        if (! in_array($kat, Pilihan::daftar('kategori_galeri'), true)) {
            $kat = null;
        }

        // Susunan diacak setiap kali halaman dibuka, supaya tidak kaku dan foto baru tidak selalu di depan.
        // Halaman HTML tidak disimpan di cache browser, jadi setiap muat ulang menghasilkan susunan baru.
        $galeri = Galeri::when($kat, fn ($q) => $q->where('kategori', $kat))->get()->shuffle();

        return view('pages.galeri', compact('galeri', 'kat'));
    }

    public function agenda(Request $request)
    {
        $status = in_array($request->query('status'), ['akan', 'selesai'], true) ? $request->query('status') : 'semua';
        $kat = in_array($request->query('kat'), Pilihan::daftar('kategori_agenda'), true) ? $request->query('kat') : null;

        $agenda = Agenda::query()
            ->when($status === 'akan', fn ($q) => $q->akanDatang())
            ->when($status === 'selesai', fn ($q) => $q->selesai())
            ->when($kat, fn ($q) => $q->where('kategori', $kat))
            ->orderByDesc('tanggal')
            ->get();

        return view('pages.agenda', compact('agenda', 'status', 'kat'));
    }

    public function agendaDetail(Agenda $agenda)
    {
        $lain = Agenda::akanDatang()->whereKeyNot($agenda->id)->orderBy('tanggal')->take(3)->get();

        return view('pages.agenda-detail', compact('agenda', 'lain'));
    }

    public function blog(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kat = in_array($request->query('kat'), Pilihan::daftar('kategori_artikel'), true) ? $request->query('kat') : null;
        $tag = trim((string) $request->query('tag', ''));

        // Tag populer: dihitung dari semua artikel, urut dari yang paling sering dipakai.
        $tagPopuler = Artikel::pluck('tags')->flatten()->filter()->countBy()->sortDesc()->take(12)->keys();

        $artikel = Artikel::query()
            ->when($kat, fn ($w) => $w->where('kategori', $kat))
            ->when($tag !== '', fn ($w) => $w->where('tags', 'like', '%' . json_encode($tag) . '%'))
            ->when($q !== '', fn ($w) => $w->where(fn ($s) => $s
                ->where('judul', 'like', "%{$q}%")
                ->orWhere('ringkasan', 'like', "%{$q}%")
                ->orWhere('penulis', 'like', "%{$q}%")))
            ->orderByDesc('tanggal')->orderBy('id')
            ->paginate(10) // 10 artikel per halaman, sisanya di halaman berikutnya
            ->withQueryString();

        return view('pages.blog', compact('artikel', 'q', 'kat', 'tag', 'tagPopuler'));
    }

    public function artikel(Artikel $artikel)
    {
        // Artikel terkait: kategori yang sama lebih dulu, lalu yang terbaru.
        $lain = Artikel::whereKeyNot($artikel->id)
            ->orderByRaw('kategori = ? desc', [$artikel->kategori])
            ->orderByDesc('tanggal')->orderBy('id')
            ->take(3)->get();

        return view('pages.artikel', compact('artikel', 'lain'));
    }

    public function kader(Request $request)
    {
        $f = [
            'cari' => mb_substr(trim((string) $request->query('cari', '')), 0, 100),
            'jenjang' => in_array($request->query('jenjang'), Pilihan::daftar('jenjang'), true) ? $request->query('jenjang') : '',
            'kom' => in_array($request->query('kom'), Pilihan::daftar('komisariat'), true) ? $request->query('kom') : '',
            'rayon' => in_array($request->query('rayon'), Pilihan::daftar('rayon'), true) ? $request->query('rayon') : '',
        ];

        // Akun komisariat/rayon hanya melihat kader wilayahnya; super admin melihat semua.
        $u = $request->user();
        $kader = Kader::aktif()->untuk($u)
            ->when($f['cari'] !== '', fn ($q) => $q->where(fn ($w) => $w->where('nama', 'like', "%{$f['cari']}%")->orWhere('nim', 'like', "%{$f['cari']}%")))
            ->when($f['jenjang'], fn ($q) => $q->where('jenjang', $f['jenjang']))
            ->when($f['kom'], fn ($q) => $q->where('komisariat', $f['kom']))
            ->when($f['rayon'], fn ($q) => $q->where('rayon', $f['rayon']))
            ->orderBy('id')
            ->get();

        $perJenjang = Kader::aktif()->untuk($u)->selectRaw('jenjang, count(*) as jumlah')->groupBy('jenjang')->pluck('jumlah', 'jenjang');

        return view('pages.kader', [
            'kader' => $kader,
            'total' => Kader::aktif()->untuk($u)->count(),
            'perJenjang' => $perJenjang,
            'f' => $f,
        ]);
    }

    public function perpus(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kat = in_array($request->query('kat'), Pilihan::daftar('kategori_buku'), true) ? $request->query('kat') : null;

        $buku = Buku::query()
            ->when($kat, fn ($w) => $w->where('kategori', $kat))
            ->when($q !== '', fn ($w) => $w->where(fn ($s) => $s
                ->where('judul', 'like', "%{$q}%")
                ->orWhere('penulis', 'like', "%{$q}%")))
            ->latest('id')
            ->get();

        return view('pages.perpus', compact('buku', 'q', 'kat'));
    }

    public function buku(Buku $buku)
    {
        return view('pages.buku', compact('buku'));
    }
}
