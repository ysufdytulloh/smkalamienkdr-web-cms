<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'content', 'meta_title',
        'meta_description', 'og_image', 'is_published',
    ];

    protected $casts = ['is_published' => 'boolean'];

    protected static function booted(): void
    {
        static::saving(function (Page $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    /**
     * Daftar halaman profil untuk navigasi — dipakai menu Profil di navbar sekaligus
     * daftar samping di halaman profil, supaya keduanya tidak bisa saling menyimpang.
     *
     * Isinya murni dari tabel pages: begitu admin menambah atau menyembunyikan halaman
     * lewat CMS, navigasinya ikut berubah tanpa menyentuh kode.
     *
     * @return array<int, array{title: string, slug: string}>
     */
    public static function profilNav(): array
    {
        return static::query()
            ->where('is_published', true)
            ->orderBy('id')
            ->get(['title', 'slug'])
            ->map(fn (Page $page) => ['title' => $page->title, 'slug' => $page->slug])
            ->all();
    }
}
