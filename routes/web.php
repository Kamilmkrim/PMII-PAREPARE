<?php

use App\Admin\Resources;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlamatLamaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IsiKaderController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PilihanController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Alamat halaman berupa kode acak (config/alamat.php). Hanya /login yang tetap terbaca.
$hal = config('alamat.halaman');
$panjang = config('alamat.panjang');

Route::controller(SiteController::class)->group(function () use ($hal, $panjang) {
    Route::get('/', 'beranda')->name('beranda');
    Route::get($hal['pengurus'], 'pengurus')->name('pengurus');
    Route::get($hal['galeri'], 'galeri')->name('galeri');
    Route::get($hal['agenda'], 'agenda')->name('agenda');
    Route::get($hal['blog'], 'blog')->name('blog');
    Route::get($hal['kader'], 'kader')->middleware('auth')->name('kader');
    // Akun kader: data pribadi sendiri (lihat, ubah, ganti sandi).
    Route::middleware('auth')->controller(\App\Http\Controllers\KaderSayaController::class)->prefix($hal['kader'] . '/saya')->name('kader.saya')->group(function () {
        Route::get('/', 'tampil');
        Route::put('/', 'simpan')->name('.simpan');
        // Dibatasi supaya sandi lama tidak bisa ditebak berulang-ulang dari sesi yang terbuka.
        Route::put('sandi', 'sandi')->middleware('throttle:6,1')->name('.sandi');
    });
    Route::get($hal['perpus'], 'perpus')->name('perpus');

    // Halaman detail: satu kode per data, panjangnya dibedakan per jenis supaya tidak bertabrakan.
    Route::get('{artikel}', 'artikel')->where('artikel', '[A-Za-z0-9]{' . $panjang['artikel'] . '}')->name('blog.show');
    Route::get('{agenda}', 'agendaDetail')->where('agenda', '[A-Za-z0-9]{' . $panjang['agenda'] . '}')->name('agenda.show');
    Route::get('{buku}', 'buku')->where('buku', '[A-Za-z0-9]{' . $panjang['buku'] . '}')->name('perpus.show');
});

// Alamat lama tetap bisa dibuka (tautan yang sudah dibagikan atau terindeks Google), dialihkan permanen ke alamat baru.
// Formulir data kader untuk publik: isian masuk berstatus "menunggu" sampai disetujui admin.
// Daftar wilayah (provinsi sampai kelurahan/desa) diambil dari tabel lokal untuk dropdown alamat.
Route::controller(IsiKaderController::class)->prefix($hal['isi_kader'])->name('isi-kader')->group(function () {
    Route::get('/', 'form');
    Route::post('/', 'simpan')->middleware('throttle:6,10')->name('.simpan');
    Route::get('wilayah/{induk?}', 'wilayah')->where('induk', '\d{2}(\.\d{2}){0,2}')->name('.wilayah');
});

Route::controller(AlamatLamaController::class)->group(function () {
    Route::get('{halaman}', 'halaman')->whereIn('halaman', ['pengurus', 'galeri', 'agenda', 'blog', 'kader', 'perpus']);
    Route::get('blog/{slug}', 'artikel');
    Route::get('agenda/{id}', 'agenda')->whereNumber('id');
    Route::get('perpus/{id}', 'buku')->whereNumber('id');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

$admin = config('alamat.admin');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'pengurus', 'super'])->prefix($admin . '/akun-wilayah')->name('admin.akun-wilayah')->controller(\App\Http\Controllers\AkunWilayahController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('{pilihan}', 'store')->whereNumber('pilihan')->name('.store');
    Route::put('akun/{user}', 'update')->whereNumber('user')->name('.update');
    Route::delete('akun/{user}', 'destroy')->whereNumber('user')->name('.destroy');
});

Route::middleware(['auth', 'pengurus', 'super'])->prefix($admin . '/teks-situs')->name('admin.teks')->controller(PengaturanController::class)->group(function () {
    Route::get('/', 'index');
    Route::put('{bagian}', 'update')->name('.update');
    Route::delete('{bagian}', 'reset')->name('.reset');
});

Route::middleware(['auth', 'pengurus', 'super'])->prefix($admin . '/pilihan')->name('admin.pilihan')->controller(PilihanController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store')->name('.store');
    Route::put('{pilihan}', 'update')->name('.update');
    Route::post('{pilihan}/geser', 'geser')->name('.geser');
    Route::delete('{pilihan}', 'destroy')->name('.destroy');
});

Route::middleware(['auth', 'pengurus'])->prefix($admin)->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/akun', 'akun')->name('akun');
    Route::put('/akun', 'simpanAkun')->middleware('throttle:6,1')->name('akun.update');
    Route::whereIn('resource', Resources::keys())->group(function () {
        Route::get('{resource}', 'index')->name('index');
        Route::get('{resource}/baru', 'create')->name('create');
        Route::post('{resource}', 'store')->name('store');
        Route::get('{resource}/{id}/ubah', 'edit')->whereNumber('id')->name('edit');
        Route::put('{resource}/{id}', 'update')->whereNumber('id')->name('update');
        Route::delete('{resource}/{id}', 'destroy')->whereNumber('id')->name('destroy');
        Route::delete('{resource}', 'destroyBanyak')->name('destroy.banyak');
        Route::patch('{resource}/setujui', 'setujui')->name('setujui.banyak');
        Route::patch('{resource}/{id}/setujui', 'setujui')->whereNumber('id')->name('setujui');
        Route::patch('{resource}/{id}/sandi-kader', 'sandiKader')->whereNumber('id')->name('sandi-kader');
    });
});
