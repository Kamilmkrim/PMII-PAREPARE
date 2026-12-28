<?php

namespace App\Http\Controllers;

use App\Models\Kader;
use App\Models\Pilihan;
use App\Models\Wilayah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Formulir data kader untuk publik. Isian masuk ke tabel kader berstatus "menunggu";
 * admin memeriksa lalu menyetujuinya (status "aktif") sebelum tampil di halaman Data Kader.
 */
class IsiKaderController extends Controller
{
    public function form()
    {
        return view('pages.isi-kader', [
            'komisariat' => Pilihan::daftar('komisariat'),
            'rayon' => Pilihan::daftar('rayon'),
            'petaRayon' => Pilihan::rayonPerKomisariat(),
            'jenjang' => Pilihan::daftar('jenjang'),
            'provinsi' => Wilayah::whereNull('induk')->orderBy('nama')->get(['kode', 'nama']),
        ]);
    }

    public function simpan(Request $request)
    {
        // Kolom jebakan: tersembunyi dari manusia, biasanya diisi robot pengirim spam.
        if (filled($request->input('situs_web'))) {
            return redirect()->route('isi-kader')->with('terkirim', true);
        }

        $alumni = $request->input('keanggotaan') === 'alumni';
        $data = $request->validate(static::aturan($alumni, $request->input('komisariat')), static::pesan(), static::label());
        // Komisariat yang belum punya rayon: rayon dikosongkan.
        if (! $alumni && ! Pilihan::rayonUntuk($data['komisariat'] ?? null)) {
            $data['rayon'] = null;
        }
        // Jenis jenjang hanya penanda isian mana yang dipakai; yang disimpan daftar jenjangnya.
        if (! $alumni) {
            $data['jenjang_formal'] = ! empty($data['jenis_formal']) ? $data['jenjang_formal'] ?? [] : [];
            $data['jenjang_informal'] = ! empty($data['jenis_informal'])
                ? collect($data['jenjang_informal'] ?? [])->map(fn ($j) => trim((string) $j))->filter()->unique()->values()->all()
                : [];
            if (! empty($data['jenis_informal']) && ! $data['jenjang_informal']) {
                throw ValidationException::withMessages(['jenjang_informal' => 'Tulis minimal satu kaderisasi informal yang sudah diikuti.']);
            }
        }
        unset($data['jenis_formal'], $data['jenis_informal']);

        $wilayah = Wilayah::rincian($data['kode_wilayah']);
        if (! $wilayah) {
            throw ValidationException::withMessages(['kode_wilayah' => 'Pilih alamat sampai kelurahan/desa dari daftar.']);
        }

        $data['nama'] = preg_replace('/\s+/', ' ', trim($data['nama']));
        $data['no_wa'] = static::rapikanWa($data['no_wa']);

        // Satu orang (nama dan tanggal lahir sama) cukup terdaftar sekali.
        $sudahAda = Kader::whereRaw('LOWER(nama) = ?', [mb_strtolower($data['nama'])])
            ->whereDate('tanggal_lahir', $data['tanggal_lahir'])->exists();
        if ($sudahAda) {
            throw ValidationException::withMessages(['nama' => 'Data dengan nama dan tanggal lahir ini sudah pernah dikirim. Hubungi pengurus bila ingin mengubahnya.']);
        }

        Kader::create($data + $wilayah + ['status' => 'menunggu']);

        // Alumni langsung masuk database tanpa validasi; kader aktif menunggu diperiksa rayon/komisariatnya.
        return redirect()->route('isi-kader')->with(['terkirim' => $data['nama'], 'terkirim_alumni' => $alumni]);
    }

    /** Daftar anak wilayah: tanpa induk = provinsi; induk provinsi = kab/kota; dan seterusnya. */
    public function wilayah(?string $induk = null): JsonResponse
    {
        $daftar = Wilayah::where('induk', $induk)->orderBy('nama')->get(['kode', 'nama']);

        // Data wilayah jarang berubah: boleh disimpan browser seminggu supaya dropdown terasa instan.
        return response()->json($daftar)->setPublic()->setMaxAge(604800);
    }

    /**
     * Aturan isian. Kader aktif mengisi komisariat, rayon, jenjang (formal dan/atau informal), media sosial,
     * dan boleh mengisi hobi/minat/motto. Alumni cukup data diri, alamat, tahun MAPABA, dan nomor WhatsApp.
     */
    public static function aturan(bool $alumni = false, ?string $komisariat = null): array
    {
        $rayonKomisariat = Pilihan::rayonUntuk($komisariat);
        $tahun = (int) date('Y');
        $umum = [
            'keanggotaan' => ['required', Rule::in(array_keys(Kader::KEANGGOTAAN))],
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'after:1940-01-01', 'before:today'],
            'kode_wilayah' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'],
            'jalan' => ['required', 'string', 'max:255'],
            'tahun_mapaba' => ['required', 'integer', 'min:1960', 'max:' . $tahun],
            'no_wa' => ['required', 'regex:/^(\+?62|0)\s?8[\d\s-]{7,14}$/'],
        ];
        if ($alumni) {
            return $umum;
        }

        return $umum + [
            'komisariat' => ['required', Rule::in(Pilihan::daftar('komisariat'))],
            // Rayon wajib dan harus milik komisariat yang dipilih; komisariat tanpa rayon boleh lanjut tanpa rayon.
            'rayon' => $rayonKomisariat ? ['required', Rule::in($rayonKomisariat)] : ['nullable'],
            'jenis_formal' => ['nullable', 'boolean', 'required_without:jenis_informal'],
            'jenis_informal' => ['nullable', 'boolean'],
            'jenjang_formal' => ['exclude_unless:jenis_formal,1', 'required', 'array', 'max:10'],
            'jenjang_formal.*' => ['exclude_unless:jenis_formal,1', Rule::in(Pilihan::daftar('jenjang'))],
            'jenjang_informal' => ['exclude_unless:jenis_informal,1', 'required', 'array', 'max:10'],
            'jenjang_informal.*' => ['exclude_unless:jenis_informal,1', 'nullable', 'string', 'max:100'],
            'sosmed' => ['required', 'string', 'max:255'],
            'hobi' => ['nullable', 'string', 'max:255'],
            'minat_bakat' => ['nullable', 'string', 'max:255'],
            'motto' => ['nullable', 'string', 'max:255'],
        ];
    }

    public static function pesan(): array
    {
        return [
            'kode_wilayah.required' => 'Pilih alamat sampai kelurahan/desa.',
            'kode_wilayah.regex' => 'Pilih alamat sampai kelurahan/desa dari daftar.',
            'no_wa.regex' => 'Nomor WhatsApp tidak valid. Contoh: 0852 1234 5678.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak valid.',
            'tahun_mapaba.max' => 'Tahun MAPABA tidak boleh melewati tahun ini.',
            'tahun_mapaba.min' => 'Tahun MAPABA tidak valid.',
            'jenis_formal.required_without' => 'Pilih jenis jenjang kaderisasi: formal, informal, atau keduanya.',
            'jenjang_formal.required' => 'Centang minimal satu jenjang formal yang sudah diikuti.',
            'jenjang_informal.required' => 'Tulis minimal satu kaderisasi informal yang sudah diikuti.',
            'jenjang_informal.max' => 'Kaderisasi informal paling banyak 10.',
            'keanggotaan.required' => 'Pilih status: kader aktif atau alumni.',
            'rayon.in' => 'Rayon ini bukan bagian dari komisariat yang dipilih. Pilih ulang rayon.',
        ];
    }

    public static function label(): array
    {
        return [
            'keanggotaan' => 'status', 'jenjang_formal' => 'jenjang formal', 'jenjang_informal' => 'kaderisasi informal',
            'jenjang_informal.*' => 'kaderisasi informal', 'jenjang_formal.*' => 'jenjang formal',
            'nama' => 'nama', 'tempat_lahir' => 'tempat lahir', 'tanggal_lahir' => 'tanggal lahir',
            'jalan' => 'nama jalan', 'komisariat' => 'komisariat', 'rayon' => 'rayon', 'no_wa' => 'nomor WhatsApp',
            'sosmed' => 'media sosial', 'jenjang' => 'jenjang kaderisasi', 'tahun_mapaba' => 'tahun MAPABA',
            'hobi' => 'hobi', 'minat_bakat' => 'minat/bakat', 'motto' => 'motto',
        ];
    }

    /** "+62 852-1234-5678" atau "62852..." menjadi "085212345678". */
    public static function rapikanWa(string $no): string
    {
        $angka = preg_replace('/\D/', '', $no);

        return str_starts_with($angka, '62') ? '0' . substr($angka, 2) : $angka;
    }
}
