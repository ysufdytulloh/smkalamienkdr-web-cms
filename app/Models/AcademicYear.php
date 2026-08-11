<?php

namespace App\Models;

use App\Exceptions\TahunAjaranTerkunciException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class AcademicYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'start_date', 'end_date', 'is_active',
        'spmb_open', 'open_date', 'close_date',
        'kuota_total', 'wa_group_link', 'locked_at',
        'wajib_bayar', 'biaya_pendaftaran', 'info_rekening',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'open_date' => 'date',
        'close_date' => 'date',
        'is_active' => 'boolean',
        'spmb_open' => 'boolean',
        'locked_at' => 'datetime',
        'wajib_bayar' => 'boolean',
    ];

    /**
     * Tahun ajaran terkunci berarti seluruh pendaftarnya hanya-baca — lihat penjagaan
     * di Registrant::booted() dan RegistrantDocument::booted().
     */
    public function terkunci(): bool
    {
        return $this->locked_at !== null;
    }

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
            // Dibungkus transaksi supaya "tahun ini aktif" dan "tahun lain nonaktif"
            // tidak pernah terlihat setengah jalan oleh permintaan lain yang membaca
            // is_active bersamaan.
            DB::transaction(function () use ($model) {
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
        });

        // registrants.academic_year_id memakai cascadeOnDelete tingkat database.
        // Tanpa penjagaan ini, menghapus tahun yang terkunci akan memusnahkan
        // seluruh pendaftarnya lewat cascade — tidak lewat event Eloquent, jadi
        // soft delete pada Registrant sama sekali tidak melindungi dari jalur ini.
        static::deleting(function (AcademicYear $model) {
            if ($model->terkunci()) {
                throw new TahunAjaranTerkunciException($model);
            }
        });
    }
}
