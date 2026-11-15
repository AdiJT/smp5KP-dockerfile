<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSpmb extends Model
{
    protected $table = 'jadwal_spmb';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function spmb()
    {
        return $this->belongsTo(Spmb::class);
    }

    /** "25 Juni 2027", "1–12 Juni 2027", atau "28 Mei – 3 Juni 2027". */
    public function rentang(): string
    {
        $a = $this->tanggal_mulai;
        $b = $this->tanggal_selesai;

        if (! $b || $a->isSameDay($b)) {
            return $a->translatedFormat('j F Y');
        }
        if ($a->isSameMonth($b)) {
            return $a->format('j').'–'.$b->translatedFormat('j F Y');
        }

        return $a->translatedFormat('j F').' – '.$b->translatedFormat('j F Y');
    }
}
