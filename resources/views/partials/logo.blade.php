{{-- Logo situs: gambar dari admin "Teks & gambar situs", atau kotak kuning berisi inisial. --}}
@php($logo = config('organisasi.logo'))
<span @class(['logo', 'logo-img' => $logo])>@if ($logo)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logo) }}" alt="" width="56" height="56">@else{{ config('organisasi.inisial') }}@endif</span>
