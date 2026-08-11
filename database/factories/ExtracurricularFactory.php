<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ExtracurricularFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Pramuka', 'Palang Merah Remaja', 'Futsal', 'Pencak Silat', 'Hadrah Al-Banjari', 'English Club', 'Robotik',
            ]),
            'description' => $this->faker->sentence(16),
            'schedule' => $this->faker->randomElement(['Setiap Jumat, 14.00–16.00', 'Setiap Sabtu, 08.00–10.00', 'Setiap Rabu, 15.00–17.00']),
            'image' => null,
            'is_active' => true,
        ];
    }
}
