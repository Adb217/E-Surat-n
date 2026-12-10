<?php $__env->startSection('title', $surat->exists ? 'Edit Draft Surat' : 'Buat Surat Keluar'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $d   = $surat->detail;
    $old = session()->hasOldInput();
    $cfg = [
        'nomorMap'    => $nomorMap,
        'klasifikasi' => $klasifikasi->map(fn ($k) => ['id' => $k->id_klasifikasi, 'kode' => $k->kode_indeks])->values(),
        'pegawai'     => $pegawai->map(fn ($p) => [
            'id' => $p->id_pegawai, 'nama' => $p->nama_lengkap, 'jabatan' => $p->jabatan,
            'ttd' => $p->file_ttd_stempel ? route('pegawai.ttd', $p) : null, // privat, hanya bisa dibuka setelah login
        ])->values(),
        'kop' => $kop,
        'f' => [
            'id_jenis_surat'    => (string) old('id_jenis_surat', $surat->id_jenis_surat ?? ''),
            'id_klasifikasi'    => (int) old('id_klasifikasi', $surat->id_klasifikasi ?? $klasifikasi->first()?->id_klasifikasi),
                       'penandatangan'     => array_map('strval', old('penandatangan', $surat->daftarPenandatangan->pluck('id_pegawai')->all() ?: [$pegawai->first()?->id_pegawai])),
            'tgl_surat'         => old('tgl_surat', $surat->tgl_surat?->format('Y-m-d') ?? now()->format('Y-m-d')),
            'perihal'           => old('perihal', $surat->perihal ?? ''),
            'lampiran'          => old('lampiran', $surat->lampiran ?? '-'),
            'tujuan_surat'      => old('tujuan_surat', $surat->tujuan_surat ?? ''),
            'paragraf_pembuka'  => \App\Support\Html::bersih(old('paragraf_pembuka', $surat->paragraf_pembuka ?? 'Dengan hormat,')),
            'ada_kegiatan'      => $old ? old('ada_kegiatan') !== null : $d !== null,
            'tgl_kegiatan'      => old('tgl_kegiatan', $d?->tgl_kegiatan?->format('Y-m-d') ?? ''),
            'jam_mulai'         => old('jam_mulai', $d ? substr($d->jam_mulai, 0, 5) : ''),
            'jam_selesai'       => old('jam_selesai', $d && $d->jam_selesai ? substr($d->jam_selesai, 0, 5) : ''),
            'tempat_kegiatan'   => old('tempat_kegiatan', $d->tempat_kegiatan ?? ''),
            'paragraf_penutup'  => \App\Support\Html::bersih(old('paragraf_penutup', $surat->paragraf_penutup ?? 'Demikian surat ini kami sampaikan. Atas perhatiannya kami ucapkan terima kasih.')),
        ],
    ];
?>

<?php if($drafts->isNotEmpty()): ?>
    <details class="card mb-5 !p-0" <?php if(!$surat->exists): ?> open <?php endif; ?>>
        <summary class="flex cursor-pointer items-center justify-between px-5 py-3 text-sm font-bold">
            <span>Draft tersimpan <span class="ml-1 rounded-full bg-orange-100 px-2 py-0.5 text-xs text-orange-700"><?php echo e($drafts->count()); ?></span></span>
            <span class="text-xs font-semibold text-gray-400">buka / finalisasi dari sini</span>
        </summary>
        <div class="divide-y divide-gray-100 border-t border-gray-100">
            <?php $__currentLoopData = $drafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                    <div class="min-w-0">
                        <div class="truncate text-sm font-semibold"><?php echo e($dr->perihal); ?></div>
                        <div class="truncate text-xs text-gray-500"><?php echo e($dr->tgl_surat->locale('id')->translatedFormat('d M Y')); ?> · <?php echo e($dr->klasifikasi->kode_indeks); ?> · <?php echo e(\Illuminate\Support\Str::limit($dr->tujuan_surat, 45)); ?></div>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <a href="<?php echo e(route('surat.edit', $dr)); ?>" class="btn-ghost !px-3 !py-1.5 !text-xs">Buka &amp; edit</a>
                        <form method="POST" action="<?php echo e(route('surat.finalisasi', $dr)); ?>" onsubmit="return confirm('Finalisasi &quot;<?php echo e(addslashes($dr->perihal)); ?>&quot;? Nomor dikunci dan surat tidak bisa diedit lagi.')">
                            <?php echo csrf_field(); ?>
                            <button class="btn-primary !px-3 !py-1.5 !text-xs">Finalisasi</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </details>
<?php endif; ?>

<form method="POST" action="<?php echo e($surat->exists ? route('surat.update', $surat) : route('surat.store')); ?>"
      x-data="suratForm(<?php echo \Illuminate\Support\Js::from($cfg)->toHtml() ?>)"
      @rich-change="f[$event.detail.name] = $event.detail.html">
    <?php echo csrf_field(); ?>
    <?php if($surat->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight"><?php echo e($surat->exists ? 'Edit Draft Surat' : (!empty($template) ? 'Buat Surat dari Template' : 'Buat Surat Keluar')); ?></h1>
            <p class="mt-1 text-sm text-gray-500">Isi form di kiri, lembar surat langsung ter-update di kanan.</p>
        </div>
        <?php echo $__env->make('partials.badge', ['status' => 'Draft'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <?php if(!empty($template)): ?>
        <div class="mb-4 rounded-xl border border-orange-300 bg-orange-50 p-4 text-sm text-orange-900">
            <div class="font-bold">Dibuat dari template: <?php echo e($template->nomor_lengkap ?? 'draft'); ?> · <?php echo e($template->perihal); ?></div>
            <p class="mt-1 text-xs">Isi sudah disalin. Cek tanggal, tujuan, dan detail kegiatan, lalu simpan. Nomor baru dibuat saat finalisasi.</p>
        </div>
    <?php endif; ?>

    <div class="mb-4 grid grid-cols-2 rounded-xl bg-gray-100 p-1 text-sm font-semibold lg:hidden">
        <button type="button" @click="tab = 'form'" class="rounded-lg py-2" :class="tab === 'form' ? 'bg-white text-orange-700 shadow-sm' : 'text-gray-500'">Form</button>
        <button type="button" @click="tab = 'preview'" class="rounded-lg py-2" :class="tab === 'preview' ? 'bg-white text-orange-700 shadow-sm' : 'text-gray-500'">Pratinjau</button>
    </div>

    <div class="gap-6 lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">

        
        <div class="space-y-5" :class="{ 'hidden lg:block': tab === 'preview' }">

            <section class="card">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-bold">Formula Penomoran Otomatis</h2>
                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gray-500">Terkunci sistem</span>
                </div>
                <div class="flex flex-wrap items-center gap-1.5 rounded-xl bg-gray-50 p-3 text-sm">
                    <span class="rounded-lg border border-orange-300 bg-orange-50 px-2.5 py-1 font-bold text-orange-700" x-text="nomorUrut"></span>
                    <span class="text-gray-400">/</span>
                    <span class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 font-semibold text-gray-600">SMK-Kosgoro</span>
                    <span class="text-gray-400">/</span>
                    <span class="rounded-lg border border-orange-300 bg-orange-50 px-2.5 py-1 font-bold text-orange-700" x-text="klas.kode"></span>
                    <span class="text-gray-400">/</span>
                    <span class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 font-semibold text-gray-600" x-text="romawi"></span>
                    <span class="text-gray-400">/</span>
                    <span class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 font-semibold text-gray-600" x-text="tahun"></span>
                </div>
                <p class="mt-3 text-xs text-gray-500">
                    Nomor: <span class="font-mono font-semibold text-gray-800" x-text="nomor"></span>.
                    Nomor urut baru dikunci saat Kepala Sekolah menyetujui, jadi draft tidak memakan nomor.
                </p>
            </section>

            <section class="card space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold">Metadata Header Surat</h2>
                    <span class="text-xs text-gray-400">Langkah 1 dari 3</span>
                </div>
                <div>
                    <label class="lbl">Jenis surat *</label>
                    <select name="id_jenis_surat" class="inp" x-model="f.id_jenis_surat" required>
                        <option value="">Pilih jenis surat</option>
                        <?php $__currentLoopData = $jenisSurat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($j->id_jenis_surat); ?>"><?php echo e($j->nama_jenis); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Klasifikasi surat (kode di nomor) *</label>
                    <select name="id_klasifikasi" class="inp" x-model="f.id_klasifikasi">
                        <?php $__currentLoopData = $klasifikasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k->id_klasifikasi); ?>"><?php echo e($k->kode_indeks); ?> - <?php echo e($k->keterangan); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="lbl">Tanggal surat *</label>
                        <input type="date" name="tgl_surat" class="inp" x-model="f.tgl_surat">
                        <p class="mt-1 text-[11px] text-gray-400">Otomatis romawi: <span x-text="romawi"></span> | Tahun: <span x-text="tahun"></span></p>
                    </div>
                    <div>
                        <label class="lbl">Nomor urut surat</label>
                        <input type="text" class="inp bg-gray-50 font-mono font-semibold text-orange-700" :value="nomorUrut" readonly>
                    </div>
                </div>
                <div>
                    <label class="lbl">Perihal *</label>
                    <input type="text" name="perihal" class="inp" x-model="f.perihal">
                </div>
                <div>
                    <label class="lbl">Lampiran</label>
                    <input type="text" name="lampiran" class="inp sm:max-w-xs" x-model="f.lampiran" placeholder="-">
                </div>
                <div>
                    <label class="lbl">Tujuan surat (Yth.) *</label>
                    <textarea name="tujuan_surat" rows="3" class="inp" x-model="f.tujuan_surat" placeholder="Bapak/Ibu Orangtua / Wali&#10;Peserta Didik Kelas 11"></textarea>
                </div>
            </section>

            <section class="card space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold">Isi &amp; Uraian Surat</h2>
                    <span class="text-xs text-gray-400">Langkah 2 dari 3</span>
                </div>

                <div>
                    <label class="lbl">Paragraf pembuka</label>
                    <?php echo $__env->make('partials.rich-editor', ['name' => 'paragraf_pembuka', 'value' => $cfg['f']['paragraf_pembuka']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <label class="flex cursor-pointer items-center justify-between">
                        <span class="text-sm font-semibold">Detail kegiatan (khusus undangan)</span>
                        <input type="checkbox" name="ada_kegiatan" x-model="f.ada_kegiatan" class="peer sr-only">
                        <span class="relative h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-orange-500 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition peer-checked:after:translate-x-5"></span>
                    </label>
                    <div x-show="f.ada_kegiatan" x-transition class="mt-4 space-y-3">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label class="lbl">Tanggal kegiatan</label>
                                <input type="date" name="tgl_kegiatan" class="inp" x-model="f.tgl_kegiatan" :required="f.ada_kegiatan">
                                <p class="mt-1 text-[11px] text-gray-400" x-text="hariTglKegiatan || 'Hari terisi otomatis'"></p>
                            </div>
                            <div>
                                <label class="lbl">Jam mulai</label>
                                <input type="time" name="jam_mulai" class="inp" x-model="f.jam_mulai" :required="f.ada_kegiatan">
                            </div>
                            <div>
                                <label class="lbl">Jam selesai</label>
                                <input type="time" name="jam_selesai" class="inp" x-model="f.jam_selesai">
                                <p class="mt-1 text-[11px] text-gray-400">Kosong = "s.d selesai"</p>
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Tempat kegiatan</label>
                            <textarea name="tempat_kegiatan" rows="2" class="inp" x-model="f.tempat_kegiatan"></textarea>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="lbl">Paragraf penutup</label>
                    <?php echo $__env->make('partials.rich-editor', ['name' => 'paragraf_penutup', 'value' => $cfg['f']['paragraf_penutup']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </section>

            <section class="card space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold">Penandatangan &amp; Finalisasi</h2>
                    <span class="text-xs text-gray-400">Langkah 3 dari 3</span>
                </div>
                <div>
                                        <label class="lbl">Penandatangan * <span class="font-normal text-gray-400">(maks. 6 orang)</span></label>
                    <template x-for="(id, i) in f.penandatangan" :key="i">
                        <div class="mb-2 flex items-center gap-2">
                            <span class="w-5 text-xs font-bold text-gray-400" x-text="i + 1"></span>
                            <select name="penandatangan[]" class="inp" x-model="f.penandatangan[i]">
                                <option value="">Pilih penandatangan</option>
                                <?php $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pegawai); ?>"><?php echo e($p->nama_lengkap); ?> - <?php echo e($p->jabatan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button type="button" class="btn-ghost !px-2.5 !py-2 !text-red-600" title="Hapus baris ini" x-show="f.penandatangan.length > 1" @click="f.penandatangan.splice(i, 1)">✕</button>
                        </div>
                    </template>
                    <button type="button" class="btn-ghost !py-1.5 !text-xs" x-show="f.penandatangan.length < 6" @click="f.penandatangan.push('')">+ Tambah penandatangan</button>
                    <p class="mt-1 text-[11px] text-gray-400">Urutan membaca: kiri ke kanan, lalu baris berikutnya. 1 orang di kanan, 2 orang kiri-kanan, jumlah ganjil: yang terakhir di tengah bawah.</p>
                    <p x-show="duplikatPenandatangan" x-cloak class="mt-1 text-xs font-semibold text-red-600">Ada penandatangan yang dipilih dua kali.</p>
                    <?php if($pegawai->isEmpty()): ?>
                        <p class="mt-1 text-xs text-red-600">Belum ada penandatangan aktif. Tambahkan dulu di menu Penandatangan.</p>
                    <?php endif; ?>
                </div>

                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-xs text-gray-600">
                    <b>Simpan Draft</b> belum memakai nomor surat. <b>Finalisasi</b> mengunci nomor, menempelkan TTD &amp; stempel penandatangan, lalu membuat PDF yang tidak bisa diedit lagi.
                </div>

                <div class="rounded-xl bg-gray-50 p-3 text-xs text-gray-500">
                    Nama file: <span class="break-all font-mono font-semibold text-gray-700" x-text="namaFile"></span>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" name="aksi" value="final" class="btn-primary" :disabled="<?php echo \Illuminate\Support\Js::from($pegawai->isEmpty())->toHtml() ?>" onclick="return confirm('Finalisasi surat ini? Nomor dikunci dan surat tidak bisa diedit lagi.')">Simpan &amp; Finalisasi</button>
                    <button type="submit" name="aksi" value="draft" class="btn-ghost">Simpan Draft</button>
                </div>
            </section>
        </div>

        
        <div class="lg:sticky lg:top-24 lg:self-start" :class="{ 'hidden lg:block': tab === 'form' }">
            <section class="card !p-4">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold">Pratinjau Lembar Surat (Letter)</h2>
                    <div class="flex items-center gap-1.5 text-xs">
                        <button type="button" class="btn-ghost !px-2.5 !py-1" title="Perkecil" @click="zoom(-5)">−</button>
                        <input type="range" min="40" max="150" step="5" x-model.number="pct" class="w-24 accent-orange-600" title="Skala pratinjau">
                        <button type="button" class="btn-ghost !px-2.5 !py-1" title="Perbesar" @click="zoom(5)">+</button>
                        <span class="w-10 text-center font-bold" x-text="pct + '%'"></span>
                        <button type="button" class="btn-ghost !px-2.5 !py-1" @click="pas()">Pas lebar</button>
                        <button type="button" class="btn-ghost !px-2.5 !py-1" @click="pct = 100">100%</button>
                    </div>
                </div>

                <div x-ref="wrap" class="relative w-full overflow-auto rounded-xl bg-gray-100 p-2 ring-1 ring-gray-200" style="max-height:80vh">
                  <div class="mx-auto" :style="{ width: (816 * scale) + 'px', height: (1056 * scale) + 'px' }">
                    
                    <div class="lembar origin-top-left overflow-hidden bg-white text-black"
                         style="width:612pt;height:792pt;padding:20.6pt 87pt 0 103.9pt;font-family:'Times New Roman',Times,serif;font-size:11.3pt;line-height:15.07pt"
                         :style="{ transform: `scale(${scale})` }">

                        <template x-if="kop.kop_url">
                            <img :src="kop.kop_url" style="display:block;width:423.7pt;height:70.6pt;margin-left:-6pt">
                        </template>
                        <template x-if="!kop.kop_url">
    <div style="position:relative;width:423.7pt;height:70.6pt;margin-left:-6pt;font-weight:700;white-space:nowrap">
        <template x-if="kop.logo_url">
            <div style="position:absolute;left:6.8pt;top:8.3pt;width:56.2pt;height:56pt;text-align:center"><img :src="kop.logo_url" alt="" style="height:56pt;display:inline-block"></div>
        </template>
        <div style="position:absolute;left:66.2pt;top:6.55pt;font-size:13.7pt;line-height:13.7pt;color:#1004fa" x-text="kop.nama_yayasan"></div>
        <div style="position:absolute;left:66.2pt;top:21.4pt;font-size:8.2pt;line-height:8.2pt;color:#e8101a" x-text="kop.nama_program"></div>
        <div style="position:absolute;left:66.2pt;top:29.65pt;font-size:17.1pt;line-height:17.1pt;color:#fb050a" x-text="kop.nama_sekolah"></div>
        <div style="position:absolute;left:66.2pt;top:48.65pt;font-size:6.8pt;line-height:6.8pt" x-text="kop.alamat"></div>
        <div style="position:absolute;left:66.2pt;top:56.5pt;font-size:6.3pt;line-height:6.3pt" x-text="'TELEPON: ' + kop.telepon + ', WEBSITE: ' + kop.website + ', E-MAIL: ' + kop.email"></div>
        <div style="position:absolute;left:327pt;top:4.35pt;width:96pt;font-size:9pt;line-height:13.4pt;white-space:normal">
            <div x-text="akreditasi"></div>
            <div>NSS: <span x-text="kop.nss"></span></div>
            <div>NPSN: <span x-text="kop.npsn"></span></div>
        </div>
        <div style="position:absolute;left:0;top:66.5pt;width:423.7pt;height:1.7pt;background:#000"></div>
    </div>
</template>
                        <div style="display:flex;margin-top:7.4pt">
                            <table style="width:296.9pt;flex:none;border-collapse:collapse">
                                <tr><td style="width:57.3pt;vertical-align:top;padding:0">Nomor</td><td style="padding:0">: <span x-text="nomor"></span></td></tr>
                                <tr><td style="vertical-align:top;padding:0">Lampiran</td><td style="padding:0">: <span x-text="f.lampiran || '-'"></span></td></tr>
                                <tr><td style="vertical-align:top;padding:0">Perihal</td><td style="padding:0">: <span x-text="f.perihal"></span></td></tr>
                            </table>
                            <div x-text="tglIndo"></div>
                        </div>

                        <div style="margin-top:15pt;font-weight:700">
                            <div>Yth.,</div>
                            <div style="white-space:pre-line" x-text="f.tujuan_surat"></div>
                            <div>di Tempat</div>
                        </div>

                        <div class="isi pembuka" style="margin-top:15pt;text-align:justify" x-html="f.paragraf_pembuka"></div>

                        <table x-show="f.ada_kegiatan" style="margin:15pt 0 15pt 23.5pt;border-collapse:collapse">
                            <tr><td style="width:82pt;vertical-align:top;padding:0">Hari/Tanggal</td><td style="padding:0">: <span x-text="hariTglKegiatan"></span></td></tr>
                            <tr><td style="vertical-align:top;padding:0">Pukul</td><td style="padding:0">: <span x-text="waktuKegiatan"></span></td></tr>
                            <tr><td style="vertical-align:top;padding:0">Tempat</td><td style="padding:0;white-space:pre-line">: <span x-text="f.tempat_kegiatan"></span></td></tr>
                        </table>

                        <div class="isi" style="text-align:justify" x-html="f.paragraf_penutup"></div>

                                                <div style="position:relative;margin-top:29.9pt" :style="{ height: tinggiTtd + 'pt' }">
                            <template x-for="(g, i) in signers" :key="i">
                                <div style="position:absolute" :style="{ left: g.x + 'pt', top: g.y + 'pt', width: g.w + 'pt' }">
                                    <img x-show="g.ttd" :src="g.ttd" alt="" style="position:absolute;left:-49.1pt;top:-16.6pt;width:165pt;height:124.8pt;z-index:1">
                                    <div style="position:relative;z-index:2;font-weight:700;height:15.07pt"><span x-text="g.jabatan"></span>,</div>
                                    <div style="height:59.9pt"></div>
                                    <div style="position:relative;z-index:2;font-weight:700" x-text="g.nama"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                  </div>
                </div>
                <p class="mt-3 text-[11px] text-gray-400">Pratinjau mengikuti ukuran dan jarak PDF final. Skala hanya mengatur besar tampilan (tidak mengubah surat) dan tidak ikut berubah saat zoom browser diubah. Surat yang panjang lanjut ke halaman berikutnya di PDF.</p>
            </section>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function suratForm(cfg) {
    const ROMAWI = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    return {
        ...cfg,
        tab: 'form',
        // skala pratinjau: diatur manual, disimpan di browser, TIDAK ikut berubah saat zoom browser
        pct: 0,
        get scale() { return this.pct / 100; },

        init() {
            let simpan = 0;
            try { simpan = Number(localStorage.getItem('esurat.skala')) || 0; } catch (e) {}
            simpan ? (this.pct = simpan) : this.pas();
            this.$watch('pct', v => {
                const n = Math.min(150, Math.max(40, Math.round(Number(v)) || 70));
                if (n !== v) { this.pct = n; return; }
                try { localStorage.setItem('esurat.skala', n); } catch (e) {}
            });
        },
        zoom(d) { this.pct = Math.min(150, Math.max(40, this.pct + d)); },
        // sekali hitung saat diklik (bukan dipantau terus-menerus)
        pas() {
            const w = this.$refs.wrap.clientWidth || 600;
            this.pct = Math.min(150, Math.max(40, Math.floor((w - 24) / 816 * 100 / 5) * 5));
        },

        // kutip lurus -> kutip keriting, seperti di kop asli: TERAKREDITASI ‘A’ “AMAT BAIK”
        get akreditasi() {
            return (this.kop.akreditasi || '').replace(/'([^']+)'/g, '‘$1’').replace(/"([^"]+)"/g, '“$1”');
        },

        get hariTglKegiatan() {
            if (!this.f.tgl_kegiatan) return '';
            const d = new Date(this.f.tgl_kegiatan + 'T00:00:00');
            if (isNaN(d)) return '';
            const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum’at', 'Sabtu'][d.getDay()];
            return hari + ', ' + new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }).format(d);
        },
        get waktuKegiatan() {
            return this.f.jam_mulai ? this.f.jam_mulai + ' s.d ' + (this.f.jam_selesai || 'selesai') : '';
        },

        get klas()   { return this.klasifikasi.find(k => k.id == this.f.id_klasifikasi) || { kode: '?' }; },
               get signers() {
            const list = this.f.penandatangan.map(id => this.pegawai.find(p => p.id == id)).filter(Boolean);
            const n = list.length;
            return list.map((p, i) => {
                const sendiri = n % 2 === 1 && i === n - 1;
                const x = n === 1 ? 226.6 : (sendiri ? 177.1 : (i % 2 === 0 ? 55.1 : 226.6));
                return { ...p, x, w: (n === 1 || i % 2 === 1) ? 190 : 165, y: Math.floor(i / 2) * 125 };
            });
        },
        get tinggiTtd() { return Math.max(1, Math.ceil(this.signers.length / 2)) * 125; },
        get duplikatPenandatangan() {
            const dipilih = this.f.penandatangan.filter(Boolean);
            return new Set(dipilih).size !== dipilih.length;
        },
        get tgl()    { return new Date(this.f.tgl_surat + 'T00:00:00'); },
        get valid()  { return !isNaN(this.tgl); },
        get romawi() { return this.valid ? ROMAWI[this.tgl.getMonth()] : '-'; },
        get tahun()  { return this.valid ? this.tgl.getFullYear() : '-'; },
        get nomorUrut() { return this.nomorMap[this.tahun] ?? 1; },
        get nomor()  { return `${this.nomorUrut}/SMK-Kosgoro/${this.klas.kode}/${this.romawi}/${this.tahun}`; },
        get tglIndo() {
            return this.valid
                ? new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }).format(this.tgl)
                : '';
        },
        get namaFile() {
            const slug = this.f.perihal.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
                .split('-').slice(0, 6).join('-');
            return this.nomor.replace(/\//g, '-') + (slug ? '_' + slug : '') + '.pdf';
        },
    };
}
</script>
<?php $__env->stopPush(); ?>    
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\E-Surat-final\E-Surat\resources\views/surat/form.blade.php ENDPATH**/ ?>