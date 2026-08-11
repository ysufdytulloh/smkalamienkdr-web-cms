<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AgendaFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->randomElement([
            'Masa Pengenalan Lingkungan Sekolah', 'Uji Kompetensi Keahlian',
            'Kunjungan Industri', 'Praktik Kerja Lapangan', 'Peringatan Hari Kemerdekaan',
            'Job Fair Alumni', 'Lomba Keterampilan Siswa Tingkat Kabupaten',
        ]);

        return [
            'title' => $title,
            // slug diberi sufiks acak eksplisit, bukan mengandalkan Faker unique()
            // (tracker unique()-nya global per nama metode, bisa bentrok antar factory lain)
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'description' => $this->faker->sentence(18),
            'start_date' => $this->faker->dateTimeBetween('-1 month', '+3 months'),
            'end_date' => null,
            'location' => $this->faker->randomElement(['Aula Sekolah', 'Lapangan Utama', 'Ruang Praktik', null]),
            'image' => null,
            'is_active' => true,
        ];
    }
}
