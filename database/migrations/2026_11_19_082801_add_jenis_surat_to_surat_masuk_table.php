<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jenis_surat')
                ->nullable();

            $table->foreign(
                'id_jenis_surat',
                'surat_masuk_jenis_surat_fk'
            )
                ->references('id_jenis_surat')
                ->on('jenis_surat')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->dropForeign('surat_masuk_jenis_surat_fk');
            $table->dropColumn('id_jenis_surat');
        });
    }
};