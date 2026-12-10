<?php

namespace App\Http\Controllers;

use App\Models\{JenisSurat, SuratKeluar, SuratMasuk};
use App\Services\SuratService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArsipController extends Controller
{
    public function index(Request $r)
    {
        $arah   = in_array($r->arah, ['keluar', 'masuk'], true) ? $r->arah : null;
        $status = in_array($r->status, ['Draft', 'Final', 'Dibatalkan'], true) ? $r->status : null;
        if ($arah === 'masuk') {
            $status = null;
        }
        $bulan = $r->filled('bulan') ? (int) $r->bulan : null;
        $tahun = $r->filled('tahun') ? (int) $r->tahun : null;

        $jenis = $r->filled('jenis') ? (int) $r->jenis : null;

        $q     = trim((string) $r->q);
        $rumus = $this->rumus($q);          // "631/SMK-Kosgoro/H/X/2026" -> pecahan; null kalau teks biasa
        $kata  = mb_strtolower($q);

        // pencarian teks biasa (perihal, nomor, tujuan, dst.)
        $cari = function ($b, array $cols) use ($kata, $rumus) {
            if ($kata === '' || $rumus) {
                return $b;
            }
            return $b->where(function ($w) use ($cols, $kata) {
                foreach ($cols as $c) {
                    $w->orWhereRaw("LOWER($c) LIKE ?", ['%' . $kata . '%']);
                }
            });
        };

        $qKeluar = fn () => $cari(
            DB::table('surat_keluar as s')
                ->leftJoin('klasifikasi_surat as k', 'k.id_klasifikasi', '=', 's.id_klasifikasi')
                ->leftJoin('jenis_surat as j', 'j.id_jenis_surat', '=', 's.id_jenis_surat')
                ->when($bulan, fn ($b) => $b->whereMonth('s.tgl_surat', $bulan))
                ->when($tahun, fn ($b) => $b->whereYear('s.tgl_surat', $tahun))
                ->when($jenis, fn ($b) => $b->where('s.id_jenis_surat', $jenis))
                // pencarian berformat nomor: tiap bagian yang diisi harus cocok persis
                ->when($rumus && $rumus['urut'] !== null, fn ($b) => $b->where('s.nomor_urut', $rumus['urut']))
                ->when($rumus && $rumus['kode'] !== null, fn ($b) => $b->whereRaw('UPPER(k.kode_indeks) = ?', [$rumus['kode']]))
                ->when($rumus && $rumus['bulan'] !== null, fn ($b) => $b->whereRaw('UPPER(s.bulan_romawi) = ?', [$rumus['bulan']]))
                ->when($rumus && $rumus['tahun'] !== null, fn ($b) => $b->where('s.tahun', $rumus['tahun'])),
            ['s.perihal', 's.nomor_lengkap', 's.tujuan_surat', 'j.nama_jenis']
        );

        $qMasuk = fn () => $cari(
            DB::table('surat_masuk as s')
                ->leftJoin('jenis_surat as j', 'j.id_jenis_surat', '=', 's.id_jenis_surat')
                ->when($bulan, fn ($b) => $b->whereMonth('s.tgl_diterima', $bulan))
                ->when($tahun, fn ($b) => $b->whereYear('s.tgl_diterima', $tahun))
                ->when($jenis, fn ($b) => $b->where('s.id_jenis_surat', $jenis)),
            ['s.perihal', 's.nomor_surat_asal', 's.pengirim', 's.kode_unik', 'j.nama_jenis']
        );

        $kolomK = "'keluar' as arah, s.id_surat as id, s.tgl_surat as tanggal, s.nomor_lengkap as nomor, "
            . "j.nama_jenis as jenis_nama, s.status_surat as status, s.perihal as perihal, s.tujuan_surat as tujuan";
        $kolomM = "'masuk' as arah, s.id_masuk as id, s.tgl_diterima as tanggal, s.nomor_surat_asal as nomor, "
            . "j.nama_jenis as jenis_nama, 'Diterima' as status, s.perihal as perihal, s.pengirim as tujuan";

        $pakaiKeluar = $arah !== 'masuk';
        $pakaiMasuk  = $arah !== 'keluar' && !$status && !$rumus;

        $bagian = [];
        if ($pakaiKeluar) {
            $bagian[] = $qKeluar()->when($status, fn ($b) => $b->where('s.status_surat', $status))->selectRaw($kolomK);
        }
        if ($pakaiMasuk) {
            $bagian[] = $qMasuk()->selectRaw($kolomM);
        }

        if ($bagian) {
            $dasar = array_shift($bagian);
            foreach ($bagian as $b) {
                $dasar->unionAll($b);
            }
            $items = DB::query()->fromSub($dasar, 'u')
                ->orderByDesc('tanggal')->orderByDesc('id')
                ->paginate(15)->withQueryString();
        } else {
            $items = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
        }

        // hitungan ikut filter bulan/tahun/jenis/pencarian
        $nKeluar = $pakaiKeluar ? $qKeluar()->where('s.status_surat', 'Final')->count() : 0;
        $nDraft  = $pakaiKeluar ? $qKeluar()->where('s.status_surat', 'Draft')->count() : 0;
        $nMasuk  = $pakaiMasuk ? $qMasuk()->count() : 0;

        // rekap per bulan untuk satu tahun
        $ry = $tahun ?? now()->year;
        $rk = SuratKeluar::where('status_surat', 'Final')->whereYear('tgl_surat', $ry)->pluck('tgl_surat')->countBy(fn ($d) => $d->month);
        $rm = SuratMasuk::whereYear('tgl_diterima', $ry)->pluck('tgl_diterima')->countBy(fn ($d) => $d->month);

        $tahunList = SuratKeluar::pluck('tgl_surat')->map->year
            ->merge(SuratMasuk::pluck('tgl_diterima')->map->year)
            ->push(now()->year)->unique()->sortDesc()->values();

        return view('arsip.index', [
            'items'       => $items,
            'jenisSurat'  => JenisSurat::where('aktif', true)->orderBy('urutan')->get(),
            'tahunList'   => $tahunList,
            'nKeluar' => $nKeluar, 'nMasuk' => $nMasuk, 'nDraft' => $nDraft,
            'bulan' => $bulan, 'tahun' => $tahun, 'ry' => $ry, 'rk' => $rk, 'rm' => $rm,
            'rumus' => $rumus,
        ]);
    }

    /**
     * Pecah pencarian berformat nomor surat: No.urut / SMK-Kosgoro / Kode / Bulan / Tahun
     * Bagian kosong atau "*" = bebas. Contoh: "631/SMK-Kosgoro/H/X/2026", "/ /H/X/", "631//H".
     * Teks tanpa "/" dianggap pencarian biasa (return null).
     */
    private function rumus(string $q): ?array
    {
        if ($q === '' || !str_contains($q, '/')) {
            return null;
        }

        $p   = array_pad(array_map('trim', explode('/', $q)), 5, '');
        $isi = fn ($v) => $v !== '' && $v !== '*' && $v !== '-';
        $angka = fn ($v) => !$isi($v) ? null : (ctype_digit($v) ? (int) $v : -1); // -1 = tak akan cocok

        $bulan = null;
        if ($isi($p[3])) {
            $bulan = ctype_digit($p[3]) && $p[3] >= 1 && $p[3] <= 12
                ? SuratService::ROMAWI[(int) $p[3] - 1]   // "10" -> "X"
                : strtoupper($p[3]);
        }

        return [
            'urut'  => $angka($p[0]),
            'kode'  => $isi($p[2]) ? strtoupper($p[2]) : null,
            'bulan' => $bulan,
            'tahun' => $angka($p[4]),
        ];
    }
}
