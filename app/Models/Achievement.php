<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title', 'student_name', 'level', 'year', 'description', 'image', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
