<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // akun login Kepala Sekolah ditautkan ke data pegawai (penandatangan)
        Schema::table('pengguna', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pegawai')->nullable()->after('role');
            $table->foreign('id_pegawai')->references('id_pegawai')->on('pegawai')->nullOnDelete();
        });

        // status: Draft -> Menunggu Persetujuan -> Final | Dibatalkan
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->timestamp('tgl_diajukan')->nullable()->after('status_surat');
            $table->string('catatan_revisi')->nullable()->after('tgl_diajukan'); // alasan dikembalikan Kepsek
        });
    }

    public function down(): void
    {
        Schema::table('surat_keluar', fn (Blueprint $t) => $t->dropColumn(['tgl_diajukan', 'catatan_revisi']));
        Schema::table('pengguna', function (Blueprint $t) {
            $t->dropForeign(['id_pegawai']);
            $t->dropColumn('id_pegawai');
        });
    }
};
