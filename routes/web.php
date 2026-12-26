<?php

use App\Admin\Resources;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PilihanController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/pengurus', 'pengurus')->name('pengurus');
    Route::get('/galeri', 'galeri')->name('galeri');
    Route::get('/agenda', 'agenda')->name('agenda');
    Route::get('/agenda/{agenda}', 'agendaDetail')->name('agenda.show');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/{artikel}', 'artikel')->name('blog.show');
    Route::get('/kader', 'kader')->middleware('auth')->name('kader');
    Route::get('/perpus', 'perpus')->name('perpus');
    Route::get('/perpus/{buku}', 'buku')->name('perpus.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin/teks-situs')->name('admin.teks')->controller(PengaturanController::class)->group(function () {
    Route::get('/', 'index');
    Route::put('{bagian}', 'update')->name('.update');
    Route::delete('{bagian}', 'reset')->name('.reset');
});

Route::middleware('auth')->prefix('admin/pilihan')->name('admin.pilihan')->controller(PilihanController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store')->name('.store');
    Route::put('{pilihan}', 'update')->name('.update');
    Route::post('{pilihan}/geser', 'geser')->name('.geser');
    Route::delete('{pilihan}', 'destroy')->name('.destroy');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/akun', 'akun')->name('akun');
    Route::put('/akun', 'simpanAkun')->name('akun.update');
    Route::whereIn('resource', Resources::keys())->group(function () {
        Route::get('{resource}', 'index')->name('index');
        Route::get('{resource}/baru', 'create')->name('create');
        Route::post('{resource}', 'store')->name('store');
        Route::get('{resource}/{id}/ubah', 'edit')->whereNumber('id')->name('edit');
        Route::put('{resource}/{id}', 'update')->whereNumber('id')->name('update');
        Route::delete('{resource}/{id}', 'destroy')->whereNumber('id')->name('destroy');
    });
});
