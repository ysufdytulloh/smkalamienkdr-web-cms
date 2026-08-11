<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Bengkel Otomotif', 'Laboratorium Komputer', 'Laboratorium Bahasa',
                'Ruang Praktik Tata Busana', 'Perpustakaan', 'Masjid Sekolah', 'Lapangan Olahraga',
            ]),
            'description' => $this->faker->sentence(16),
            'image' => null,
            'order' => $this->faker->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
