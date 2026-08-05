<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrantDocument extends Model
{
    protected $fillable = ['registrant_id', 'type', 'file_path', 'original_name'];

    public function registrant(): BelongsTo
    {
        return $this->belongsTo(Registrant::class);
    }
}
