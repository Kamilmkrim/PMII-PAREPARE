{{-- Satu kartu akun komisariat/rayon. Parameter: $pilihan (komisariat/rayon), $user (akunnya, atau null). --}}
@php
  $bag = $user ? $errors->getBag('u' . $user->id) : $errors->getBag('p' . $pilihan->id);
  $adaGalat = $bag->any();
  $id = $user ? 'u' . $user->id : 'p' . $pilihan->id;
  $isi = fn ($n, $bawaan) => $adaGalat ? old($n, $bawaan) : $bawaan;
@endphp
<div class="akw-kartu" id="akun-{{ $pilihan->id }}">
  <div class="akw-info">
    <b>{{ $pilihan->nama }}</b>
    @if ($user)
      <small>{{ $user->name }} · {{ $user->email }}</small>
    @else
      <small>Belum punya akun</small>
    @endif
  </div>
  <span @class(['lencana', 'lencana-aktif' => $user && $user->aktif, 'lencana-menunggu' => ! $user || ! $user->aktif])>
    {{ ! $user ? 'Belum ada akun' : ($user->aktif ? 'Aktif' : 'Nonaktif') }}
  </span>

  <details class="akw-atur" @if ($adaGalat) open @endif>
    <summary class="btn btn-sm {{ $user ? 'btn-ghost' : 'btn-blue' }}">{{ $user ? 'Ubah akun' : 'Buat akun' }}</summary>
    <form class="akw-form" method="POST" action="{{ $user ? route('admin.akun-wilayah.update', $user) : route('admin.akun-wilayah.store', $pilihan) }}">
      @csrf
      @if ($user) @method('PUT') @endif
      @if ($adaGalat)<p class="f-err" role="alert">{{ $bag->first() }}</p>@endif
      <div class="f-row">
        <label for="{{ $id }}-name">Nama akun <span class="req" aria-hidden="true">*</span></label>
        <input id="{{ $id }}-name" type="text" name="name" value="{{ $isi('name', $user?->name ?? 'Pengurus ' . $pilihan->nama) }}" required maxlength="100" @if ($bag->has('name')) aria-invalid="true" @endif>
      </div>
      <div class="f-row">
        <label for="{{ $id }}-email">Email untuk masuk <span class="req" aria-hidden="true">*</span></label>
        <input id="{{ $id }}-email" type="email" name="email" value="{{ $isi('email', $user?->email ?? '') }}" required maxlength="255" autocomplete="off" @if ($bag->has('email')) aria-invalid="true" @endif>
      </div>
      <div class="f-row">
        <label for="{{ $id }}-password">{{ $user ? 'Sandi baru' : 'Sandi' }} @if (! $user)<span class="req" aria-hidden="true">*</span>@endif</label>
        <input id="{{ $id }}-password" type="password" name="password" minlength="8" autocomplete="new-password" @required(! $user) @if ($bag->has('password')) aria-invalid="true" @endif>
        <p class="f-help">Minimal 8 karakter.{{ $user ? ' Kosongkan bila sandi tidak diganti.' : '' }}</p>
      </div>
      <div class="f-row">
        <label for="{{ $id }}-password2">Ulangi sandi</label>
        <input id="{{ $id }}-password2" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" @required(! $user)>
      </div>
      @if ($user)
        <label class="f-check"><input type="checkbox" name="aktif" value="1" @checked($adaGalat ? old('aktif') : $user->aktif)> Akun aktif (boleh login)</label>
      @endif
      <div class="btns">
        <button class="btn btn-blue btn-sm" type="submit">{{ $user ? 'Simpan akun' : 'Buat akun' }}</button>
      </div>
    </form>
    @if ($user)
      <form method="POST" action="{{ route('admin.akun-wilayah.destroy', $user) }}" data-confirm="Hapus akun {{ $pilihan->nama }}? Pengurusnya tidak bisa login lagi. Data kader dan jejak validasinya tetap tersimpan." data-confirm-judul="Hapus akun?">
        @csrf @method('DELETE')
        <button class="linkbtn danger" type="submit">Hapus akun</button>
      </form>
    @endif
  </details>
</div>
