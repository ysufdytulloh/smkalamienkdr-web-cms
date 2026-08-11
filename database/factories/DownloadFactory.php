<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DownloadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement([
                'Formulir Pendaftaran SPMB', 'Brosur Sekolah', 'Kalender Akademik',
                'Silabus Kurikulum Merdeka', 'Panduan Praktik Kerja Lapangan',
            ]),
            'description' => $this->faker->sentence(14),
            'file' => 'downloads/contoh-dokumen.pdf',
            'category' => $this->faker->randomElement(['SPMB', 'Akademik', 'Umum']),
            'download_count' => $this->faker->numberBetween(0, 500),
            'is_active' => true,
        ];
    }
}
