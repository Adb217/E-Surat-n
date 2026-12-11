<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
{{--
    Mengikuti contoh surat asli (INFORMASI_KBM_23_OKTOBER_2026.pdf):
    kertas Letter, margin kiri 103.9pt / kanan 87pt, teks 11.3pt Times,
    jarak baris 15pt, paragraf menjorok 23.5pt, "Yth." dan tujuan tebal,
    perihal tidak tebal, nama penandatangan tebal tanpa garis bawah,
    cap + TTD menimpa teks "Kepala Sekolah,".
--}}
<style>
    @page { margin: 20.6pt 87pt 30pt 103.9pt; }
    body { margin: 0; font-family: "Times New Roman", Times, serif; font-size: 11.3pt; line-height: 15.07pt; color: #000; }
    table { border-collapse: collapse; }
    td { padding: 0; vertical-align: top; }

    .isi { text-align: justify; }
    .isi p { margin: 0; text-indent: 23.5pt; }
    .isi li p { text-indent: 0; }
    .pembuka p:first-child { text-indent: 0; }          /* "Dengan hormat," tidak menjorok */
    .isi ul, .isi ol { margin: 15pt 0; padding: 0 0 0 16.3pt; }
    .isi li { margin: 0; }
    .isi li ul, .isi li ol, .isi td ul, .isi td ol, .isi th ul, .isi th ol { margin: 0; }   /* bersarang & di dalam tabel: tanpa jarak ekstra */
    .isi ul + ul, .isi ul + ol, .isi ol + ul, .isi ol + ol { margin-top: 0; }
    .isi td p, .isi th p { text-indent: 0; }                                                /* teks di sel tabel tidak menjorok */
    .isi table { border-collapse: collapse; width: 100%; margin: 7pt 0; }
    .isi th, .isi td { border: 1px solid #000; padding: 2pt 5pt; vertical-align: top; text-align: left; }
    .isi th { background: #eeeeee; font-weight: bold; }
</style>
</head>
<body>

{{-- KOP --}}
@if ($kopGambar)
    <img src="{{ $kopGambar }}" style="display:block;width:423.7pt;height:70.6pt;margin-left:-6pt">
@else
    @php
        $akr = preg_replace(['/\'([^\']+)\'/u', '/"([^"]+)"/u'], ['‘$1’', '“$1”'], $kop['akreditasi'] ?? '');
        $baris = 'position:absolute;left:66.2pt;white-space:nowrap;font-weight:bold;';
    @endphp
    <div style="position:relative;width:423.7pt;height:70.6pt;margin-left:-6pt;font-weight:bold">
        @if ($logo)
            <div style="position:absolute;left:6.8pt;top:8.3pt;width:56.2pt;height:56pt;text-align:center"><img src="{{ $logo }}" style="height:56pt"></div>
        @endif
        <div style="{{ $baris }}top:6.55pt;font-size:13.7pt;line-height:13.7pt;color:#1004fa">{{ $kop['nama_yayasan'] ?? '' }}</div>
        <div style="{{ $baris }}top:21.4pt;font-size:8.2pt;line-height:8.2pt;color:#e8101a">{{ $kop['nama_program'] ?? '' }}</div>
        <div style="{{ $baris }}top:29.65pt;font-size:17.1pt;line-height:17.1pt;color:#fb050a">{{ $kop['nama_sekolah'] ?? '' }}</div>
        <div style="{{ $baris }}top:48.65pt;font-size:6.8pt;line-height:6.8pt">{{ $kop['alamat'] ?? '' }}</div>
        <div style="{{ $baris }}top:56.5pt;font-size:6.3pt;line-height:6.3pt">TELEPON: {{ $kop['telepon'] ?? '' }}, WEBSITE: {{ $kop['website'] ?? '' }}, E-MAIL: {{ $kop['email'] ?? '' }}</div>
        <div style="position:absolute;left:327pt;top:4.35pt;width:96pt;font-size:9pt;line-height:13.4pt">
            <div>{{ $akr }}</div>
            <div>NSS: {{ $kop['nss'] ?? '' }}</div>
            <div>NPSN: {{ $kop['npsn'] ?? '' }}</div>
        </div>
        <div style="position:absolute;left:0;top:66.5pt;width:423.7pt;height:1.7pt;background:#000"></div>
    </div>
@endif

{{-- NOMOR / LAMPIRAN / PERIHAL + TANGGAL --}}
<table style="margin-top:7.4pt">
    <tr>
        <td width="296.9pt">
            <table>
                <tr><td width="57.3pt">Nomor</td><td>: {{ $s->nomor_lengkap }}</td></tr>
                <tr><td>Lampiran</td><td>: {{ $s->lampiran }}</td></tr>
                <tr><td>Perihal</td><td>: {{ $s->perihal }}</td></tr>
            </table>
        </td>
        <td>{{ $s->tgl_surat->locale('id')->translatedFormat('j F Y') }}</td>
    </tr>
</table>

{{-- TUJUAN --}}
<div style="margin-top:15pt;font-weight:bold">
    <div>Yth.,</div>
    <div>{!! nl2br(e($s->tujuan_surat)) !!}</div>
    <div>di Tempat</div>
</div>

{{-- ISI --}}
<div class="isi pembuka" style="margin-top:15pt">{!! \App\Support\Html::bersih($s->paragraf_pembuka) !!}</div>

@if ($s->detail)
    <table style="margin:15pt 0 15pt 23.5pt">
        <tr><td width="82pt">Hari/Tanggal</td><td>: {{ $s->detail->hari_tgl_teks }}</td></tr>
        <tr><td>Pukul</td><td>: {{ $s->detail->waktu_teks }}</td></tr>
        <tr><td>Tempat</td><td>: {!! nl2br(e($s->detail->tempat_kegiatan)) !!}</td></tr>
    </table>
@endif

<div class="isi">{!! \App\Support\Html::bersih($s->paragraf_penutup) !!}</div>

{{-- TANDA TANGAN: 1 orang di kanan (seperti surat asli, rata kiri dalam blok).
     2+ orang: teks & cap rata tengah di bloknya, dan blok ditempel ke margin bawah halaman terakhir. --}}
@php
    $n = count($penandatangan);
    $banyak = $n > 1;
    $baris = max(1, (int) ceil($n / 2));
    $tinggiTtd = $banyak ? ($baris - 1) * 125 + 105 : $baris * 125;
@endphp
@if ($banyak)
    {{-- penanda untuk SuratService::buatPdf() mengukur posisi akhir isi --}}
    <div id="akhir" style="height:0"></div>
    @if (($spacer ?? 0) > 0)
        <div style="height:{{ number_format($spacer, 2, '.', '') }}pt"></div>
    @endif
@endif
<div style="position:relative;margin-top:29.9pt;height:{{ $tinggiTtd }}pt;page-break-inside:avoid">
    @foreach ($penandatangan as $i => $g)
        @php
            $sendiri = $n % 2 === 1 && $i === $n - 1;
            $x = $n === 1 ? 226.6 : ($sendiri ? 177.1 : ($i % 2 === 0 ? 55.1 : 226.6));
            $w = $n === 1 || $i % 2 === 1 ? 190 : 165;
            $imgKiri = $banyak ? round(($w - 165) / 2, 2) : -49.1;
        @endphp
        <div style="position:absolute;left:{{ $x }}pt;top:{{ intdiv($i, 2) * 125 }}pt;width:{{ $w }}pt;{{ $banyak ? 'text-align:center;' : '' }}">
            @if ($g['ttd'])
                <img src="{{ $g['ttd'] }}" style="position:absolute;left:{{ $imgKiri }}pt;top:-16.6pt;width:165pt;height:124.8pt;z-index:1">
            @endif
            <div style="position:relative;z-index:2;font-weight:bold;height:15.07pt">{{ $g['jabatan'] }},</div>
            <div style="height:59.9pt"></div>
            <div style="position:relative;z-index:2;font-weight:bold">{{ $g['nama'] }}</div>
            @if ($g['nip'])
                <div>NIP. {{ $g['nip'] }}</div>
            @endif
        </div>
    @endforeach
</div>

</body>
</html>
