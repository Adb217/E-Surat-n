<?php

namespace Database\Seeders;

use App\Models\KlasifikasiSurat;
use Illuminate\Database\Seeder;

class KlasifikasiSuratSeeder extends Seeder
{
    /**
     * Hanya 'H' yang pasti dari surat asli. Sisanya USULAN: cocokkan dengan kode resmi sekolah,
     * lalu ubah lewat menu Kode Klasifikasi. Nomor surat jadi 631/SMK-Kosgoro/<KODE>/X/2026.
     * Aman dijalankan berulang (data yang sudah diubah tidak ditimpa).
     */
    public function run(): void
    {
        $data = [
            'H' => 'Humas, Pemberitahuan & Undangan',
            'A' => 'Administrasi Umum & Tata Usaha',
            'K' => 'Kurikulum & Akademik',
            'S' => 'Kesiswaan',
            'P' => 'Sarana & Prasarana',
            'G' => 'Kepegawaian (Guru & Tenaga Kependidikan)',
            'B' => 'Bimbingan Konseling (BK)',
            'F' => 'Keuangan',
            'I' => 'Hubungan Industri & Kerja Sama (DUDI / PKL)',
        ];

        foreach ($data as $kode => $keterangan) {
            KlasifikasiSurat::firstOrCreate(['kode_indeks' => $kode], ['keterangan' => $keterangan]);
        }
    }
}
