<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu baris = satu perubahan status pendaftar. Dibuat otomatis oleh
 * App\Observers\RegistrantObserver, tidak pernah lewat form admin secara langsung.
 */
class RegistrantStatusLog extends Model
{
    /** Hanya created_at — baris log tidak pernah diubah setelah tercatat. */
    public $timestamps = false;

    protected $fillable = ['registrant_id', 'user_id', 'dari', 'ke', 'catatan', 'created_at'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function registrant(): BelongsTo
    {
        return $this->belongsTo(Registrant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
