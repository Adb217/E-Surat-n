<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">

<style>
    @page { margin: 20.6pt 87pt 30pt 103.9pt; }
    body { margin: 0; font-family: "Times New Roman", Times, serif; font-size: 11.3pt; line-height: 15.07pt; color: #000; }
    table { border-collapse: collapse; }
    td { padding: 0; vertical-align: top; }

    .isi { text-align: justify; }
    .isi p { margin: 0; text-indent: 23.5pt; }
    .isi li p { text-indent: 0; }
    .pembuka p:first-child { text-indent: 0; }          /* "Dengan hormat," tidak menjorok */
    .isi ul, .isi ol { margin: 15pt 0; padding: 0 0 0 16.3pt; }
    .isi li { margin: 0; }
    .isi li ul, .isi li ol, .isi td ul, .isi td ol, .isi th ul, .isi th ol { margin: 0; }   /* bersarang & di dalam tabel: tanpa jarak ekstra */
    .isi ul + ul, .isi ul + ol, .isi ol + ul, .isi ol + ol { margin-top: 0; }
    .isi td p, .isi th p { text-indent: 0; }                                                /* teks di sel tabel tidak menjorok */
    .isi table { border-collapse: collapse; width: 100%; margin: 7pt 0; }
    .isi th, .isi td { border: 1px solid #000; padding: 2pt 5pt; vertical-align: top; text-align: left; }
    .isi th { background: #eeeeee; font-weight: bold; }
</style>
</head>
<body>


<?php if($kopGambar): ?>
    <img src="<?php echo e($kopGambar); ?>" style="display:block;width:423.7pt;height:70.6pt;margin-left:-6pt">
<?php else: ?>
    <?php
        $akr = preg_replace(['/\'([^\']+)\'/u', '/"([^"]+)"/u'], ['‘$1’', '“$1”'], $kop['akreditasi'] ?? '');
        $baris = 'position:absolute;left:66.2pt;white-space:nowrap;font-weight:bold;';
    ?>
    <div style="position:relative;width:423.7pt;height:70.6pt;margin-left:-6pt;font-weight:bold">
        <?php if($logo): ?>
            <div style="position:absolute;left:6.8pt;top:8.3pt;width:56.2pt;height:56pt;text-align:center"><img src="<?php echo e($logo); ?>" style="height:56pt"></div>
        <?php endif; ?>
        <div style="<?php echo e($baris); ?>top:6.55pt;font-size:13.7pt;line-height:13.7pt;color:#1004fa"><?php echo e($kop['nama_yayasan'] ?? ''); ?></div>
        <div style="<?php echo e($baris); ?>top:21.4pt;font-size:8.2pt;line-height:8.2pt;color:#e8101a"><?php echo e($kop['nama_program'] ?? ''); ?></div>
        <div style="<?php echo e($baris); ?>top:29.65pt;font-size:17.1pt;line-height:17.1pt;color:#fb050a"><?php echo e($kop['nama_sekolah'] ?? ''); ?></div>
        <div style="<?php echo e($baris); ?>top:48.65pt;font-size:6.8pt;line-height:6.8pt"><?php echo e($kop['alamat'] ?? ''); ?></div>
        <div style="<?php echo e($baris); ?>top:56.5pt;font-size:6.3pt;line-height:6.3pt">TELEPON: <?php echo e($kop['telepon'] ?? ''); ?>, WEBSITE: <?php echo e($kop['website'] ?? ''); ?>, E-MAIL: <?php echo e($kop['email'] ?? ''); ?></div>
        <div style="position:absolute;left:327pt;top:4.35pt;width:96pt;font-size:9pt;line-height:13.4pt">
            <div><?php echo e($akr); ?></div>
            <div>NSS: <?php echo e($kop['nss'] ?? ''); ?></div>
            <div>NPSN: <?php echo e($kop['npsn'] ?? ''); ?></div>
        </div>
        <div style="position:absolute;left:0;top:66.5pt;width:423.7pt;height:1.7pt;background:#000"></div>
    </div>
<?php endif; ?>


<table style="margin-top:7.4pt">
    <tr>
        <td width="296.9pt">
            <table>
                <tr><td width="57.3pt">Nomor</td><td>: <?php echo e($s->nomor_lengkap); ?></td></tr>
                <tr><td>Lampiran</td><td>: <?php echo e($s->lampiran); ?></td></tr>
                <tr><td>Perihal</td><td>: <?php echo e($s->perihal); ?></td></tr>
            </table>
        </td>
        <td><?php echo e($s->tgl_surat->locale('id')->translatedFormat('j F Y')); ?></td>
    </tr>
</table>


<div style="margin-top:15pt;font-weight:bold">
    <div>Yth.,</div>
    <div><?php echo nl2br(e($s->tujuan_surat)); ?></div>
    <div>di Tempat</div>
</div>


<div class="isi pembuka" style="margin-top:15pt"><?php echo \App\Support\Html::bersih($s->paragraf_pembuka); ?></div>

<?php if($s->detail): ?>
    <table style="margin:15pt 0 15pt 23.5pt">
        <tr><td width="82pt">Hari/Tanggal</td><td>: <?php echo e($s->detail->hari_tgl_teks); ?></td></tr>
        <tr><td>Pukul</td><td>: <?php echo e($s->detail->waktu_teks); ?></td></tr>
        <tr><td>Tempat</td><td>: <?php echo nl2br(e($s->detail->tempat_kegiatan)); ?></td></tr>
    </table>
<?php endif; ?>

<div class="isi"><?php echo \App\Support\Html::bersih($s->paragraf_penutup); ?></div>


<?php $n = count($penandatangan); ?>
<div style="position:relative;margin-top:29.9pt;height:<?php echo e(max(1, (int) ceil($n / 2)) * 125); ?>pt;page-break-inside:avoid">
    <?php $__currentLoopData = $penandatangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $sendiri = $n % 2 === 1 && $i === $n - 1;
            $x = $n === 1 ? 226.6 : ($sendiri ? 177.1 : ($i % 2 === 0 ? 55.1 : 226.6));
            $w = $n === 1 || $i % 2 === 1 ? 190 : 165;   // kolom kiri sempit agar tidak menabrak kolom kanan
        ?>
        <div style="position:absolute;left:<?php echo e($x); ?>pt;top:<?php echo e(intdiv($i, 2) * 125); ?>pt;width:<?php echo e($w); ?>pt">
            <?php if($g['ttd']): ?>
                <img src="<?php echo e($g['ttd']); ?>" style="position:absolute;left:-49.1pt;top:-16.6pt;width:165pt;height:124.8pt;z-index:1">
            <?php endif; ?>
            <div style="position:relative;z-index:2;font-weight:bold;height:15.07pt"><?php echo e($g['jabatan']); ?>,</div>
            <div style="height:59.9pt"></div>
            <div style="position:relative;z-index:2;font-weight:bold"><?php echo e($g['nama']); ?></div>
            <?php if($g['nip']): ?>
                <div>NIP. <?php echo e($g['nip']); ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\E-Surat-final\E-Surat\resources\views/surat/pdf.blade.php ENDPATH**/ ?>