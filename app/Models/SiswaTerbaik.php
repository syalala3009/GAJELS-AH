<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiswaTerbaik extends Model
{
    protected $table = 'siswa_terbaik';

    protected $fillable = [
        'peserta_id',
        'foto',
        'tahun',
        'gelombang',
        'keterangan',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }
}
