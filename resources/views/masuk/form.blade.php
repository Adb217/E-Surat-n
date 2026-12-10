@extends('layouts.app')

@section('title', $m->exists ? 'Edit Surat Masuk' : 'Catat Surat Masuk')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-extrabold tracking-tight">
        {{ $m->exists ? 'Edit Surat Masuk' : 'Catat Surat Masuk' }}
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Catat identitas, jenis, klasifikasi, dan berkas surat yang diterima sekolah.
    </p>
</div>

<form
    method="POST"
    enctype="multipart/form-data"
    class="card max-w-3xl space-y-5"
    action="{{ $m->exists ? route('masuk.update', $m) : route('masuk.store') }}"
>
    @csrf

    @if ($m->exists)
        @method('PUT')
    @endif

    {{-- TANGGAL --}}
    <section class="space-y-4">

        <h2 class="text-sm font-bold">
            Informasi Penerimaan
        </h2>

        <div class="grid gap-4 sm:grid-cols-2">

            <div>
                <label class="lbl">Tanggal diterima *</label>

                <input
                    type="date"
                    name="tgl_diterima"
                    class="inp"
                    value="{{ old('tgl_diterima', $m->tgl_diterima?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                    required
                >
            </div>

            <div>
                <label class="lbl">Tanggal pada surat</label>

                <input
                    type="date"
                    name="tgl_surat"
                    class="inp"
                    value="{{ old('tgl_surat', $m->tgl_surat?->format('Y-m-d')) }}"
                >
            </div>

        </div>

        <div>
            <label class="lbl">Nomor surat asal</label>

            <input
                name="nomor_surat_asal"
                class="inp"
                value="{{ old('nomor_surat_asal', $m->nomor_surat_asal) }}"
                placeholder="Contoh: 421/123/DISDIK/2026"
            >
        </div>

    </section>

    <div class="border-t border-gray-100"></div>

    {{-- IDENTITAS --}}
    <section class="space-y-4">

        <h2 class="text-sm font-bold">
            Identitas Surat
        </h2>

        <div>
            <label class="lbl">Pengirim *</label>

            <input
                name="pengirim"
                class="inp"
                value="{{ old('pengirim', $m->pengirim) }}"
                placeholder="Dinas Pendidikan, Komite Sekolah, Orang Tua, dan sebagainya"
                required
            >
        </div>

        <div>
            <label class="lbl">Perihal *</label>

            <input
                name="perihal"
                class="inp"
                value="{{ old('perihal', $m->perihal) }}"
                required
            >
        </div>

        <div>
            <label class="lbl">Jenis surat *</label>

            <select
                name="id_jenis_surat"
                class="inp"
                required
            >
                <option value="">Pilih jenis surat</option>

                @foreach ($jenisSurat as $j)
                    <option
                        value="{{ $j->id_jenis_surat }}"
                        @selected(
                            old('id_jenis_surat', $m->id_jenis_surat)
                            == $j->id_jenis_surat
                        )
                    >
                        {{ $j->nama_jenis }}
                    </option>
                @endforeach

            </select>

            <p class="mt-1 text-[11px] text-gray-400">
                Pilih kategori berdasarkan isi dan tujuan surat yang diterima.
            </p>
        </div>

        <div>
            <label class="lbl">Klasifikasi arsip</label>

            <select
                name="id_klasifikasi"
                class="inp"
            >
                <option value="">
                    Belum ditentukan
                </option>

                @foreach ($klasifikasi as $k)
                    <option
                        value="{{ $k->id_klasifikasi }}"
                        @selected(
                            old('id_klasifikasi', $m->id_klasifikasi)
                            == $k->id_klasifikasi
                        )
                    >
                        {{ $k->kode_indeks }} - {{ $k->keterangan }}
                    </option>
                @endforeach

            </select>

            <p class="mt-1 text-[11px] text-gray-400">
                Klasifikasi arsip berbeda dari jenis surat. Kode dapat ditentukan berdasarkan pedoman kearsipan sekolah.
            </p>
        </div>

    </section>

    <div class="border-t border-gray-100"></div>

    {{-- BERKAS --}}
    <section class="space-y-4">

        <h2 class="text-sm font-bold">
            Dokumen Pendukung
        </h2>

        <div>
            <label class="lbl">
                Berkas scan surat
            </label>

            <input
                type="file"
                name="berkas"
                accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                class="inp !py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:font-semibold file:text-orange-700"
            >

            <p class="mt-1 text-[11px] text-gray-400">
                PDF, gambar, atau Word. Maksimal 10 MB.
                @if ($m->file_scan)
                    Mengunggah berkas baru akan menggantikan berkas lama.
                @endif
            </p>
        </div>

        @if ($m->file_scan)
            <div class="rounded-lg bg-gray-50 p-3 text-xs text-gray-600">
                Berkas saat ini:
                <span class="font-semibold">
                    {{ basename($m->file_scan) }}
                </span>
            </div>
        @endif

        <div>
            <label class="lbl">Catatan</label>

            <textarea
                name="catatan"
                rows="3"
                class="inp"
                placeholder="Catatan tambahan mengenai surat..."
            >{{ old('catatan', $m->catatan) }}</textarea>
        </div>

    </section>

    {{-- ACTION --}}
    <div class="flex flex-wrap gap-3 border-t border-gray-100 pt-4">

        <button class="btn-primary">
            {{ $m->exists ? 'Simpan Perubahan' : 'Simpan Surat Masuk' }}
        </button>

        <a
            href="{{ $m->exists ? route('masuk.show', $m) : route('surat.index') }}"
            class="btn-ghost"
        >
            Batal
        </a>

    </div>

</form>

@endsection