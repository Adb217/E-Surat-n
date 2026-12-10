<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKegiatan extends Model
{
    protected $table = 'detail_kegiatan';
    protected $primaryKey = 'id_detail';
    protected $guarded = [];

    protected $casts = ['tgl_kegiatan' => 'date'];

    private const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum’at', 'Sabtu'];

    /** "Jum’at, 04 September 2026" */
    public function getHariTglTeksAttribute(): string
    {
        $t = $this->tgl_kegiatan;
        if (!$t) {
            return ''; // data lama (teks bebas) belum punya tanggal
        }

        return self::HARI[$t->dayOfWeek] . ', ' . $t->locale('id')->translatedFormat('d F Y');
    }

    /** "13:00 s.d selesai" atau "08:00 s.d 12:00" */
    public function getWaktuTeksAttribute(): string
    {
        if (!$this->jam_mulai) {
            return '';
        }
        $akhir = $this->jam_selesai ? substr($this->jam_selesai, 0, 5) : 'selesai';

        return substr($this->jam_mulai, 0, 5) . ' s.d ' . $akhir;
    }
}
