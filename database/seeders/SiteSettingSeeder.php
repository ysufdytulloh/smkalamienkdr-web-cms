<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        // Cuma fakta yang sudah dikonfirmasi. Angka performa (siswa aktif, persen
        // terserap kerja) sengaja tidak diisi — belum ada datanya, dan menampilkan
        // angka karangan di halaman publik itu bohong. Kartu statistik terkait
        // otomatis sembunyi kalau key ini kosong (lihat HomeController + home.blade.php).
        $settings = [
            'school_name' => 'SMK Al-Amien Kediri',
            'school_tagline' => 'Lulus siap kerja, siap kuliah',
            'address' => 'Jl. Ngasinan Raya, Rejomulyo, Kec. Kota, Kota Kediri, Jawa Timur 64129',
            'phone' => '(0354) 7418131',
            'email' => 'smkalamien.kdr@gmail.com',
            'instagram_url' => 'https://www.instagram.com/smkalamienkediri/',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }
}
