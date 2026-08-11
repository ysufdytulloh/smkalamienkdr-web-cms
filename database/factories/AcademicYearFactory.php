<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
            'spmb_open' => true,
            'open_date' => '2026-01-01',
            'close_date' => '2026-06-30',
            'kuota_total' => 216,
            'wa_group_link' => 'https://chat.whatsapp.com/contoh-grup-spmb',
        ];
    }
}
