<?php $__env->startSection('title', 'Edit Penandatangan'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="mb-6 text-2xl font-extrabold tracking-tight">Edit Penandatangan</h1>
<form method="POST" action="<?php echo e(route('pegawai.update', $p)); ?>" enctype="multipart/form-data" class="card max-w-3xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('pegawai._form', ['p' => $p], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mt-5 flex gap-3">
        <button class="btn-primary">Simpan</button>
        <a href="<?php echo e(route('pegawai.index')); ?>" class="btn-ghost">Batal</a>
    </div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/pegawai/edit.blade.php ENDPATH**/ ?>