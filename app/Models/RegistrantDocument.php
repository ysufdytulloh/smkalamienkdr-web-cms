<?php

namespace App\Models;

use App\Exceptions\TahunAjaranTerkunciException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistrantDocument extends Model
{
    use SoftDeletes;

    protected $fillable = ['registrant_id', 'type', 'file_path', 'original_name'];

    /**
     * Sama seperti Registrant::booted() — dipasang di model supaya tidak bisa
     * ditembus lewat jalur mana pun. creating ikut dijaga di sini (berbeda dari
     * Registrant) karena tidak ada tempat lain yang memeriksa saat berkas ditambahkan
     * langsung ke dokumen pendaftar yang sudah ada.
     */
    protected static function booted(): void
    {
        $jaga = function (RegistrantDocument $model) {
            $tahun = $model->registrant?->academicYear;
            if ($tahun?->terkunci()) {
                throw new TahunAjaranTerkunciException($tahun);
            }
        };

        static::creating($jaga);
        static::updating($jaga);
        static::deleting($jaga);
    }

    public function registrant(): BelongsTo
    {
        return $this->belongsTo(Registrant::class);
    }
}
