<?php $__env->startSection('title', $m->exists ? 'Edit Surat Masuk' : 'Catat Surat Masuk'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-extrabold tracking-tight">
        <?php echo e($m->exists ? 'Edit Surat Masuk' : 'Catat Surat Masuk'); ?>

    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Catat identitas, jenis, klasifikasi, dan berkas surat yang diterima sekolah.
    </p>
</div>

<form
    method="POST"
    enctype="multipart/form-data"
    class="card max-w-3xl space-y-5"
    action="<?php echo e($m->exists ? route('masuk.update', $m) : route('masuk.store')); ?>"
>
    <?php echo csrf_field(); ?>

    <?php if($m->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    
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
                    value="<?php echo e(old('tgl_diterima', $m->tgl_diterima?->format('Y-m-d') ?? now()->format('Y-m-d'))); ?>"
                    required
                >
            </div>

            <div>
                <label class="lbl">Tanggal pada surat</label>

                <input
                    type="date"
                    name="tgl_surat"
                    class="inp"
                    value="<?php echo e(old('tgl_surat', $m->tgl_surat?->format('Y-m-d'))); ?>"
                >
            </div>

        </div>

        <div>
            <label class="lbl">Nomor surat asal</label>

            <input
                name="nomor_surat_asal"
                class="inp"
                value="<?php echo e(old('nomor_surat_asal', $m->nomor_surat_asal)); ?>"
                placeholder="Contoh: 421/123/DISDIK/2026"
            >
        </div>

    </section>

    <div class="border-t border-gray-100"></div>

    
    <section class="space-y-4">

        <h2 class="text-sm font-bold">
            Identitas Surat
        </h2>

        <div>
            <label class="lbl">Pengirim *</label>

            <input
                name="pengirim"
                class="inp"
                value="<?php echo e(old('pengirim', $m->pengirim)); ?>"
                placeholder="Dinas Pendidikan, Komite Sekolah, Orang Tua, dan sebagainya"
                required
            >
        </div>

        <div>
            <label class="lbl">Perihal *</label>

            <input
                name="perihal"
                class="inp"
                value="<?php echo e(old('perihal', $m->perihal)); ?>"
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

                <?php $__currentLoopData = $jenisSurat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option
                        value="<?php echo e($j->id_jenis_surat); ?>"
                        <?php if(
                            old('id_jenis_surat', $m->id_jenis_surat)
                            == $j->id_jenis_surat
                        ): echo 'selected'; endif; ?>
                    >
                        <?php echo e($j->nama_jenis); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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

                <?php $__currentLoopData = $klasifikasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option
                        value="<?php echo e($k->id_klasifikasi); ?>"
                        <?php if(
                            old('id_klasifikasi', $m->id_klasifikasi)
                            == $k->id_klasifikasi
                        ): echo 'selected'; endif; ?>
                    >
                        <?php echo e($k->kode_indeks); ?> - <?php echo e($k->keterangan); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </select>

            <p class="mt-1 text-[11px] text-gray-400">
                Klasifikasi arsip berbeda dari jenis surat. Kode dapat ditentukan berdasarkan pedoman kearsipan sekolah.
            </p>
        </div>

    </section>

    <div class="border-t border-gray-100"></div>

    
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
                <?php if($m->file_scan): ?>
                    Mengunggah berkas baru akan menggantikan berkas lama.
                <?php endif; ?>
            </p>
        </div>

        <?php if($m->file_scan): ?>
            <div class="rounded-lg bg-gray-50 p-3 text-xs text-gray-600">
                Berkas saat ini:
                <span class="font-semibold">
                    <?php echo e(basename($m->file_scan)); ?>

                </span>
            </div>
        <?php endif; ?>

        <div>
            <label class="lbl">Catatan</label>

            <textarea
                name="catatan"
                rows="3"
                class="inp"
                placeholder="Catatan tambahan mengenai surat..."
            ><?php echo e(old('catatan', $m->catatan)); ?></textarea>
        </div>

    </section>

    
    <div class="flex flex-wrap gap-3 border-t border-gray-100 pt-4">

        <button class="btn-primary">
            <?php echo e($m->exists ? 'Simpan Perubahan' : 'Simpan Surat Masuk'); ?>

        </button>

        <a
            href="<?php echo e($m->exists ? route('masuk.show', $m) : route('surat.index')); ?>"
            class="btn-ghost"
        >
            Batal
        </a>

    </div>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/masuk/form.blade.php ENDPATH**/ ?>