{{-- Atribut data untuk popup profil pengurus (dibaca app.js). --}}
type="button" data-profil data-nama="{{ $p->nama }}" data-jabatan="{{ $p->jabatan }}" data-grup="{{ $p->grup }}" data-gambar="{{ $p->gambarUrl() }}" data-inisial="{{ $p->inisial() }}" data-ig="{{ $p->instagram }}" aria-label="Lihat profil {{ $p->nama }}, {{ $p->jabatan }}"
