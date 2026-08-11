<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SiteSettingSeeder::class,
            RealContentSeeder::class,
        ]);

        // DemoContentSeeder (data acak Faker) sengaja tidak dipanggil di sini —
        // situs publik sekarang hanya menampilkan data nyata + kosong sampai
        // diisi admin. Panggil manual kalau perlu data ramai untuk uji tampilan:
        // php artisan db:seed --class=Database\\Seeders\\DemoContentSeeder
    }
}
