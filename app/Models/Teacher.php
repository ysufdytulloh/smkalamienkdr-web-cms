<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name', 'nip', 'position', 'subject', 'photo', 'order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
