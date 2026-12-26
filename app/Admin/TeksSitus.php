<?php

namespace App\Admin;

use Illuminate\Support\Arr;

/**
 * Daftar teks dan gambar situs yang bisa diubah di admin "Teks & gambar situs".
 * Kunci = jalur di config/organisasi.php; nilai di config itu menjadi nilai bawaan.
 *
 * Jenis: text (satu baris), textarea (paragraf), konten (teks berformat sederhana), url, email, image.
 * Tambahkan field baru di sini, lalu baca dengan config('organisasi.<kunci>') di view.
 */
class TeksSitus
{
    public static function bagian(): array
    {
        $profil = [];
        foreach (config('organisasi.profil', []) as $i => $t) {
            $profil["profil.$i.tab"] = ['label' => 'Tab ' . ($i + 1) . ': nama tab', 'type' => 'text'];
            $profil["profil.$i.judul"] = ['label' => 'Tab ' . ($i + 1) . ': judul', 'type' => 'text'];
            $profil["profil.$i.isi"] = ['label' => 'Tab ' . ($i + 1) . ': isi', 'type' => 'konten'];
            if (array_key_exists('ttd', static::bawaanSemua()['profil'][$i] ?? []) && static::bawaan("profil.$i.ttd")) {
                $profil["profil.$i.ttd"] = ['label' => 'Tab ' . ($i + 1) . ': nama penanda tangan', 'type' => 'text'];
                $profil["profil.$i.ttd_jabatan"] = ['label' => 'Tab ' . ($i + 1) . ': jabatan penanda tangan', 'type' => 'text'];
            }
            $profil["profil.$i.gambar"] = ['label' => 'Tab ' . ($i + 1) . ': foto', 'type' => 'image', 'sisi' => 1600, 'help' => 'Kosong = ilustrasi.'];
        }

        $jenjang = [];
        foreach (config('organisasi.jenjang_kaderisasi', []) as $i => $j) {
            $jenjang["jenjang_kaderisasi.$i.kode"] = ['label' => 'Tahap ' . ($i + 1) . ': singkatan', 'type' => 'text'];
            $jenjang["jenjang_kaderisasi.$i.nama"] = ['label' => 'Tahap ' . ($i + 1) . ': nama lengkap', 'type' => 'text'];
            $jenjang["jenjang_kaderisasi.$i.ringkas"] = ['label' => 'Tahap ' . ($i + 1) . ': ringkasan di kartu', 'type' => 'text'];
            $jenjang["jenjang_kaderisasi.$i.detail"] = ['label' => 'Tahap ' . ($i + 1) . ': penjelasan di popup', 'type' => 'textarea'];
        }

        $sosial = [];
        foreach (config('organisasi.sosial', []) as $i => [$kunci, $nama]) {
            $sosial["sosial.$i.2"] = ['label' => "Tautan $nama", 'type' => 'url', 'help' => 'Kosongkan untuk menyembunyikan ikon ini di footer.'];
        }

        $halaman = [];
        foreach (['blog' => 'Blog', 'agenda' => 'Agenda', 'galeri' => 'Galeri', 'pengurus' => 'Struktur Pengurus', 'kader' => 'Data Kader', 'perpus' => 'Perpustakaan'] as $k => $nama) {
            $halaman["halaman.$k.judul"] = ['label' => "$nama: judul", 'type' => 'text'];
            $halaman["halaman.$k.teks"] = ['label' => "$nama: teks pengantar", 'type' => 'textarea'];
            $halaman["halaman.$k.gambar"] = ['label' => "$nama: gambar latar", 'type' => 'image', 'sisi' => 1920, 'help' => 'Foto mendatar. Kosong = ilustrasi.'];
        }

        return [
            'identitas' => ['judul' => 'Identitas', 'keterangan' => 'Nama organisasi dan logo, tampil di header, footer, judul tab browser, dan halaman login.', 'fields' => [
                'nama' => ['label' => 'Nama situs', 'type' => 'text'],
                'cabang' => ['label' => 'Nama lengkap cabang', 'type' => 'text', 'help' => 'Tampil di atas judul beranda dan di baris copyright.'],
                'cabang_singkat' => ['label' => 'Nama singkat (di bawah nama situs pada header)', 'type' => 'text'],
                'kota' => ['label' => 'Kota', 'type' => 'text'],
                'logo' => ['label' => 'Gambar logo', 'type' => 'image', 'sisi' => 512, 'help' => 'Kosong = logo PMII bawaan. Sebaiknya persegi dengan latar transparan (PNG atau WEBP).'],
                'deskripsi' => ['label' => 'Deskripsi singkat', 'type' => 'textarea', 'help' => 'Tampil di footer dan dipakai mesin pencari.'],
            ]],
            'kontak' => ['judul' => 'Kontak & media sosial', 'keterangan' => 'Tampil di kolom Sekretariat dan ikon media sosial di footer.', 'fields' => [
                'kontak.alamat' => ['label' => 'Alamat sekretariat', 'type' => 'textarea'],
                'kontak.peta' => ['label' => 'Tautan Google Maps', 'type' => 'url'],
                'kontak.telepon' => ['label' => 'Nomor telepon / WhatsApp', 'type' => 'text'],
                'kontak.email' => ['label' => 'Email', 'type' => 'email'],
            ] + $sosial],
            'hero' => ['judul' => 'Beranda: bagian atas', 'keterangan' => 'Teks di atas foto slide. Foto slidenya diatur di menu Slide Hero.', 'fields' => [
                'hero.lead' => ['label' => 'Kalimat pembuka', 'type' => 'textarea'],
                'hero.motto' => ['label' => 'Motto', 'type' => 'text'],
                'hero.tombol_agenda' => ['label' => 'Tombol kuning (bila ada agenda terdekat)', 'type' => 'text'],
                'hero.tombol_jadwal' => ['label' => 'Tombol kuning (bila belum ada agenda)', 'type' => 'text'],
                'hero.tombol_profil' => ['label' => 'Tombol garis', 'type' => 'text'],
            ]],
            'profil' => ['judul' => 'Beranda: profil organisasi', 'keterangan' => 'Tab Ketua Cabang, Visi & Misi, dan Sejarah. Format isi: baris kosong = paragraf baru, awali baris dengan "- " untuk daftar, **teks** untuk tebal, "> " di awal paragraf untuk catatan kecil.', 'fields' => [
                'beranda.profil_label' => ['label' => 'Label kecil', 'type' => 'text'],
                'beranda.profil_judul' => ['label' => 'Judul bagian', 'type' => 'text'],
            ] + $profil],
            'beranda' => ['judul' => 'Beranda: bagian lain', 'keterangan' => 'Judul dan teks tiap bagian beranda. Pada jaringan kader, :komisariat dan :kota otomatis diganti angka dan nama kota.', 'fields' => [
                'beranda.jaringan_label' => ['label' => 'Jaringan: label kecil', 'type' => 'text'],
                'beranda.jaringan_judul' => ['label' => 'Jaringan: judul', 'type' => 'text'],
                'beranda.jaringan_teks' => ['label' => 'Jaringan: teks', 'type' => 'textarea'],
                'beranda.kabar_label' => ['label' => 'Kabar: label kecil', 'type' => 'text'],
                'beranda.kabar_judul' => ['label' => 'Kabar: judul', 'type' => 'text'],
                'beranda.kabar_tombol' => ['label' => 'Kabar: tombol', 'type' => 'text'],
                'beranda.agenda_label' => ['label' => 'Agenda: label kecil', 'type' => 'text'],
                'beranda.agenda_judul' => ['label' => 'Agenda: judul', 'type' => 'text'],
                'beranda.agenda_tombol' => ['label' => 'Agenda: tombol', 'type' => 'text'],
                'beranda.agenda_kosong' => ['label' => 'Agenda: teks bila kosong', 'type' => 'text'],
                'beranda.jenjang_label' => ['label' => 'Jenjang: label kecil', 'type' => 'text'],
                'beranda.jenjang_judul' => ['label' => 'Jenjang: judul', 'type' => 'text'],
                'beranda.jenjang_teks' => ['label' => 'Jenjang: teks', 'type' => 'textarea'],
                'beranda.galeri_label' => ['label' => 'Galeri: label kecil', 'type' => 'text'],
                'beranda.galeri_judul' => ['label' => 'Galeri: judul', 'type' => 'text'],
                'beranda.galeri_tombol' => ['label' => 'Galeri: tombol', 'type' => 'text'],
                'beranda.galeri_kosong' => ['label' => 'Galeri: teks bila kosong', 'type' => 'text'],
                'beranda.cta_label' => ['label' => 'Ajakan bergabung: label kecil', 'type' => 'text'],
                'beranda.cta_judul' => ['label' => 'Ajakan bergabung: judul', 'type' => 'text'],
                'beranda.cta_teks' => ['label' => 'Ajakan bergabung: teks', 'type' => 'textarea'],
                'beranda.cta_tombol' => ['label' => 'Ajakan bergabung: tombol', 'type' => 'text'],
            ]],
            'jenjang' => ['judul' => 'Beranda: jenjang kaderisasi', 'keterangan' => 'Empat kartu tahap kaderisasi dan penjelasan yang muncul saat kartu diklik.', 'fields' => $jenjang],
            'halaman' => ['judul' => 'Kepala halaman', 'keterangan' => 'Judul, teks pengantar, dan gambar latar di bagian atas tiap halaman.', 'fields' => $halaman],
            'login' => ['judul' => 'Halaman login', 'keterangan' => 'Teks di kartu login, di gambar sampingnya, dan popup lupa password.', 'fields' => [
                'login.judul' => ['label' => 'Judul kartu', 'type' => 'text'],
                'login.teks' => ['label' => 'Teks kartu', 'type' => 'text'],
                'login.gambar_judul' => ['label' => 'Judul di atas gambar', 'type' => 'text'],
                'login.gambar_teks' => ['label' => 'Teks di atas gambar', 'type' => 'text'],
                'login.gambar' => ['label' => 'Gambar samping', 'type' => 'image', 'sisi' => 1600, 'help' => 'Kosong = logo PC PMII Kota Parepare di latar hitam.'],
                'login.lupa_judul' => ['label' => 'Popup lupa password: judul', 'type' => 'text'],
                'login.lupa_teks' => ['label' => 'Popup lupa password: penjelasan', 'type' => 'textarea'],
                'login.lupa_biro' => ['label' => 'Popup lupa password: nama biro yang dihubungi', 'type' => 'text', 'help' => 'Harus sama persis dengan nama biro di menu Pengurus, supaya nama pengurusnya tampil.'],
                'login.lupa_wa' => ['label' => 'Popup lupa password: nomor WhatsApp', 'type' => 'text', 'help' => 'Contoh 0852xxxxxxxx. Kosong = nomor sekretariat.'],
                'login.lupa_pesan' => ['label' => 'Popup lupa password: isi awal pesan WhatsApp', 'type' => 'textarea'],
            ]],
        ];
    }

    /** Semua field, kunci => definisi + nama bagian. */
    public static function semuaField(): array
    {
        $hasil = [];
        foreach (static::bagian() as $id => $b) {
            foreach ($b['fields'] as $kunci => $f) {
                $hasil[$kunci] = $f + ['bagian' => $id];
            }
        }

        return $hasil;
    }

    /** Nilai bawaan dari file config/organisasi.php (sebelum ditimpa admin). */
    public static function bawaan(string $kunci): mixed
    {
        return Arr::get(static::bawaanSemua(), $kunci);
    }

    public static function bawaanSemua(): array
    {
        static $isi = null;

        return $isi ??= require config_path('organisasi.php');
    }
}
