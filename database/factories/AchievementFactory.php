<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AchievementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement([
                'Juara 1 LKS Teknik Kendaraan Ringan', 'Juara 2 LKS Desain Grafis',
                'Juara 1 Lomba Robotik', 'Juara 3 Pencak Silat', 'Juara 1 Debat Bahasa Inggris',
            ]),
            'student_name' => $this->faker->name(),
            'level' => $this->faker->randomElement(['sekolah', 'kabupaten', 'provinsi', 'nasional', 'internasional']),
            'year' => $this->faker->numberBetween(2021, 2026),
            'description' => $this->faker->sentence(16),
            'image' => null,
            'is_active' => true,
        ];
    }
}
