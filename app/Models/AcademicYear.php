<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    protected $fillable = [
        'name', 'start_date', 'end_date', 'is_active',
        'spmb_open', 'open_date', 'close_date',
        'kuota_total', 'wa_group_link',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'open_date'  => 'date',
        'close_date' => 'date',
        'is_active'  => 'boolean',
        'spmb_open'  => 'boolean',
    ];

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class);
    }

    public function registrationWaves(): HasMany
    {
        return $this->hasMany(RegistrationWave::class);
    }

    public static function active(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Model Event Hooks
     */
    protected static function booted(): void
    {
        static::saving(function (AcademicYear $model) {
            // 1. Jika tahun ajaran ini diaktifkan, nonaktifkan tahun ajaran yang lain
            if ($model->is_active) {
                static::where('id', '!=', $model->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            // 2. 🌟 JIKA SPMB BARU DIBUKA, TUTUP STATUS SPMB PADA TAHUN AJARAN SEBELUMNYA 🌟
            if ($model->spmb_open) {
                static::where('id', '!=', $model->id)
                    ->where('spmb_open', true)
                    ->update(['spmb_open' => false]);
            }
        });
    }
}
