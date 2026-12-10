<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';
    protected $primaryKey = 'id_surat';
    protected $guarded = [];

    protected $casts = [
        'tgl_surat'  => 'date',
    ];

    
    public function klasifikasi()
    {
        return $this->belongsTo(KlasifikasiSurat::class, 'id_klasifikasi', 'id_klasifikasi');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'id_pembuat', 'id_user');
    }

    public function penandatangan()
    {
        return $this->belongsTo(Pegawai::class, 'id_penandatangan', 'id_pegawai');
    }

        /** Semua penandatangan, berurutan (kiri-kanan, atas-bawah). */
    public function penandatanganList()
    {
        return $this->belongsToMany(Pegawai::class, 'surat_penandatangan', 'id_surat', 'id_pegawai', 'id_surat', 'id_pegawai')
            ->withPivot('urutan')->orderBy('surat_penandatangan.urutan');
    }

    /** Daftar penandatangan; surat lama tanpa data pivot memakai penandatangan tunggalnya. */
    public function getDaftarPenandatanganAttribute()
    {
        $list = $this->penandatanganList;

        return $list->isNotEmpty() ? $list : collect([$this->penandatangan])->filter()->values();
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'id_jenis_surat', 'id_jenis_surat');
    }

    public function detail()
    {
        return $this->hasOne(DetailKegiatan::class, 'id_surat', 'id_surat');
    }

    public const DRAFT = 'Draft';
    public const FINAL = 'Final';
    public const BATAL = 'Dibatalkan';

    public function isFinal(): bool
    {
        return $this->status_surat === self::FINAL;
    }

    public function isDraft(): bool
    {
        return $this->status_surat === self::DRAFT;
    }
    public function getNomorTampilAttribute(): string
    {
        return $this->nomor_lengkap ?? 'Draft (belum bernomor)';
    }
}