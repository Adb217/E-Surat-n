<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id('id_jenis_surat');

            $table->string('nama_jenis', 150)->unique();

            $table->text('deskripsi')->nullable();

            $table->unsignedSmallInteger('urutan')->default(0);

            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });

        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jenis_surat')->nullable();

            $table->foreign(
                'id_jenis_surat',
                'surat_keluar_jenis_surat_fk'
            )
                ->references('id_jenis_surat')
                ->on('jenis_surat')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropForeign('surat_keluar_jenis_surat_fk');
            $table->dropColumn('id_jenis_surat');
        });

        Schema::dropIfExists('jenis_surat');
    }
};