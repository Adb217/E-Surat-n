<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\PengaturanSekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PenandatanganSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $nama = 'Deden Hendradi, S.Kom., M.Pd.';

        // Cari atau buat data penandatangan.
        // Tidak membuat akun login Kepsek.
        $pegawai = Pegawai::firstOrCreate(
            [
                'nama_lengkap' => $nama,
            ],
            [
                'jabatan' => 'Kepala Sekolah',
                'aktif' => true,
            ]
        );

        // Pastikan data penandatangan aktif.
        $pegawai->update([
            'jabatan' => 'Kepala Sekolah',
            'aktif' => true,
        ]);

        // Lokasi aset asli project.
        $source = database_path(
            'seeders/assets/ttd_stempel.png'
        );

        // Periksa apakah file sebelumnya sudah tersimpan.
        $fileAda = $pegawai->file_ttd_stempel
            && Storage::disk('local')->exists(
                $pegawai->file_ttd_stempel
            );

        // Pulihkan file apabila belum tersedia.
        if (!$fileAda) {

            if (!is_file($source)) {
                throw new RuntimeException(
                    'Asset ttd_stempel.png tidak ditemukan. '
                    . 'Pastikan file tersedia di database/seeders/assets/.'
                );
            }

            $path = 'ttd/kepsek-' . $pegawai->id_pegawai . '.png';

            $berhasil = Storage::disk('local')->put(
                $path,
                file_get_contents($source)
            );

            if (!$berhasil) {
                throw new RuntimeException(
                    'Gagal menyimpan gambar TTD dan cap sekolah.'
                );
            }

            $pegawai->update([
                'file_ttd_stempel' => $path,
            ]);
        }

        // Tetapkan sebagai penandatangan default sekolah.
        PengaturanSekolah::updateOrCreate(
            [
                'kunci' => 'id_penandatangan_default',
            ],
            [
                'nilai' => (string) $pegawai->id_pegawai,
            ]
        );
    }
}