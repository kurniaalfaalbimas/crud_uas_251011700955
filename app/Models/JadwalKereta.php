<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKereta extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'gambar',
        'nama_kereta',
        'stasiun_awal',
        'stasiun_tujuan',
        'waktu_keberangkatan',
        'waktu_kedatangan',
    ];
}
