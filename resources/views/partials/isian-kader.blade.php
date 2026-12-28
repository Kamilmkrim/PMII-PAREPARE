{{-- Satu isian formulir kader. Parameter: $nama, $label, $jenis (text|date|tel|select), $wajib, $petunjuk, $atr, $pilihan (select), $nilai (nilai awal). --}}
@php
  $atr = $atr ?? [];
  $petunjuk = $petunjuk ?? null;
  $galat = $errors->first($nama);
  $desc = $galat ? "g-$nama" : ($petunjuk ? "p-$nama" : null);
@endphp
<div class="f-row {{ $kelas ?? '' }}" @if (!empty($khusus)) data-khusus-kader @endif>
  <label for="f-{{ $nama }}">{{ $label }} @if ($wajib)<span class="req" aria-hidden="true">*</span>@endif</label>
  @if ($jenis === 'select')
    <select id="f-{{ $nama }}" name="{{ $nama }}" @required($wajib) @if ($galat) aria-invalid="true" @endif @if ($desc) aria-describedby="{{ $desc }}" @endif
            @foreach ($atr as $a => $v) {{ $a }}="{{ $v }}" @endforeach>
      <option value="">Pilih {{ strtolower($label) }}</option>
      @foreach ($pilihan as $kunci => $teks)
        <option value="{{ is_int($kunci) ? $teks : $kunci }}" @selected((string) old($nama, $nilai ?? '') === (string) (is_int($kunci) ? $teks : $kunci))>{{ $teks }}</option>
      @endforeach
    </select>
  @else
    <input id="f-{{ $nama }}" type="{{ $jenis }}" name="{{ $nama }}" value="{{ old($nama, $nilai ?? '') }}" @required($wajib)
           @foreach ($atr as $a => $v) {{ $a }}="{{ $v }}" @endforeach
           @if ($galat) aria-invalid="true" @endif @if ($desc) aria-describedby="{{ $desc }}" @endif>
  @endif
  @if ($galat)<p class="f-err" id="g-{{ $nama }}">{{ $galat }}</p>@elseif ($petunjuk)<p class="f-help" id="p-{{ $nama }}">{{ $petunjuk }}</p>@endif
</div>
