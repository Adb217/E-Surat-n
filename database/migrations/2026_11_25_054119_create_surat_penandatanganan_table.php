<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_penandatangan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_surat');
            $table->unsignedBigInteger('id_pegawai');
            $table->unsignedTinyInteger('urutan');

            $table->primary(['id_surat', 'id_pegawai']);
            $table->foreign('id_surat')->references('id_surat')->on('surat_keluar')->cascadeOnDelete();
            $table->foreign('id_pegawai')->references('id_pegawai')->on('pegawai');
        });

        // surat lama: penandatangan tunggal jadi urutan 1
        DB::statement('INSERT INTO surat_penandatangan (id_surat, id_pegawai, urutan)
                       SELECT id_surat, id_penandatangan, 1 FROM surat_keluar WHERE id_penandatangan IS NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_penandatangan');
    }
};