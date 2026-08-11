<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->randomElement([
            'Teknik Kendaraan Ringan', 'Teknik Komputer dan Jaringan',
            'Rekayasa Perangkat Lunak', 'Akuntansi dan Keuangan Lembaga',
            'Tata Busana', 'Agribisnis Tanaman Pangan dan Hortikultura',
        ]);

        return [
            'name' => $name,
            'code' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 3)),
            'quota' => $this->faker->numberBetween(36, 72),
            'order' => $this->faker->numberBetween(0, 10),
            'is_active' => true,
            'cover_image' => null,
            'short_desc' => $this->faker->sentence(14),
            'description' => "<p>{$this->faker->paragraph(6)}</p><p>{$this->faker->paragraph(4)}</p>",
            'prospek_kerja' => "<ul><li>{$this->faker->jobTitle()}</li><li>{$this->faker->jobTitle()}</li><li>{$this->faker->jobTitle()}</li><li>Wirausaha mandiri</li></ul>",
        ];
    }
}
