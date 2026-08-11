<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->unique()->randomElement([
            'Sejarah Sekolah', 'Visi dan Misi', 'Struktur Organisasi', 'Sambutan Kepala Sekolah',
        ]);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => collect(range(1, 3))->map(fn () => '<p>'.$this->faker->paragraph(10).'</p>')->implode(''),
            // Tanpa nama sekolah: seotools sudah menempelkannya sendiri lewat separator.
            'meta_title' => $title,
            'meta_description' => $this->faker->sentence(18),
            'is_published' => true,
        ];
    }
}
