<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostCategoryFactory extends Factory
{
    public function definition(): array
    {
        // Nama sengaja tanpa Faker unique() — tracker unique()-nya global per nama
        // metode dan bisa bentrok dengan factory lain yang memanggil randomElement().
        // Keunikan slug dijamin lewat sufiks acak di bawah, bukan Faker unique().
        $name = $this->faker->randomElement([
            'Prestasi', 'Kegiatan Sekolah', 'Pengumuman', 'Kunjungan Industri', 'Ekstrakurikuler',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
        ];
    }
}
