<?php

namespace App\Http\Controllers;

use App\Models\{DetailKegiatan, JenisSurat, KlasifikasiSurat, LogAktivitas, Pegawai, PengaturanSekolah, SuratKeluar};
use App\Services\SuratService;
use App\Support\Html;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\Rule;

class SuratKeluarController extends Controller
{
    public function __construct(private SuratService $svc) {}

    public function create(Request $r)
    {
        $surat = new SuratKeluar;
        $tpl   = $r->filled('template') ? SuratKeluar::with(['detail', 'klasifikasi'])->find($r->template) : null;

        if ($tpl) {
            // salin isi surat lama; nomor, tanggal, dan status tetap baru
            $surat->forceFill($tpl->only([
                'id_jenis_surat', 'id_klasifikasi', 'id_penandatangan', 'perihal', 'lampiran',
                'tujuan_surat', 'paragraf_pembuka', 'paragraf_penutup',
            ]));
            if ($tpl->detail) {
                $surat->setRelation('detail', $tpl->detail);
            }
        }

         $surat->setRelation('penandatanganList', $tpl?->daftarPenandatangan ?? collect());

        return view('surat.form', $this->formData($surat) + ['template' => $tpl]);
    }

    public function store(Request $r)
    {
        $data = $this->valid($r);

        $s = $this->simpan(new SuratKeluar, $data, $r);
        $this->svc->log($r->user(), $s, 'buat');

        return $this->lanjut($r, $s);
    }

    public function show(SuratKeluar $surat)
    {
      $surat->load(['jenisSurat', 'klasifikasi', 'penandatangan', 'penandatanganList', 'pembuat', 'detail']);

        return view('surat.show', [
            'surat' => $surat,
            'logs'  => LogAktivitas::with('user')->where('id_surat', $surat->id_surat)->latest()->get(),
        ]);
    }

    public function edit(SuratKeluar $surat)
    {
        if (!$surat->isDraft()) {
            return redirect()->route('surat.show', $surat)->withErrors(['x' => 'Surat yang sudah final tidak bisa diedit. Pakai "Template" untuk membuat surat baru dari isinya.']);
        }
        $surat->load('detail');
        return view('surat.form', $this->formData($surat));
    }

    public function update(Request $r, SuratKeluar $surat)
    {
        abort_unless($surat->isDraft(), 403);

        $data = $this->valid($r);

        $s = $this->simpan($surat, $data, $r);
        $this->svc->log($r->user(), $s, 'ubah');

        return $this->lanjut($r, $s);
    }

    public function destroy(Request $r, SuratKeluar $surat)
    {
        abort_unless($surat->isDraft(), 403);
        $this->svc->log($r->user(), null, 'hapus_draft', $surat->perihal);
        $surat->delete();

        return redirect()->route('surat.index')->with('ok', 'Draft dihapus.');
    }

    /** Finalisasi dari halaman mana pun (detail surat, daftar draft di Buat Surat). */
    public function finalisasi(Request $r, SuratKeluar $surat)
    {
        return $this->jalankan(fn () => $this->svc->finalisasi($surat, $r->user()),
            fn () => redirect()->route('surat.show', $surat)->with('ok', 'Surat final dengan nomor ' . $surat->fresh()->nomor_lengkap . '. PDF siap diunduh.'));
    }

    /** Pratinjau PDF draft: sama dengan hasil final, nomor masih calon. */
    public function pratinjau(SuratKeluar $surat)
    {
        abort_unless($surat->isDraft(), 404);

        return $this->svc->buatPdf($surat, true)->stream('pratinjau-surat.pdf');
    }

    public function batal(Request $r, SuratKeluar $surat)
    {
        abort_unless($surat->isFinal(), 403);
        $r->validate(['alasan' => 'required|string|max:255']);
        $this->svc->batalkan($surat, $r->user(), $r->alasan);

        return back()->with('ok', 'Surat dibatalkan. Nomor tetap tercatat dan tidak dipakai ulang.');
    }

    public function pdf(Request $r, SuratKeluar $surat)
    {
        abort_unless($surat->path_pdf && Storage::disk('local')->exists($surat->path_pdf), 404);

        return $r->boolean('unduh')
            ? Storage::disk('local')->download($surat->path_pdf, $surat->nama_file)
            : Storage::disk('local')->response($surat->path_pdf, $surat->nama_file, ['Content-Type' => 'application/pdf']);
    }

    // ---------- helper ----------

    private function formData(SuratKeluar $surat): array
    {
        $y = now()->year;
        $map = [];
        foreach ([$y - 1, $y, $y + 1] as $t) {
            $map[$t] = $this->svc->nomorBerikutnya($t);
        }

        return [
            'surat'       => $surat,
            'jenisSurat'  => JenisSurat::where('aktif', true)->orderBy('urutan')->get(),
            'klasifikasi' => KlasifikasiSurat::orderBy('kode_indeks')->get(),
            'pegawai'     => Pegawai::where('aktif', true)->orderBy('nama_lengkap')->get(),
            'kop'         => PengaturanSekolah::kop(),
            'nomorMap'    => $map,
            'drafts'      => SuratKeluar::with('klasifikasi')->where('status_surat', SuratKeluar::DRAFT)
                ->when($surat->exists, fn ($q) => $q->where('id_surat', '!=', $surat->id_surat))
                ->latest('updated_at')->limit(15)->get(),
        ];
    }

    private function valid(Request $r): array
    {
        return $r->validate([
            'id_jenis_surat'    => 'required|exists:jenis_surat,id_jenis_surat',
            'id_klasifikasi'    => 'required|exists:klasifikasi_surat,id_klasifikasi',
            'penandatangan'     => 'required|array|min:1|max:6',
            'penandatangan.*'   => ['required', 'distinct', Rule::exists('pegawai', 'id_pegawai')->where('aktif', true)],
            'tgl_surat'         => 'required|date',
            'perihal'           => 'required|string|max:255',
            'lampiran'          => 'nullable|string|max:255',
            'tujuan_surat'      => 'required|string',
            'paragraf_pembuka'  => 'nullable|string',
            'paragraf_penutup'  => 'nullable|string',
            'tgl_kegiatan'      => 'required_with:ada_kegiatan|nullable|date',
            'jam_mulai'         => 'required_with:ada_kegiatan|nullable|date_format:H:i',
            'jam_selesai'       => 'nullable|date_format:H:i|after:jam_mulai',
              'tempat_kegiatan'   => 'required_with:ada_kegiatan|nullable|string|max:255',
        ], [
            'penandatangan.required'   => 'Pilih minimal satu penandatangan.',
            'penandatangan.max'        => 'Penandatangan maksimal 6 orang.',
            'penandatangan.*.required' => 'Pilih penandatangan di semua baris, atau hapus baris yang kosong.',
            'penandatangan.*.distinct' => 'Penandatangan yang sama dipilih dua kali.',
        ]);
    }

    private function simpan(SuratKeluar $s, array $d, Request $r): SuratKeluar
    {
        DB::transaction(function () use ($s, $d, $r) {
            $s->fill([
                'id_jenis_surat'   => $d['id_jenis_surat'],
                'id_klasifikasi'   => $d['id_klasifikasi'],
               'id_penandatangan' => $d['penandatangan'][0], // penandatangan pertama
                'tgl_surat'        => $d['tgl_surat'],
                'perihal'          => $d['perihal'],
                'lampiran'         => $d['lampiran'] ?? '-',
                'tujuan_surat'     => $d['tujuan_surat'],
                'paragraf_pembuka' => Html::bersih($d['paragraf_pembuka'] ?? '') ?: null,
                'paragraf_penutup' => Html::bersih($d['paragraf_penutup'] ?? '') ?: null,
            ]);

            if (!$s->exists) {
                $s->id_pembuat   = $r->user()->id_user;
                $s->status_surat = SuratKeluar::DRAFT;
            }
            $this->svc->isiTurunan($s);
            $s->save();

            $s->penandatanganList()->sync(
                collect($d['penandatangan'])->values()->mapWithKeys(fn ($id, $i) => [(int) $id => ['urutan' => $i + 1]])->all()
            );

            if ($r->boolean('ada_kegiatan')) {
                DetailKegiatan::updateOrCreate(['id_surat' => $s->id_surat], [
                    'tgl_kegiatan'    => $d['tgl_kegiatan'],
                    'jam_mulai'       => $d['jam_mulai'],
                    'jam_selesai'     => $d['jam_selesai'] ?? null,
                    'tempat_kegiatan' => $d['tempat_kegiatan'],
                ]);
            } else {
                DetailKegiatan::where('id_surat', $s->id_surat)->delete();
            }
        });

        return $s;
    }

    /** Jalankan aksi service; aturan bisnis yang dilanggar tampil sebagai pesan error. */
    private function jalankan(\Closure $aksi, \Closure $sukses)
    {
        try {
            $aksi();
        } catch (\DomainException $e) {
            return back()->withErrors(['x' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['x' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }

        return $sukses();
    }

    private function lanjut(Request $r, SuratKeluar $s)
    {
        if ($r->input('aksi') !== 'final') {
            return redirect()->route('surat.edit', $s)->with('ok', 'Draft tersimpan.');
        }

        try {
            $this->svc->finalisasi($s, $r->user());
        } catch (\DomainException $e) {
            // draft sudah tersimpan; kembalikan ke editnya (bukan form kosong) supaya tidak jadi dobel
            return redirect()->route('surat.edit', $s)
                ->with('ok', 'Draft tersimpan, tapi belum bisa difinalisasi.')
                ->withErrors(['x' => $e->getMessage()]);
        }

        return redirect()->route('surat.show', $s)->with('ok', 'Surat final dengan nomor ' . $s->fresh()->nomor_lengkap . '. PDF siap diunduh.');
    }
}
