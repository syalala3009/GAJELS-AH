<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $table = 'surat';

    protected $fillable = [
        'gelombang',
        'tahun',
        'nomor_surat',
        'tanggal_surat',
        'daerah',
        'header_surat',
        'footer_surat',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];
}
