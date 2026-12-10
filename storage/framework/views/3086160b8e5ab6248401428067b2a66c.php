<?php $__env->startSection('title', 'Arsip Surat'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $namaBulan = fn ($m) => \Carbon\Carbon::create(2000, $m, 1)->locale('id')->translatedFormat('F');
    $periode = ($bulan || $tahun) ? trim(($bulan ? $namaBulan($bulan) : '') . ' ' . ($tahun ?: '')) : 'Semua periode';
?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight">Arsip Surat</h1>
        <p class="mt-1 text-sm text-gray-500">Daftar surat keluar dan masuk. Isi surat dibuka lewat halaman detail.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?php echo e(route('masuk.create')); ?>" class="btn-ghost">+ Catat Surat Masuk</a>
        <a href="<?php echo e(route('surat.create')); ?>" class="btn-primary">+ Buat Surat Keluar</a>
    </div>
</div>


<div class="mb-5 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="card bg-gradient-to-br from-orange-500 to-orange-600 !border-orange-500 text-white">
        <div class="text-xs font-semibold text-orange-100">Surat keluar</div>
        <div class="mt-2 text-3xl font-extrabold"><?php echo e($nKeluar); ?></div>
    </div>
    <div class="card">
        <div class="text-xs font-semibold text-gray-500">Surat masuk</div>
        <div class="mt-2 text-3xl font-extrabold"><?php echo e($nMasuk); ?></div>
    </div>
    <div class="card">
        <div class="text-xs font-semibold text-gray-500">Draft</div>
        <div class="mt-2 text-3xl font-extrabold"><?php echo e($nDraft); ?></div>
    </div>
    <div class="card">
        <div class="text-xs font-semibold text-gray-500">Periode</div>
        <div class="mt-2 text-lg font-extrabold leading-snug"><?php echo e($periode); ?></div>
    </div>
</div>


<form method="GET" action="<?php echo e(route('surat.index')); ?>" class="card mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
    <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor: 631/SMK-Kosgoro/H/X/2026 atau kata dari perihal" class="inp sm:col-span-2" title="Format: No.urut/SMK-Kosgoro/Kode/Bulan/Tahun. Kosongkan atau isi * untuk bagian yang bebas, mis. 631/*/H atau //H/X/2026">
    <select name="arah" class="inp">
        <option value="">Keluar &amp; masuk</option>
        <option value="keluar" <?php if(request('arah') === 'keluar'): echo 'selected'; endif; ?>>Surat keluar</option>
        <option value="masuk" <?php if(request('arah') === 'masuk'): echo 'selected'; endif; ?>>Surat masuk</option>
    </select>
    <select name="bulan" class="inp">
        <option value="">Semua bulan</option>
        <?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($m); ?>" <?php if($bulan === $m): echo 'selected'; endif; ?>><?php echo e($namaBulan($m)); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="tahun" class="inp">
        <option value="">Semua tahun</option>
        <?php $__currentLoopData = $tahunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($t); ?>" <?php if($tahun === $t): echo 'selected'; endif; ?>><?php echo e($t); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="jenis" class="inp">
        <option value="">Semua jenis surat</option>
        <?php $__currentLoopData = $jenisSurat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($j->id_jenis_surat); ?>" <?php if(request('jenis') == $j->id_jenis_surat): echo 'selected'; endif; ?>><?php echo e($j->nama_jenis); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="status" class="inp">
        <option value="">Semua status</option>
        <?php $__currentLoopData = ['Draft', 'Final', 'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($st); ?>" <?php if(request('status') === $st): echo 'selected'; endif; ?>><?php echo e($st); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <div class="flex gap-2 sm:col-span-2 lg:col-span-5 lg:justify-end">
        <a href="<?php echo e(route('surat.index')); ?>" class="btn-ghost">Reset</a>
        <button class="btn-primary">Terapkan</button>
    </div>
</form>


<section class="card mb-5">
    <h2 class="mb-3 text-sm font-bold">Rekap <?php echo e($ry); ?> <span class="font-normal text-gray-400">· K = keluar, M = masuk (klik untuk filter bulan)</span></h2>
    <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
        <?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('surat.index', ['tahun' => $ry, 'bulan' => $m])); ?>"
               class="rounded-xl border px-3 py-2 text-xs transition hover:border-orange-300 <?php echo e($bulan === $m ? 'border-orange-400 bg-orange-50' : 'border-gray-200'); ?>">
                <div class="font-bold text-gray-700"><?php echo e($namaBulan($m)); ?></div>
                <div class="mt-0.5 text-gray-500">K <b class="text-orange-700"><?php echo e($rk[$m] ?? 0); ?></b> · M <b class="text-gray-800"><?php echo e($rm[$m] ?? 0); ?></b></div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="card !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Nomor surat</th>
                    <th class="px-5 py-3">Perihal / tujuan</th>
                    <th class="px-5 py-3">Jenis surat</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-5 py-3 text-gray-700"><?php echo e(\Carbon\Carbon::parse($it->tanggal)->locale('id')->translatedFormat('d M Y')); ?></td>
                        <td class="whitespace-nowrap px-5 py-3">
                            <?php if($it->nomor): ?>
                                <span class="font-semibold"><?php echo e($it->nomor); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400"><?php echo e($it->arah === 'keluar' ? 'Draft (belum bernomor)' : '-'); ?></span>
                            <?php endif; ?>
                            <span class="ml-1.5 rounded-full px-2 py-0.5 text-[10px] font-semibold <?php echo e($it->arah === 'keluar' ? 'bg-orange-50 text-orange-700' : 'bg-gray-100 text-gray-600'); ?>"><?php echo e($it->arah === 'keluar' ? 'Keluar' : 'Masuk'); ?></span>
                        </td>
                            <td class="max-w-xs px-5 py-3">
                            <div class="truncate font-semibold text-gray-900"><?php echo e($it->perihal); ?></div>
                            <div class="truncate text-xs text-gray-500"><?php echo e($it->arah === 'masuk' ? 'Dari: ' : 'Kepada: '); ?><?php echo e(\Illuminate\Support\Str::of($it->tujuan)->before("\n")->limit(60)); ?></div>
                        </td>
                        <td class="px-5 py-3 text-gray-700"><?php echo e($it->jenis_nama ?: 'Belum ditentukan'); ?></td>
                        <td class="px-5 py-3"><?php echo $__env->make('partials.badge', ['status' => $it->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="whitespace-nowrap px-5 py-3 text-right">
                            <a href="<?php echo e($it->arah === 'keluar' ? route('surat.show', $it->id) : route('masuk.show', $it->id)); ?>"
                               class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:border-orange-300 hover:text-orange-700">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                   <tr><td colspan="6" class="px-5 py-12x text-center text-gray-400">Tidak ada surat yang cocok.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="mt-4"><?php echo e($items->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\E-Surat-final\E-Surat\resources\views/arsip/index.blade.php ENDPATH**/ ?>