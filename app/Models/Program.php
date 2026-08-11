<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'slug', 'quota', 'order',
        'is_active', 'cover_image', 'description',
        'short_desc', 'prospek_kerja',
    ];

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::saving(function (Program $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class);
    }

    /**
     * Jumlah pendaftar berstatus "accepted" di jurusan ini untuk satu tahun
     * ajaran — dulu kolom `quota` cuma angka informasi, tidak pernah
     * dibandingkan ke jumlah yang benar-benar diterima, jadi tidak ada
     * yang tahu kalau kuota sudah lewat sampai dihitung manual.
     *
     * Sengaja dibatasi per tahun ajaran (bukan total sepanjang masa) karena
     * `registrants()` mencakup semua tahun — tanpa filter ini angkanya akan
     * ikut menghitung siswa yang diterima tahun-tahun sebelumnya.
     */
    public function acceptedCount(?int $academicYearId): int
    {
        if (! $academicYearId) {
            return 0;
        }

        return $this->registrants()
            ->where('academic_year_id', $academicYearId)
            ->where('status', 'accepted')
            ->count();
    }

    public function alumni(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }
}
