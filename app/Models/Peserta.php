<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peserta extends Model
{
    use HasFactory;
    protected $table = 'peserta';

    protected $fillable = [
        'user_id',
        'nama',
        'no_peserta',
        'sekolah_asal',
        'jurusan',
        'pengetahuan_umum',
        'pengetahuan_komputer',
        'tes_logika',
        'tes_gambar',
        'interview',
        'kelulusan',
        'verification_token',
        'is_verified',
        'nis',
        'provinsi',
        'kota_kabupaten',
        'tempat_lahir',
        'tanggal_lahir',
        'nomor_surat',
        'gelombang',
        'tahun',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'pengetahuan_umum' => 'integer',
        'pengetahuan_komputer' => 'integer',
        'tes_logika' => 'integer',
        'tes_gambar' => 'integer',
        'is_verified' => 'boolean',
        // interview is string, no cast needed
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-generate verification token when creating new peserta
        static::creating(function ($peserta) {
            if (empty($peserta->verification_token)) {
                $peserta->verification_token = \App\Services\QrCodeService::generateToken();
            }
            if (!isset($peserta->is_verified)) {
                $peserta->is_verified = true;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function siswaTerbaik(): HasOne
    {
        return $this->hasOne(SiswaTerbaik::class);
    }
}
