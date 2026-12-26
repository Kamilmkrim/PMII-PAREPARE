<?php

namespace Database\Seeders;

use App\Models\Pengurus;
use Illuminate\Database\Seeder;

/**
 * Susunan Pengurus Cabang PMII Kota Parepare masa khidmat 2026–2027, dari daftar yang diberikan pengurus.
 * Menjalankan seeder ini MENGGANTI seluruh data pengurus (foto yang sudah diunggah ikut terhapus dari data).
 *
 *   php artisan db:seed --class=PengurusSeeder --force
 */
class PengurusSeeder extends Seeder
{
    public const BPH = 'Badan Pengurus Harian';

    public const BIRO = 'Biro';

    public const BSO = 'Badan Semi Otonom';

    public function run(): void
    {
        $struktur = [
            [self::BPH, 'Ketua dan Wakil Ketua', [
                ['Muhammad Irghi Almanugrah', 'Ketua'],
                ['Takdir', 'Wakil Ketua I'],
                ['Khairuddin', 'Wakil Ketua II'],
                ['Arman', 'Wakil Ketua III'],
            ]],
            [self::BPH, 'Sekretaris', [
                ['Muhammad Akbar', 'Sekretaris'],
                ['Aisyah Djauhar', 'Wakil Sekretaris I'],
                ['Muh. Al Amin', 'Wakil Sekretaris II'],
                ['Herna', 'Wakil Sekretaris III'],
            ]],
            [self::BPH, 'Bendahara', [
                ['Iswan Hidayat', 'Bendahara'],
                ['Nur Nahdatul Auliya', 'Wakil Bendahara'],
            ]],
            [self::BIRO, 'Biro Kaderisasi dan Pengembangan SDM', ['Irwan', 'Yusran', 'Aditya', 'Irsandi Akbar', 'Nur Rahmadani']],
            [self::BIRO, 'Biro Pemberdayaan Potensi dan Kelembagaan Organisasi', ['Anugrah', 'Firman', 'Cahya Wulandari', 'Mardatillah']],
            [self::BIRO, 'Biro Pengembangan Intelektual dan Eksplorasi Teknologi', ['Muhammad Abdu', 'Kurniawan', 'Alam Rahmat', 'Ahmad Fadika', 'Muhammad Fadil']],
            [self::BIRO, 'Biro Pemberdayaan Ekonomi dan Kelompok Profesional', ['Fatur', 'Fajar', 'Muhammad Irfan', 'Abd. Rahim']],
            [self::BIRO, 'Biro Hubungan dan Komunikasi Pemerintahan dan Kebijakan Publik', ['Lukman', 'Hendra', 'Farid', 'Aziz', 'Winda Maulidina']],
            [self::BIRO, 'Biro Hubungan, Komunikasi Organisasi Gerakan, Kepemudaan dan Perguruan', ['Muh. Taufik', 'Sahar', 'Muhammad Dirgantara', 'Adam']],
            [self::BIRO, 'Biro Pengembangan Media dan Informasi', ['Ahmad Kamil Makarim', 'Sopian Sauri', 'Ryan Adi Putra', 'Raffy Hidayat']],
            [self::BIRO, 'Biro Advokasi, HAM dan Lingkungan Hidup', ['Jolin', 'Muhammad Ehekari', 'M. Yusrith Dg. Sitema', 'Jesicha Ismail', 'Silpiana Ismail']],
            [self::BIRO, 'Biro Dakwah dan Kajian Islam', ['Zulfikar', 'Sayyid', 'Abdul Hafid', 'Sulaiman']],
            [self::BIRO, 'Biro Hubungan dan Komunikasi Lintas Agama', ['Muhammad Nur Mahmud', 'Muhammad Iftwan Sf', 'Andi Muhibburrahman', 'Hidayat Ishak']],
            [self::BSO, 'Korps PMII Putri (KOPRI)', [
                ['Masra Asri', 'Ketua'],
                ['Nurul Fitra Sudirman', 'Sekretaris'],
                ['Miftahu Reski', 'Bendahara'],
            ]],
        ];

        Pengurus::query()->delete();
        foreach ($struktur as $g => [$bagian, $grup, $anggota]) {
            foreach ($anggota as $u => $orang) {
                // Biro ditulis sebagai daftar nama: orang pertama koordinator, sisanya anggota.
                [$nama, $jabatan] = is_array($orang) ? $orang : [$orang, $u === 0 ? 'Koordinator' : 'Anggota'];
                Pengurus::create([
                    'bagian' => $bagian, 'grup' => $grup, 'urutan_grup' => $g + 1, 'urutan' => $u + 1,
                    'nama' => $nama, 'jabatan' => $jabatan, 'instagram' => null,
                ]);
            }
        }
    }
}
