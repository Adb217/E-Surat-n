<?php

namespace App\Services;

use App\Models\{LogAktivitas, PengaturanSekolah, SuratKeluar, SuratMasuk, User};
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;

/**
 * Alur surat keluar:  Draft --finalisasi--> Final --batalkan--> Dibatalkan
 * Semua surat dianggap sudah disetujui Kepala Sekolah; TTD + stempel penandatangan
 * ditempel otomatis saat finalisasi.
 * Aturan bisnis yang dilanggar dilempar sebagai \DomainException (pesannya ditampilkan ke user).
 */
class SuratService
{
    const ROMAWI = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    
    /** Tepi bawah area isi di kertas Letter: 792pt - margin bawah 30pt (@page di pdf.blade.php). */
    private const BAWAH = 762;

    public function romawi(Carbon $t): string
    {
        return self::ROMAWI[$t->month - 1];
    }

    /** Nomor urut berikutnya untuk satu tahun (reset tiap tahun). */
    public function nomorBerikutnya(int $tahun, bool $lock = false): int
    {
        $q = SuratKeluar::where('tahun', $tahun)->whereNotNull('nomor_urut')->orderByDesc('nomor_urut');
        if ($lock) {
            $q->lockForUpdate();
        }
        $max = $q->value('nomor_urut');
        if ($max) {
            return $max + 1;
        }
        // tahun baru -> mulai 1, kecuali sistem benar-benar baru -> pakai nomor_awal
        $adaNomor = SuratKeluar::whereNotNull('nomor_urut')->exists();
        return $adaNomor ? 1 : (int) PengaturanSekolah::ambil('nomor_awal', 1);
    }

    public function isiTurunan(SuratKeluar $s): void
    {
        $s->bulan_romawi = $this->romawi($s->tgl_surat);
        $s->tahun = $s->tgl_surat->year;
    }

    public function nomorLengkap(SuratKeluar $s, int $urut): string
    {
        return $urut . '/SMK-Kosgoro/' . $s->klasifikasi->kode_indeks . '/' . $s->bulan_romawi . '/' . $s->tahun;
    }

    public function namaFile(SuratKeluar $s): string
    {
        $slug = implode('-', array_slice(explode('-', Str::slug($s->perihal)), 0, 6));
        return str_replace('/', '-', $s->nomor_lengkap) . ($slug ? '_' . $slug : '') . '.pdf';
    }

    /** Finalisasi: nomor dikunci, TTD + stempel ditempel, PDF dibuat, surat jadi Final. */
    public function finalisasi(SuratKeluar $s, User $u): void
    {
        DB::transaction(function () use ($s, $u) {
            $s->refresh();
            if (!$s->isDraft()) {
                throw new \DomainException('Hanya draft yang bisa difinalisasi.');
            }

            $s->load(['klasifikasi', 'penandatangan', 'penandatanganList', 'detail']);
            $this->pastikanAdaTtd($s);

            $this->isiTurunan($s);
            $urut = $this->nomorBerikutnya($s->tahun, true);

            $s->fill([
                'nomor_urut'    => $urut,
                'nomor_lengkap' => $this->nomorLengkap($s, $urut),
                'status_surat'  => SuratKeluar::FINAL,
                'tgl_finalisasi' => now(),
            ]);
            $s->nama_file = $this->namaFile($s);

            $path = "surat/{$s->tahun}/{$s->nama_file}";
            Storage::disk('local')->put($path, $this->buatPdf($s)->output());

            $s->path_pdf = $path;
            $s->save();

            $this->log($u, $s, 'finalisasi', 'Nomor ' . $s->nomor_lengkap);
        });
    }

    public function batalkan(SuratKeluar $s, User $u, string $alasan): void
    {
        $s->update(['status_surat' => SuratKeluar::BATAL]);
        $this->log($u, $s, 'batal', $alasan);
    }

    private function pastikanAdaTtd(SuratKeluar $s): void
    {
        $daftar = $s->daftarPenandatangan;
        if ($daftar->isEmpty()) {
            throw new \DomainException('Penandatangan belum dipilih. Edit draft dan pilih penandatangan dulu.');
        }
        foreach ($daftar as $p) {
            if (!$p->file_ttd_stempel || !Storage::disk('local')->exists($p->file_ttd_stempel)) {
                throw new \DomainException("{$p->nama_lengkap} belum punya file TTD & stempel. Upload dulu di menu Penandatangan.");
            }
        }
    }

    /**
     * $pratinjau = true: nomor yang tampil adalah calon nomor berikutnya (belum dikunci).
     * Selain itu hasilnya sama persis dengan PDF final.
     */
    public function buatPdf(SuratKeluar $s, bool $pratinjau = false)
    {
     $s->loadMissing(['klasifikasi', 'penandatangan', 'penandatanganList', 'detail']);
        $kop = PengaturanSekolah::ambil();

        if ($pratinjau && !$s->nomor_lengkap) {
            $this->isiTurunan($s);
            $s->nomor_lengkap = $this->nomorLengkap($s, $this->nomorBerikutnya($s->tahun));
        }

              $data = [
            's'         => $s,
            'kop'       => $kop,
            'kopGambar' => $this->dataUri($kop['kop_gambar'] ?? null, 'public'),
            'logo'      => $this->dataUri($kop['logo'] ?? null, 'public'),
            'penandatangan' => $s->daftarPenandatangan->map(fn ($p) => [
                'jabatan' => $p->jabatan, 'nama' => $p->nama_lengkap, 'nip' => $p->nip,
                'ttd'     => $this->dataUri($p->file_ttd_stempel, 'local'),
            ])->values()->all(),
        ];

        $buat = fn () => Pdf::loadView('surat.pdf', $data)->setPaper('letter', 'portrait');

        // 2+ penandatangan: TTD ditempel ke margin bawah halaman terakhir.
        // Render pertama hanya untuk mengukur di mana isi surat berakhir; render kedua memberi spacer.
        $n = count($data['penandatangan']);
        if ($n > 1) {
            $y = null;
            $uji = $buat();
            $uji->getDomPDF()->setCallbacks([['event' => 'begin_frame', 'f' => function ($frame) use (&$y) {
                $node = $frame->get_node();
                if ($node instanceof \DOMElement && $node->getAttribute('id') === 'akhir') {
                    $y = $frame->get_position()['y'];
                }
            }]]);
            $uji->output();

            $tinggi = ((int) ceil($n / 2) - 1) * 125 + 105;   // harus sama dengan $tinggiTtd di pdf.blade.php
            if ($y !== null && $y + 29.9 + $tinggi <= self::BAWAH) {
                $data['spacer'] = max(0, self::BAWAH - $tinggi - 29.9 - $y - 1);
            }
        }

        return isset($data['spacer']) ? $buat() : ($uji ?? $buat());
    }

    /** Kode unik 6 karakter untuk surat masuk, tanpa huruf/angka yang mudah tertukar (0, O, 1, I, L). */
    public function kodeUnik(): string
    {
        $abjad = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';
            for ($i = 0; $i < 6; $i++) {
                $kode .= $abjad[random_int(0, strlen($abjad) - 1)];
            }
        } while (SuratMasuk::where('kode_unik', $kode)->exists());

        return $kode;
    }

    public function log(?User $u, ?SuratKeluar $s, string $aksi, ?string $ket = null): void
    {
        LogAktivitas::create([
            'id_user'    => $u?->id_user,
            'id_surat'   => $s?->id_surat,
            'aksi'       => $aksi,
            'keterangan' => $ket,
        ]);
    }

    private function dataUri(?string $path, string $disk = 'public'): ?string
    {
        $d = Storage::disk($disk);
        if (!$path || !$d->exists($path)) {
            return null;
        }
        return 'data:' . ($d->mimeType($path) ?: 'image/png') . ';base64,' . base64_encode($d->get($path));
    }
}
