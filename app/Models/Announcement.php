<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'type', 'content', 'file',
        'is_published', 'is_pinned', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_pinned' => 'boolean',
        'published_at' => 'datetime',
    ];

    public static function typeOptions(): array
    {
        return [
            'informasi' => 'Informasi Umum',
            'pengumuman' => 'Pengumuman',
            'hasil_seleksi' => 'Hasil Seleksi',
            'jadwal' => 'Jadwal Kegiatan',
        ];
    }
}
