{{-- Logo situs: gambar dari admin "Teks & gambar situs", atau logo PMII bawaan (latar transparan). --}}
@php
  $logo = config('organisasi.logo');
  $src = $logo ? \Illuminate\Support\Facades\Storage::disk('public')->url($logo) : asset('ikon/ikon-192.png');
@endphp
<span class="logo logo-img"><img src="{{ $src }}" alt="" width="56" height="56"></span>
