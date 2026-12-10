<?php $__env->startSection('title', 'Pengaturan Sistem'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold tracking-tight">Pengaturan Sistem</h1>
    <p class="mt-1 text-sm text-gray-500">Data kop surat dan penomoran.</p>
</div>

<form method="POST" action="<?php echo e(route('pengaturan.update')); ?>" enctype="multipart/form-data" class="space-y-5">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <section class="card space-y-4">
        <h2 class="text-sm font-bold">Kop surat</h2>
        <div>
            <label class="lbl">Gambar kop surat (dipakai di PDF)</label>
            <input type="file" name="kop_gambar" accept="image/*" class="inp !py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:font-semibold file:text-orange-700">
            <p class="mt-1 text-[11px] text-gray-400">Dipakai langsung sebagai kop di PDF. Cukup upload kalau kop sekolah berubah; kop yang sekarang sudah terpasang. Gambar kop utuh (logo + nama + alamat), rasio sekitar 6 : 1, lebar min. 1800 px. Kalau kosong, kop dirakit dari teks di bawah. Lihat menu Bantuan untuk penjelasannya.</p>
           <?php if($kop['kop_url']): ?>
                <img src="<?php echo e($kop['kop_url']); ?>" class="mt-3 w-full max-w-xl rounded-lg border border-gray-200 p-1">
                <label class="mt-2 flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                    <input type="checkbox" name="hapus_kop_gambar" value="1" class="h-4 w-4 accent-red-600">
                    Hapus gambar kop ini (surat memakai kop dari teks di bawah)
                </label>
            <?php endif; ?>
        </div>
        <p class="border-t border-gray-100 pt-3 text-xs font-semibold text-gray-500">Teks kop (cadangan bila gambar kop belum diunggah)</p>
        <div class="grid gap-4 sm:grid-cols-2">
            <?php $__currentLoopData = $keys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo e(in_array($key, ['alamat', 'nama_sekolah']) ? 'sm:col-span-2' : ''); ?>">
                    <label class="lbl"><?php echo e($label); ?></label>
                    <input name="<?php echo e($key); ?>" class="inp" value="<?php echo e(old($key, $kop[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div>
            <label class="lbl">Logo sekolah</label>
            <input type="file" name="logo" accept="image/*" class="inp !py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:font-semibold file:text-orange-700">
               <?php if($kop['logo_url']): ?>
                <img src="<?php echo e($kop['logo_url']); ?>" class="mt-3 h-20 rounded-lg border border-gray-200 p-1">
                <label class="mt-2 flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                    <input type="checkbox" name="hapus_logo" value="1" class="h-4 w-4 accent-red-600">
                    Hapus logo ini
                </label>
            <?php endif; ?>
        </div>
    </section>

    <section class="card space-y-3">
        <h2 class="text-sm font-bold">Penomoran</h2>
        <div class="max-w-xs">
            <label class="lbl">Nomor urut awal</label>
            <input type="number" min="1" name="nomor_awal" class="inp" value="<?php echo e(old('nomor_awal', $kop['nomor_awal'] ?? 1)); ?>">
        </div>
        <p class="text-xs text-gray-500">Hanya dipakai untuk surat bernomor pertama di sistem ini (misal lanjut dari nomor 571). Setiap pergantian tahun, nomor mulai lagi dari 1.</p>
    </section>

    <button class="btn-primary">Simpan pengaturan</button>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/pengaturan/edit.blade.php ENDPATH**/ ?>