@props(['nama'])
{{-- Ikon garis sederhana untuk tombol admin. Selalu dekoratif: nama tombol diberikan lewat aria-label di tombolnya. --}}
<svg {{ $attributes->merge(['class' => 'ikon']) }} viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
  @switch($nama)
    @case('lihat')
      <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
      @break
    @case('ubah')
      <path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/>
      @break
    @case('hapus')
      <path d="M4 7h16"/><path d="M10 11v6M14 11v6"/><path d="M6 7l1 13h10l1-13"/><path d="M9 7V4h6v3"/>
      @break
    @case('setujui')
      <path d="M5 12.5l4.5 4.5L19 7"/>
      @break
  @endswitch
</svg>
