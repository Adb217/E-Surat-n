<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\KlasifikasiSurat;
use App\Models\SuratMasuk;
use App\Services\SuratService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    public function __construct(
        private SuratService $svc
    ) {}

    public function create()
    {
        return view(
            'masuk.form',
            $this->data(new SuratMasuk)
        );
    }

    public function store(Request $request)
    {
        $data = $this->valid($request);

        $masuk = new SuratMasuk($data);

        $masuk->kode_unik = $this->svc->kodeUnik();

        $masuk->id_pencatat = $request->user()->id_user;

        if ($request->hasFile('berkas')) {
            $masuk->file_scan = $request
                ->file('berkas')
                ->store('surat-masuk', 'local');
        }

        $masuk->save();

        $this->svc->log(
            $request->user(),
            null,
            'masuk_catat',
            $masuk->kode_unik
        );

        return redirect()
            ->route('masuk.show', $masuk)
            ->with(
                'ok',
                'Surat masuk berhasil dicatat.'
            );
    }

    public function show(SuratMasuk $masuk)
    {
        $masuk->load([
            'jenisSurat',
            'klasifikasi',
            'pencatat',
        ]);

        return view('masuk.show', [
            'masuk' => $masuk,
        ]);
    }

    public function edit(SuratMasuk $masuk)
    {
        return view(
            'masuk.form',
            $this->data($masuk)
        );
    }

    public function update(
        Request $request,
        SuratMasuk $masuk
    ) {
        $data = $this->valid($request);

        $masuk->fill($data);

        if ($request->hasFile('berkas')) {

            if ($masuk->file_scan) {
                Storage::disk('local')->delete(
                    $masuk->file_scan
                );
            }

            $masuk->file_scan = $request
                ->file('berkas')
                ->store('surat-masuk', 'local');
        }

        $masuk->save();

        return redirect()
            ->route('masuk.show', $masuk)
            ->with(
                'ok',
                'Surat masuk berhasil diperbarui.'
            );
    }

    public function destroy(
        Request $request,
        SuratMasuk $masuk
    ) {
        if ($masuk->file_scan) {
            Storage::disk('local')->delete(
                $masuk->file_scan
            );
        }

        $this->svc->log(
            $request->user(),
            null,
            'masuk_hapus',
            $masuk->kode_unik
        );

        $masuk->delete();

        return redirect()
            ->route('surat.index')
            ->with('ok', 'Surat masuk berhasil dihapus.');
    }

    public function berkas(
        Request $request,
        SuratMasuk $masuk
    ) {
        abort_unless(
            $masuk->file_scan &&
            Storage::disk('local')->exists($masuk->file_scan),
            404
        );

        $nama = 'surat-masuk-'
            . $masuk->kode_unik
            . '.'
            . pathinfo(
                $masuk->file_scan,
                PATHINFO_EXTENSION
            );

        return $request->boolean('unduh')
            ? Storage::disk('local')->download(
                $masuk->file_scan,
                $nama
            )
            : Storage::disk('local')->response(
                $masuk->file_scan,
                $nama
            );
    }

    private function data(SuratMasuk $masuk): array
    {
        return [
            'm' => $masuk,

            'jenisSurat' => JenisSurat::where('aktif', true)
                ->orderBy('urutan')
                ->get(),

            'klasifikasi' => KlasifikasiSurat::orderBy(
                'kode_indeks'
            )->get(),
        ];
    }

    private function valid(Request $request): array
    {
        $data = $request->validate([
            'tgl_diterima' => 'required|date',

            'tgl_surat' => 'nullable|date',

            'nomor_surat_asal' => 'nullable|string|max:255',

            'pengirim' => 'required|string|max:255',

            'perihal' => 'required|string|max:255',

            'id_jenis_surat' => [
                'required',
                'exists:jenis_surat,id_jenis_surat',
            ],

            'id_klasifikasi' => [
                'nullable',
                'exists:klasifikasi_surat,id_klasifikasi',
            ],

            'catatan' => 'nullable|string',

            'berkas' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx|max:10240',
        ]);

        unset($data['berkas']);

        return $data;
    }
}