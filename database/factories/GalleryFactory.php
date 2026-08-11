<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement([
                'Praktik Bengkel Otomotif', 'Kegiatan Pramuka', 'Upacara Bendera',
                'Lomba Keterampilan Siswa', 'Kunjungan Industri', 'Wisuda Kelulusan',
            ]),
            'image' => 'images/placeholders/frame.svg',
            'description' => $this->faker->sentence(10),
            'category' => $this->faker->randomElement(['Akademik', 'Kegiatan', 'Prestasi', 'Fasilitas']),
            'order' => $this->faker->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
