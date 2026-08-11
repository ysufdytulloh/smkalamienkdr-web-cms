<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlumniFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'graduation_year' => (string) $this->faker->numberBetween(2018, 2025),
            'program_id' => Program::factory(),
            'current_job' => $this->faker->jobTitle(),
            'company' => $this->faker->company(),
            'testimonial' => $this->faker->sentence(20),
            'photo' => null,
            'is_featured' => $this->faker->boolean(30),
            'is_active' => true,
        ];
    }
}
