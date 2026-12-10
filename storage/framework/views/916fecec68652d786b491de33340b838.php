<?php
    $cls = match ($status) {
        'Final'                => 'bg-green-50 text-green-700 ring-green-200',
        'Dibatalkan'           => 'bg-red-50 text-red-600 ring-red-200',
        default                => 'bg-gray-100 text-gray-600 ring-gray-200',
    };
?>
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 <?php echo e($cls); ?>"><?php echo e($status); ?></span>
<?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/partials/badge.blade.php ENDPATH**/ ?>