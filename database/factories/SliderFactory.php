<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SliderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'image' => 'images/placeholders/frame.svg',
            'title' => 'Lulus siap kerja, siap kuliah',
            'subtitle' => 'Enam kompetensi keahlian dengan kelas industri dan bimbingan sampai terserap kerja.',
            'cta_text' => 'Daftar SPMB',
            'cta_link' => '/spmb/daftar',
            'order' => 0,
            'is_active' => true,
        ];
    }
}
