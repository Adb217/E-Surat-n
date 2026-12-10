<?php

namespace Tests\Feature;

use App\Models\{JenisSurat, KlasifikasiSurat, Pegawai, PengaturanSekolah, SuratKeluar, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurSuratTest extends TestCase
{
    use RefreshDatabase;

    private User $tu;
    private Pegawai $pen;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');

        $this->pen = Pegawai::create(['nama_lengkap' => 'Deden Hendradi, S.Kom., M.Pd.', 'jabatan' => 'Kepala Sekolah', 'aktif' => true]);
        $this->tu = User::create(['username' => 'tu', 'nama_lengkap' => 'TU', 'role' => 'admin', 'password' => 'rahasia123']);
        KlasifikasiSurat::create(['kode_indeks' => 'H', 'keterangan' => 'Humas']);
        KlasifikasiSurat::create(['kode_indeks' => 'K', 'keterangan' => 'Kurikulum']);
        PengaturanSekolah::create(['kunci' => 'nomor_awal', 'nilai' => '630']);
        JenisSurat::create(['nama_jenis' => 'Surat Pemberitahuan', 'urutan' => 1, 'aktif' => true]);
    }

    private function adaTtd(): void
    {
        Storage::disk('local')->put('ttd/k.png', file_get_contents(base_path('database/seeders/assets/ttd_stempel.png')));
        $this->pen->update(['file_ttd_stempel' => 'ttd/k.png']);
    }

    private function buat(string $aksi = 'draft', array $extra = [])
    {
        return $this->actingAs($this->tu)->post(route('surat.store'), $extra + [
            'aksi' => $aksi, 'id_jenis_surat' => JenisSurat::first()->id_jenis_surat, 'id_klasifikasi' => KlasifikasiSurat::first()->id_klasifikasi,
            'id_penandatangan' => $this->pen->id_pegawai, 'tgl_surat' => '2026-10-22',
            'perihal' => 'Pemberitahuan', 'lampiran' => '-', 'tujuan_surat' => "Orangtua/Wali\nKelas 11",
            'paragraf_pembuka' => '<p>Dengan hormat,</p>', 'paragraf_penutup' => '<p>Demikian.</p>',
        ]);
    }

    public function test_draft_lalu_finalisasi_menghasilkan_nomor_dan_pdf(): void
    {
        $this->adaTtd();
        $this->buat('draft');
        $s = SuratKeluar::first();
        $this->assertSame('Draft', $s->status_surat);
        $this->assertNull($s->nomor_lengkap);

        $this->actingAs($this->tu)->post(route('surat.finalisasi', $s))->assertRedirect(route('surat.show', $s));
        $s->refresh();
        $this->assertSame('Final', $s->status_surat);
        $this->assertSame('630/SMK-Kosgoro/H/X/2026', $s->nomor_lengkap);
        $this->assertStringStartsWith('%PDF', Storage::disk('local')->get($s->path_pdf));

        $this->actingAs($this->tu)->post(route('surat.finalisasi', $s))->assertSessionHasErrors('x'); // tidak bisa dua kali
        $this->assertSame(1, SuratKeluar::whereNotNull('nomor_urut')->count());
    }

    public function test_simpan_dan_finalisasi_sekaligus(): void
    {
        $this->adaTtd();
        $this->buat('final')->assertRedirect();
        $this->assertSame('Final', SuratKeluar::first()->status_surat);
    }

    public function test_finalisasi_tanpa_ttd_gagal_tapi_draft_tersimpan_tanpa_dobel(): void
    {
        $this->buat('final')->assertRedirect(); // ke halaman edit draft, bukan form kosong
        $this->assertSame(1, SuratKeluar::count());
        $this->assertSame('Draft', SuratKeluar::first()->status_surat);
    }

    public function test_detail_kegiatan_memakai_tanggal_dan_jam(): void
    {
        $this->buat('draft', ['ada_kegiatan' => 1, 'tgl_kegiatan' => '2026-09-04', 'jam_mulai' => '13:00', 'tempat_kegiatan' => 'Aula Lt. 3']);
        $d = SuratKeluar::first()->detail;
        $this->assertSame('Jum’at, 04 September 2026', $d->hari_tgl_teks);
        $this->assertSame('13:00 s.d selesai', $d->waktu_teks);

        $this->actingAs($this->tu)->put(route('surat.update', SuratKeluar::first()), [
            'aksi' => 'draft', 'id_jenis_surat' => JenisSurat::first()->id_jenis_surat, 'id_klasifikasi' => KlasifikasiSurat::first()->id_klasifikasi, 'id_penandatangan' => $this->pen->id_pegawai, 'tgl_surat' => '2026-10-22',
            'perihal' => 'P', 'tujuan_surat' => 'T', 'ada_kegiatan' => 1, 'tgl_kegiatan' => '2026-09-04',
            'jam_mulai' => '13:00', 'jam_selesai' => '15:30', 'tempat_kegiatan' => 'Aula',
        ])->assertSessionHasNoErrors();
        $this->assertSame('13:00 s.d 15:30', SuratKeluar::first()->detail->fresh()->waktu_teks);
    }

    public function test_template_menyalin_isi_tanpa_mengubah_surat_lama(): void
    {
        $this->adaTtd();
        $this->buat('final', ['perihal' => 'Rapat Komite', 'paragraf_pembuka' => '<p>Dengan hormat,</p><p>Isi khusus.</p>']);
        $lama = SuratKeluar::first();

        $this->actingAs($this->tu)->get(route('surat.create', ['template' => $lama->id_surat]))
            ->assertOk()->assertSee('Dibuat dari template')->assertSee('Rapat Komite')->assertSee('Isi khusus.');
        $this->assertSame(1, SuratKeluar::count());
    }

    public function test_cari_dengan_format_nomor_surat(): void
    {
        $this->adaTtd();
        $this->buat('final', ['perihal' => 'Surat H Oktober']);
        $this->buat('final', ['perihal' => 'Surat K Oktober', 'id_klasifikasi' => KlasifikasiSurat::where('kode_indeks', 'K')->value('id_klasifikasi')]);
        $this->buat('final', ['perihal' => 'Surat H Januari', 'tgl_surat' => '2026-01-05']);

        // nomor: 630/.../H/X/2026, 631/.../K/X/2026, 632/.../H/I/2026
        $cari = fn ($q) => $this->actingAs($this->tu)->get(route('surat.index', ['q' => $q]));
        $cari('630/SMK-Kosgoro/H/X/2026')->assertSee('630/SMK-Kosgoro/H/X/2026')->assertDontSee('631/SMK-Kosgoro/K/X/2026');
        $cari('//H//2026')->assertSee('630/SMK-Kosgoro/H/X/2026')->assertSee('632/SMK-Kosgoro/H/I/2026')->assertDontSee('631/SMK-Kosgoro/K/X/2026');
        $cari('*/*/*/10/2026')->assertSee('631/SMK-Kosgoro/K/X/2026')->assertDontSee('632/SMK-Kosgoro/H/I/2026'); // bulan angka -> romawi
        $cari('Januari')->assertSee('632/SMK-Kosgoro/H/I/2026')->assertDontSee('630/SMK-Kosgoro/H/X/2026');       // teks biasa -> perihal
    }

    public function test_kolom_arsip_menampilkan_nomor_surat_lengkap(): void
    {
        $this->adaTtd();
        $this->buat('final');
        $this->buat('draft', ['perihal' => 'Masih draft']);

        $this->actingAs($this->tu)->get(route('surat.index'))->assertOk()
            ->assertSee('Nomor surat')->assertSee('630/SMK-Kosgoro/H/X/2026')->assertSee('Draft (belum bernomor)');
    }

    public function test_ttd_tidak_bisa_diakses_publik(): void
    {
        $this->adaTtd();
        $this->get(route('pegawai.ttd', $this->pen))->assertRedirect(route('login'));
        $this->actingAs($this->tu)->get(route('pegawai.ttd', $this->pen))->assertOk();
    }

    public function test_semua_halaman_tampil(): void
    {
        $this->adaTtd();
        $this->buat('draft');
        $draft = SuratKeluar::first();
        $tu = $this->actingAs($this->tu);

        foreach (['dashboard', 'surat.create', 'surat.index', 'masuk.create', 'klasifikasi.index', 'pegawai.index', 'pengaturan.edit', 'bantuan'] as $r) {
            $tu->get(route($r))->assertOk();
        }
        $tu->get(route('surat.create'))->assertSee('Draft tersimpan')->assertSee('Finalisasi');
        $tu->get(route('surat.edit', $draft))->assertOk();
        $tu->get(route('surat.show', $draft))->assertOk()->assertSee('Finalisasi &amp; Buat PDF', false)->assertSee('Buat surat baru dari ini');
        $tu->get(route('surat.pratinjau', $draft))->assertOk()->assertHeader('content-type', 'application/pdf');

        $tu->post(route('surat.finalisasi', $draft));
        $tu->get(route('surat.show', $draft))->assertOk()->assertSee('Unduh PDF')->assertDontSee('Verifikasi')->assertDontSee('SHA');
        $tu->get(route('surat.pdf', $draft))->assertOk();
    }
}
