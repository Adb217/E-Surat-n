<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Penandatangan tidak lagi diwajibkan.
        DB::statement(
            'ALTER TABLE surat_keluar
             ALTER COLUMN id_penandatangan DROP NOT NULL'
        );

        Schema::table('surat_keluar', function (Blueprint $table) {
            // Waktu finalisasi oleh admin/guru.
            $table->timestamp('tgl_finalisasi')->nullable();
        });

        // Surat yang sebelumnya menunggu Kepsek dikembalikan
        // menjadi draft agar bisa diedit dan difinalisasi dengan alur baru.
        DB::table('surat_keluar')
            ->where('status_surat', 'Menunggu Persetujuan')
            ->update([
                'status_surat' => 'Draft',
                'tgl_diajukan' => null,
                'catatan_revisi' => null,
            ]);
    }

    public function down(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropColumn('tgl_finalisasi');
        });

        // id_penandatangan sengaja tetap nullable.
        // Mengembalikannya menjadi NOT NULL berisiko gagal
        // apabila sudah ada surat baru tanpa penandatangan.
    }
};