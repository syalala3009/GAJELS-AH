<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class FlowKelulusanStep extends Model
{
    public const JENIS_STEP = 'step';
    public const JENIS_INFORMASI = 'informasi';
    public const JENIS_ALERT = 'alert';
    public const JENIS_NOTIFIKASI = 'notifikasi';

    protected $fillable = [
        'urutan',
        'jenis',
        'judul',
        'deskripsi',
        'cta_label',
        'cta_url',
        'tanggal_mulai',
        'tanggal_berakhir',
        'tanggal_kegiatan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date',
        'tanggal_kegiatan' => 'date',
    ];

    public static function jenisOptions(): array
    {
        return [
            self::JENIS_STEP => 'Step Flow',
            self::JENIS_INFORMASI => 'Informasi',
            self::JENIS_ALERT => 'Alert',
            self::JENIS_NOTIFIKASI => 'Notifikasi',
        ];
    }

    public function scopeVisible(Builder $query, Carbon $today = null): Builder
    {
        $today ??= now();

        return $query
            ->where(function (Builder $inner) use ($today) {
                $inner->whereNull('tanggal_mulai')
                    ->orWhere('tanggal_mulai', '<=', $today);
            })
            ->where(function (Builder $inner) use ($today) {
                $inner->whereNull('tanggal_berakhir')
                    ->orWhere('tanggal_berakhir', '>=', $today);
            });
    }
}
