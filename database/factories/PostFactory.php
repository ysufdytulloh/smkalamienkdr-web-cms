<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = ucfirst($this->faker->sentence(6, false));
        $publishedAt = $this->faker->dateTimeBetween('-6 months', 'now');

        return [
            // post_category_id sengaja tidak di-set di sini — seeder yang memakai
            // factory ini selalu menugaskan kategori nyata setelah baris dibuat.
            'title' => rtrim($title, '.'),
            'excerpt' => $this->faker->sentence(20),
            'content' => collect(range(1, 4))->map(fn () => '<p>'.$this->faker->paragraph(8).'</p>')->implode(''),
            'thumbnail' => null,
            'author' => $this->faker->name(),
            'is_published' => true,
            'published_at' => $publishedAt,
            'views' => $this->faker->numberBetween(12, 980),
        ];
    }
}
