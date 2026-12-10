<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_jenis' => 'Surat Undangan',
                'deskripsi' => 'Surat dari dinas, instansi lain, atau komite yang mengundang kepala sekolah, guru, atau perwakilan untuk menghadiri rapat, sosialisasi, seminar, atau acara resmi.',
                'urutan' => 1,
            ],
            [
                'nama_jenis' => 'Surat Keputusan (SK)',
                'deskripsi' => 'Surat penetapan resmi dari instansi di atasnya, misalnya pengangkatan guru, mutasi, atau kebijakan kurikulum baru.',
                'urutan' => 2,
            ],
            [
                'nama_jenis' => 'Surat Pemberitahuan',
                'deskripsi' => 'Surat yang berisi informasi mengenai suatu kebijakan, jadwal libur nasional, kegiatan dinas, atau perubahan regulasi dari Dinas Pendidikan.',
                'urutan' => 3,
            ],
            [
                'nama_jenis' => 'Surat Permohonan',
                'deskripsi' => 'Surat permintaan bantuan, permohonan data atau informasi sekolah, permohonan izin penelitian mahasiswa, atau permohonan kerja sama dari pihak luar.',
                'urutan' => 4,
            ],
            [
                'nama_jenis' => 'Surat Tugas / Surat Mandat',
                'deskripsi' => 'Surat perintah dari instansi lain yang ditujukan kepada pegawainya, namun tembusan atau surat pemberitahuannya dikirimkan ke sekolah, misalnya petugas pengawas ujian atau asesor.',
                'urutan' => 5,
            ],
            [
                'nama_jenis' => 'Surat Keterangan / Rekomendasi',
                'deskripsi' => 'Surat rujukan terkait siswa atau guru dari instansi lain, misalnya surat keterangan beasiswa, data kesehatan dari puskesmas, atau rekomendasi lomba.',
                'urutan' => 6,
            ],
            [
                'nama_jenis' => 'Surat dari Wali Murid / Orang Tua',
                'deskripsi' => 'Surat pribadi atau semi-resmi yang dikirimkan orang tua kepada pihak sekolah, seperti surat izin tidak masuk sekolah karena sakit atau keperluan keluarga, surat pengunduran diri siswa, atau surat pindah sekolah.',
                'urutan' => 7,
            ],
            [
                'nama_jenis' => 'Surat Penawaran / Kerjasama (Mitra Sekolah)',
                'deskripsi' => 'Surat dari pihak ketiga, penerbit buku, lembaga bimbingan belajar, atau vendor penyedia jasa yang menawarkan kerja sama dengan sekolah.',
                'urutan' => 8,
            ],
        ];

        foreach ($data as $item) {
            JenisSurat::firstOrCreate(
                ['nama_jenis' => $item['nama_jenis']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'urutan' => $item['urutan'],
                    'aktif' => true,
                ]
            );
        }
    }
}