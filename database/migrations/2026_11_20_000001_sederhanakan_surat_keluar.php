<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuang sisa alur persetujuan Kepsek, QR/verifikasi, dan hash dokumen,
 * serta mengganti detail kegiatan menjadi tanggal + jam sungguhan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            if (Schema::hasColumn('surat_keluar', 'acc_dikonfirmasi_oleh')) {
                $table->dropForeign(['acc_dikonfirmasi_oleh']);
            }
            if (Schema::hasColumn('surat_keluar', 'kode_verifikasi')) {
                $table->dropUnique(['kode_verifikasi']);
            }
        });

        $buang = array_filter([
            'acc_kepsek', 'catatan_acc', 'tgl_acc', 'acc_dikonfirmasi_oleh',
            'kode_verifikasi', 'hash_dokumen', 'tgl_diajukan', 'catatan_revisi',
        ], fn ($k) => Schema::hasColumn('surat_keluar', $k));

        if ($buang) {
            Schema::table('surat_keluar', fn (Blueprint $t) => $t->dropColumn($buang));
        }

        if (Schema::hasColumn('pengguna', 'id_pegawai')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropForeign(['id_pegawai']);
                $table->dropColumn('id_pegawai');
            });
        }

        Schema::table('detail_kegiatan', function (Blueprint $table) {
            $table->date('tgl_kegiatan')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable(); // kosong = "s.d selesai"
        });
        Schema::table('detail_kegiatan', fn (Blueprint $t) => $t->dropColumn(['hari_tgl_kegiatan', 'waktu_kegiatan']));
    }

    public function down(): void
    {
        // tidak bisa dikembalikan: data lama dibuang
    }
};
