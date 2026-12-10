<?php

namespace Database\Seeders;

use App\Models\PengaturanSekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PengaturanSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'nomor_awal'   => '571',

            'nama_yayasan' => 'YAYASAN DHARMA SETIA KOSGORO',
            'nama_program' => 'PROGRAM SMK PUSAT KEUNGGULAN',
            'nama_sekolah' => 'SMK KOSGORO KOTA BOGOR',

            'akreditasi' => 'TERAKREDITASI A "AMAT BAIK"',

            'nss'  => '342026101012',
            'npsn' => '20276384',

            'alamat' => 'JALAN PAJAJARAN 217A, BANTARJATI, BOGOR UTARA, KOTA BOGOR 16153',

            'telepon' => '0251-7545041',
            'website' => 'smk-kosgoro.sch.id',

            // Sesuai tulisan yang tercetak di gambar kop project.
            // Perlu diverifikasi kembali dengan pihak sekolah.
            'email' => 'smkkosgorobogor.sch.id',

            'kota' => 'Bogor',
        ];

        foreach ($settings as $key => $value) {
            PengaturanSekolah::firstOrCreate(
                ['kunci' => $key],
                ['nilai' => $value]
            );
        }

        // Restore gambar kop dari asset bawaan project.
        $settingKop = PengaturanSekolah::firstOrNew([
            'kunci' => 'kop_gambar',
        ]);

        if (!$settingKop->nilai) {
            $settingKop->nilai = 'kop/kop-sekolah.jpg';
            $settingKop->save();
        }

        $pathKop = $settingKop->nilai;

        if (!Storage::disk('public')->exists($pathKop)) {
            $source = database_path(
                'seeders/assets/kop.jpg'
            );

            if (!is_file($source)) {
                throw new RuntimeException(
                    'Asset kop.jpg tidak ditemukan di database/seeders/assets/'
                );
            }

            Storage::disk('public')->put(
                $pathKop,
                file_get_contents($source)
            );
        }
    }
}