<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ucfirst($this->faker->sentence(6, false)),
            'type' => $this->faker->randomElement(['informasi', 'pengumuman', 'hasil_seleksi', 'jadwal']),
            'content' => '<p>'.$this->faker->paragraph(6).'</p>',
            'file' => null,
            'is_published' => true,
            'is_pinned' => $this->faker->boolean(20),
            'published_at' => $this->faker->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
