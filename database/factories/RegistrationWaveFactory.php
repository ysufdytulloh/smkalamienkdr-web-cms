<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistrationWaveFactory extends Factory
{
    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => 'Gelombang 1',
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-31',
            'quota' => 72,
            'is_active' => true,
        ];
    }
}
