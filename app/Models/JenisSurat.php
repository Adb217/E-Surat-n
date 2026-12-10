<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    protected $table = 'jenis_surat';

    protected $primaryKey = 'id_jenis_surat';

    protected $guarded = [];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function suratKeluar()
    {
        return $this->hasMany(
            SuratKeluar::class,
            'id_jenis_surat',
            'id_jenis_surat'
        );
    }
}