<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PartnerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'logo' => null,
            'website' => $this->faker->url(),
            'order' => $this->faker->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
