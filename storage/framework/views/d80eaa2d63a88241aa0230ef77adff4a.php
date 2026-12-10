<?php $__env->startSection('title', 'Bantuan'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="mb-6 text-2xl font-extrabold tracking-tight">Bantuan</h1>
<section class="card max-w-3xl space-y-6 text-sm leading-relaxed text-gray-700">

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Alur membuat surat keluar</h2>
        <ol class="list-decimal space-y-1 pl-5">
            <li>Buka <b>Buat Surat Keluar</b>, pilih kode klasifikasi, isi perihal, tujuan, dan isi surat.</li>
            <li>Aktifkan <b>Detail kegiatan</b> kalau suratnya undangan: pilih tanggal dan jam dari kalender. Jam selesai boleh kosong (tertulis "s.d selesai").</li>
            <li><b>Simpan Draft</b> selama masih diperiksa. Draft belum memakai nomor surat.</li>
            <li>Klik <b>Simpan &amp; Finalisasi</b>. Sistem mengunci nomor, menempelkan TTD &amp; stempel penandatangan otomatis, dan membuat PDF.</li>
        </ol>
        <p class="mt-2">Semua surat dianggap sudah disetujui Kepala Sekolah, jadi tidak ada langkah persetujuan di sistem.</p>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Membuka dan memfinalisasi draft</h2>
        <p>Di halaman <b>Buat Surat Keluar</b> ada panel <b>Draft tersimpan</b>. Klik <b>Buka &amp; edit</b> untuk melanjutkan, atau <b>Finalisasi</b> kalau sudah siap. Draft juga bisa dibuka dari Arsip Surat.</p>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Surat serupa? Pakai template</h2>
        <p>Buka <b>Arsip Surat</b>, pilih surat lama, lalu klik <b>Buat surat baru dari ini</b>. Isi, tujuan, penandatangan, dan detail kegiatan disalin ke surat baru; nomor dan tanggal dibuat baru dan surat lama tidak berubah.</p>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Mencari surat</h2>
        <p>Kolom cari memakai format nomor surat: <span class="font-mono text-xs">No.urut/SMK-Kosgoro/Kode/Bulan/Tahun</span>. Bagian yang tidak ingin dibatasi dikosongkan atau diisi <span class="font-mono">*</span>.</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li><span class="font-mono text-xs">631/SMK-Kosgoro/H/X/2026</span> : satu nomor tertentu</li>
            <li><span class="font-mono text-xs">*/*/H/X/2026</span> atau <span class="font-mono text-xs">//H/X/2026</span> : semua surat kode H bulan Oktober 2026</li>
            <li><span class="font-mono text-xs">631//H</span> : nomor urut 631 dengan kode H</li>
            <li>Bulan boleh angka (<span class="font-mono text-xs">10</span> = X). Teks tanpa tanda "/" mencari di perihal, tujuan, dan nomor.</li>
        </ul>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Tabel dan daftar di isi surat</h2>
        <ul class="list-disc space-y-1 pl-5">
            <li>Tombol <b>• List</b> dan <b>1. List</b> membuat poin dan nomor. <b>Tab</b> menjorokkan butir, <b>Shift+Tab</b> mengembalikan.</li>
            <li>Klik di dalam tabel untuk memunculkan pengaturan tabel. Lebar kolom bisa digeser dengan mouse di garis antarkolom atau diketik (px). Tinggi baris diketik (px). <b>Reset ukuran</b> mengembalikan ke otomatis.</li>
            <li>Lebar kertas surat 561 px; angka merah berarti tabel lebih lebar dari kertas.</li>
        </ul>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Skala pratinjau</h2>
        <p>Geser slider atau klik − / + di atas lembar pratinjau. <b>Pas lebar</b> menyesuaikan dengan lebar panel sekali saja. Skala tersimpan di browser dan tidak ikut berubah saat zoom browser diubah (zoom browser tetap membesarkan seluruh halaman, tapi angka skalanya tetap).</p>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Kop surat di Pengaturan Sistem</h2>
        <p>Ada dua bagian, dan keduanya memang berbeda fungsi:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li><b>Gambar kop surat</b> adalah kop yang benar-benar dicetak di PDF. Gambar utuh (logo, nama yayasan, nama sekolah, alamat, akreditasi) dipasang apa adanya di bagian atas surat, jadi hasilnya sama dengan kop di surat asli sekolah. Kop yang sekarang sudah terpasang. Upload ulang hanya kalau kop sekolah berubah (ganti alamat, akreditasi, logo).</li>
            <li><b>Teks kop</b> (nama yayasan, alamat, telepon, dst.) hanya cadangan. Dipakai kalau gambar kop dihapus, supaya surat tetap punya kop yang dirakit sistem. Kalau gambar kop ada, teks ini tidak dicetak.</li>
            <li><b>Nomor urut awal</b> hanya dipakai sekali, saat belum ada satu pun surat bernomor. Isi dengan nomor surat berikutnya yang ingin dipakai.</li>
        </ul>
    </div>

    <div>
        <h2 class="mb-2 font-bold text-gray-900">Surat salah setelah final?</h2>
        <p>Surat final tidak bisa diedit. Batalkan lewat halaman detail (nomornya tidak dipakai ulang), lalu buat surat baru. Pakai fitur template supaya isinya tidak diketik ulang.</p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\E-Surat-final\E-Surat\resources\views/bantuan.blade.php ENDPATH**/ ?>