<?php $__env->startSection('title', 'Detail Surat Masuk'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex flex-wrap items-start justify-between gap-3">

    <div class="min-w-0">

        <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">
            <?php echo e($masuk->perihal); ?>

        </h1>

        <p class="mt-1 text-xs text-gray-500">
            Kode arsip:
            <span class="font-mono font-semibold text-gray-800">
                <?php echo e($masuk->kode_unik); ?>

            </span>
        </p>

    </div>

    <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">
        Surat Masuk
    </span>

</div>

<div class="max-w-3xl space-y-5">

    
    <section class="card space-y-4">

        <h2 class="text-sm font-bold">
            Informasi Surat
        </h2>

        <dl class="grid grid-cols-[130px_1fr] gap-x-3 gap-y-3 text-sm">

            <dt class="text-gray-500">Tanggal diterima</dt>
            <dd>
                <?php echo e($masuk->tgl_diterima?->locale('id')->translatedFormat('d F Y') ?? '-'); ?>

            </dd>

            <dt class="text-gray-500">Tanggal surat</dt>
            <dd>
                <?php echo e($masuk->tgl_surat?->locale('id')->translatedFormat('d F Y') ?? '-'); ?>

            </dd>

            <dt class="text-gray-500">Nomor asal</dt>
            <dd><?php echo e($masuk->nomor_surat_asal ?: '-'); ?></dd>

            <dt class="text-gray-500">Pengirim</dt>
            <dd><?php echo e($masuk->pengirim); ?></dd>

            <dt class="text-gray-500">Perihal</dt>
            <dd><?php echo e($masuk->perihal); ?></dd>

            <dt class="text-gray-500">Jenis surat</dt>
            <dd class="font-semibold">
                <?php echo e($masuk->jenisSurat?->nama_jenis ?? 'Belum ditentukan'); ?>

            </dd>

            <dt class="text-gray-500">Klasifikasi arsip</dt>
            <dd>
                <?php if($masuk->klasifikasi): ?>
                    <?php echo e($masuk->klasifikasi->kode_indeks); ?>

                    -
                    <?php echo e($masuk->klasifikasi->keterangan); ?>

                <?php else: ?>
                    Belum ditentukan
                <?php endif; ?>
            </dd>

            <dt class="text-gray-500">Dicatat oleh</dt>
            <dd>
                <?php echo e($masuk->pencatat?->nama_lengkap ?? '-'); ?>

            </dd>

            <?php if($masuk->catatan): ?>

                <dt class="text-gray-500">Catatan</dt>

                <dd class="whitespace-pre-line">
                    <?php echo e($masuk->catatan); ?>

                </dd>

            <?php endif; ?>

        </dl>

    </section>

    
    <section class="card flex flex-wrap items-center gap-3">

        <?php if($masuk->file_scan): ?>

            <a
                href="<?php echo e(route('masuk.berkas', $masuk)); ?>"
                target="_blank"
                class="btn-primary"
            >
                Buka Berkas
            </a>

            <a
                href="<?php echo e(route('masuk.berkas', [$masuk, 'unduh' => 1])); ?>"
                class="btn-ghost"
            >
                Unduh Berkas
            </a>

        <?php else: ?>

            <span class="text-sm text-gray-400">
                Tidak ada berkas scan.
            </span>

        <?php endif; ?>

        <a
            href="<?php echo e(route('masuk.edit', $masuk)); ?>"
            class="btn-ghost"
        >
            Edit
        </a>

        <form
            method="POST"
            action="<?php echo e(route('masuk.destroy', $masuk)); ?>"
            onsubmit="return confirm('Hapus surat masuk ini?')"
        >
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>

            <button class="btn-ghost !text-red-600">
                Hapus
            </button>
        </form>

    </section>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/masuk/show.blade.php ENDPATH**/ ?>