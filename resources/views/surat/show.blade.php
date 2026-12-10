@extends('layouts.app')
@section('title', 'Detail Surat')

@section('content')
@php $d = $surat->detail; @endphp

<div class="mb-6 flex flex-wrap items-start justify-between gap-3">
    <div class="min-w-0">
        <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">{{ $surat->perihal }}</h1>
        <p class="mt-1 font-mono text-sm text-gray-500">{{ $surat->nomor_tampil }}</p>
    </div>
    @include('partials.badge', ['status' => $surat->status_surat])
</div>

<div class="gap-6 lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
    <div class="space-y-5">
        <section class="card space-y-3 text-sm">
            <h2 class="text-sm font-bold">Ringkasan</h2>
            <dl class="grid grid-cols-[110px_1fr] gap-x-3 gap-y-2">
                <dt class="text-gray-500">Tanggal</dt><dd>{{ $surat->tgl_surat->locale('id')->translatedFormat('d F Y') }}</dd>
                <dt class="text-gray-500">Jenis surat</dt><dd>{{ $surat->jenisSurat?->nama_jenis ?? '-' }}</dd>
                <dt class="text-gray-500">Klasifikasi</dt><dd>{{ $surat->klasifikasi->kode_indeks }} - {{ $surat->klasifikasi->keterangan }}</dd>
                <dt class="text-gray-500">Lampiran</dt><dd>{{ $surat->lampiran }}</dd>
                <dt class="text-gray-500">Kepada</dt><dd class="whitespace-pre-line">{{ $surat->tujuan_surat }}</dd>
                          <dt class="text-gray-500">Penandatangan</dt><dd>{{ $surat->daftarPenandatangan->pluck('nama_lengkap')->join(', ') ?: '-' }}</dd>
                <dt class="text-gray-500">Dibuat oleh</dt><dd>{{ $surat->pembuat?->nama_lengkap ?? '-' }}</dd>
                @if ($d)
                    <dt class="text-gray-500">Kegiatan</dt>
                    <dd>{{ $d->hari_tgl_teks }}<br>{{ $d->waktu_teks }}<br>{{ $d->tempat_kegiatan }}</dd>
                @endif
            </dl>
        </section>

        @if ($surat->isDraft())
            <section class="card space-y-4">
                <h2 class="text-sm font-bold">Draft</h2>
                <p class="text-xs text-gray-500">Surat belum bernomor. Finalisasi akan mengunci nomor, menempelkan TTD &amp; stempel {{ $surat->daftarPenandatangan->pluck('nama_lengkap')->join(', ') ?: 'penandatangan' }}, lalu membuat PDF. Setelah itu surat tidak bisa diedit.</p>
                <form method="POST" action="{{ route('surat.finalisasi', $surat) }}" onsubmit="return confirm('Finalisasi surat ini? Nomor akan dikunci dan surat tidak bisa diedit lagi.')">
                    @csrf
                    <button class="btn-primary">Finalisasi &amp; Buat PDF</button>
                </form>
                <div class="flex flex-wrap gap-3 border-t border-gray-100 pt-4">
                    <a href="{{ route('surat.edit', $surat) }}" class="btn-ghost">Edit draft</a>
                    <form method="POST" action="{{ route('surat.destroy', $surat) }}" onsubmit="return confirm('Hapus draft ini?')">
                        @csrf @method('DELETE')
                        <button class="btn-ghost !text-red-600">Hapus draft</button>
                    </form>
                </div>
            </section>
        @elseif ($surat->isFinal())
            <section class="card space-y-4">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('surat.pdf', [$surat, 'unduh' => 1]) }}" class="btn-primary">Unduh PDF</a>
                    <a href="{{ route('surat.pdf', $surat) }}" target="_blank" class="btn-ghost">Buka di tab baru</a>
                </div>
                <form method="POST" action="{{ route('surat.batal', $surat) }}" class="flex flex-wrap gap-2 border-t border-gray-100 pt-4"
                      onsubmit="return confirm('Batalkan surat ini? Nomor tidak akan dipakai ulang.')">
                    @csrf
                    <input name="alasan" required class="inp flex-1" placeholder="Alasan pembatalan">
                    <button class="btn-ghost !text-red-600">Batalkan surat</button>
                </form>
            </section>
        @endif

        {{-- template: salin isi surat ini jadi surat baru --}}
        <section class="card flex flex-wrap items-center justify-between gap-3 !border-dashed !border-orange-300 !bg-orange-50/50">
            <div class="min-w-0 text-sm">
                <div class="font-bold text-gray-900">Surat serupa? Pakai ini sebagai template</div>
                <p class="mt-0.5 text-xs text-gray-500">Isi, tujuan, penandatangan, dan detail kegiatan disalin ke surat baru. Nomor dan tanggal dibuat baru, surat ini tidak berubah.</p>
            </div>
            <a href="{{ route('surat.create', ['template' => $surat->id_surat]) }}" class="btn-primary shrink-0">Buat surat baru dari ini</a>
        </section>

        <section class="card">
            <h2 class="mb-3 text-sm font-bold">Riwayat</h2>
            <ul class="space-y-2 text-xs text-gray-600">
                @foreach ($logs as $l)
                    <li><span class="font-semibold text-gray-800">{{ $l->aksi }}</span>
                        · {{ $l->user?->nama_lengkap ?? '-' }} · {{ $l->created_at->locale('id')->translatedFormat('d M Y H:i') }}
                        @if ($l->keterangan) <span class="text-gray-400">· {{ $l->keterangan }}</span> @endif
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-5 lg:mt-0">
        @php
            $sumber = $surat->path_pdf ? route('surat.pdf', $surat) : ($surat->isDraft() ? route('surat.pratinjau', $surat) : null);
        @endphp
        @if ($sumber)
            <div x-data="{ buka: false }" class="card space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold">{{ $surat->path_pdf ? 'Dokumen surat' : 'Pratinjau PDF (nomor masih calon)' }}</h2>
                    <button type="button" class="btn-ghost !py-2" @click="buka = !buka" x-text="buka ? 'Sembunyikan' : 'Tampilkan surat'"></button>
                </div>
                <p x-show="!buka" class="py-12 text-center text-sm text-gray-400">Klik "Tampilkan surat" untuk melihat isinya.</p>
                <template x-if="buka">
                    <iframe src="{{ $sumber }}" class="h-[75vh] w-full rounded-xl border border-gray-200"></iframe>
                </template>
            </div>
        @else
            <div class="card flex h-64 items-center justify-center text-center text-sm text-gray-400">Tidak ada dokumen untuk ditampilkan.</div>
        @endif
    </div>
</div>
@endsection