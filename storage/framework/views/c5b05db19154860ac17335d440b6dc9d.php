<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight">Halo, <?php echo e(auth()->user()->nama_lengkap); ?></h1>
        <p class="mt-1 text-sm text-gray-500">Ringkasan surat keluar tahun <?php echo e($tahun); ?>.</p>
    </div>
    <a href="<?php echo e(route('surat.create')); ?>" class="btn-primary">+ Buat Surat Baru</a>
</div>

<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <?php $__currentLoopData = [['Surat final', $final, true], ['Draft', $draft, false], ['Dibatalkan', $batal, false], ['Nomor berikutnya', $berikut, false]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lbl, $val, $utama]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card <?php echo e($utama ? 'bg-gradient-to-br from-orange-500 to-orange-600 !border-orange-500 text-white' : ''); ?>">
            <div class="text-xs font-semibold <?php echo e($utama ? 'text-orange-100' : 'text-gray-500'); ?>"><?php echo e($lbl); ?></div>
            <div class="mt-2 text-3xl font-extrabold"><?php echo e($val); ?></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<section class="card !p-0">
    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
        <h2 class="text-sm font-bold">Surat terbaru</h2>
        <a href="<?php echo e(route('surat.index')); ?>" class="text-xs font-semibold text-orange-700 hover:underline">Lihat semua</a>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('surat.show', $s)); ?>" class="flex items-center justify-between gap-3 border-b border-gray-50 px-5 py-3 last:border-0 hover:bg-gray-50">
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold"><?php echo e($s->perihal); ?></div>
                <div class="truncate font-mono text-xs text-gray-500"><?php echo e($s->nomor_tampil); ?></div>
            </div>
            <?php echo $__env->make('partials.badge', ['status' => $s->status_surat], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="px-5 py-10 text-center text-sm text-gray-400">Belum ada surat.</p>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/dashboard.blade.php ENDPATH**/ ?>