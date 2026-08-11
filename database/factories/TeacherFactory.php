<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'nip' => $this->faker->numerify('##################'),
            'position' => $this->faker->randomElement(['Guru Produktif', 'Guru Normatif', 'Guru Adaptif', 'Wali Kelas', 'Kepala Program Keahlian']),
            'subject' => $this->faker->randomElement(['Produktif TKR', 'Produktif TKJ', 'Produktif RPL', 'Matematika', 'Bahasa Indonesia', 'Pendidikan Agama Islam', 'Bahasa Inggris']),
            'photo' => null,
            'order' => $this->faker->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
