<?php $__env->startSection('title', 'Penandatangan'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold tracking-tight">Penandatangan</h1>
    <p class="mt-1 text-sm text-gray-500">Gambar tanda tangan &amp; stempel di sini yang ditempel otomatis ke PDF final.</p>
</div>

<form method="POST" action="<?php echo e(route('pegawai.store')); ?>" enctype="multipart/form-data" class="card mb-5">
    <?php echo csrf_field(); ?>
    <h2 class="mb-4 text-sm font-bold">Tambah penandatangan</h2>
    <?php echo $__env->make('pegawai._form', ['p' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <button class="btn-primary mt-5">Simpan</button>
</form>

<section class="card !p-0 divide-y divide-gray-100">
    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex flex-wrap items-center gap-4 px-5 py-4">
            <div class="flex h-14 w-20 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                <?php if($p->file_ttd_stempel): ?>
                    <img src="<?php echo e(route('pegawai.ttd', $p)); ?>" class="max-h-full max-w-full">
                <?php else: ?>
                    <span class="text-[10px] text-gray-400">belum ada</span>
                <?php endif; ?>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-sm font-bold"><?php echo e($p->nama_lengkap); ?></div>
                <div class="text-xs text-gray-500"><?php echo e($p->jabatan); ?> <?php if($p->nip): ?> · NIP <?php echo e($p->nip); ?> <?php endif; ?></div>
            </div>
            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold <?php echo e($p->aktif ? 'bg-orange-50 text-orange-700' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e($p->aktif ? 'Aktif' : 'Nonaktif'); ?></span>
            <a href="<?php echo e(route('pegawai.edit', $p)); ?>" class="text-xs font-semibold text-orange-700 hover:underline">Edit</a>
            <form method="POST" action="<?php echo e(route('pegawai.destroy', $p)); ?>" onsubmit="return confirm('Hapus penandatangan ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
            </form>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="px-5 py-10 text-center text-sm text-gray-400">Belum ada penandatangan.</p>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/pegawai/index.blade.php ENDPATH**/ ?>