<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistrationWave extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id', 'name', 'start_date', 'end_date', 'quota', 'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class, 'registration_wave_id');
    }
}
