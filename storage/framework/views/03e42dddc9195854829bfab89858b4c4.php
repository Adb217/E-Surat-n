<div class="grid gap-4 sm:grid-cols-2">

    <div>
        <label class="lbl">Nama lengkap *</label>

        <input
            name="nama_lengkap"
            class="inp"
            value="<?php echo e(old('nama_lengkap', $p->nama_lengkap ?? '')); ?>"
            required
        >
    </div>

    <div>
        <label class="lbl">Jabatan *</label>

        <input
            name="jabatan"
            class="inp"
            value="<?php echo e(old('jabatan', $p->jabatan ?? '')); ?>"
            required
        >
    </div>

    <div>
        <label class="lbl">NIP</label>

        <input
            name="nip"
            class="inp"
            value="<?php echo e(old('nip', $p->nip ?? '')); ?>"
        >
    </div>

    <div>
        <label class="lbl">
            Gambar tanda tangan &amp; cap
        </label>

        <input
            type="file"
            name="ttd"
            accept="image/png,image/jpeg,image/webp"
            class="inp !py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:font-semibold file:text-orange-700"
        >

        <p class="mt-1 text-[11px] text-gray-500">
            Gunakan PNG transparan yang berisi tanda tangan
            dan cap. Maksimal 2 MB.
        </p>
    </div>

</div>

<?php if(!empty($p?->file_ttd_stempel)): ?>

    <div class="mt-4">

        <p class="mb-2 text-xs font-semibold text-gray-600">
            Tanda tangan dan cap saat ini
        </p>

        <img
            src="<?php echo e(route('pegawai.ttd', $p)); ?>"
            alt="Tanda tangan dan cap"
            class="h-24 max-w-full rounded-lg border border-gray-200 bg-gray-50 p-2 object-contain"
        >

        <label class="mt-2 flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
            <input type="checkbox" name="hapus_ttd" value="1" class="h-4 w-4 accent-red-600">
            Hapus tanda tangan &amp; cap ini (surat tidak bisa difinalisasi sebelum diunggah lagi)
        </label>

    </div>

<?php endif; ?>

<label class="mt-4 flex items-center gap-2 text-sm text-gray-700">

    <input
        type="checkbox"
        name="aktif"
        value="1"
        class="h-4 w-4 accent-orange-600"
        <?php if(old('aktif', $p->aktif ?? true)): echo 'checked'; endif; ?>
    >

    Aktif (muncul dalam pilihan penandatangan surat)

</label>

<p class="mt-2 text-[11px] text-gray-500">
    Pegawai yang aktif dapat dipilih sebagai penandatangan
    saat membuat surat keluar. File tanda tangan dan cap
    akan digunakan pada preview serta PDF final.
</p><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/pegawai/_form.blade.php ENDPATH**/ ?>