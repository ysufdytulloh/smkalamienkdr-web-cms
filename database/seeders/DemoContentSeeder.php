<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Alumni;
use App\Models\Announcement;
use App\Models\Download;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\RegistrationWave;
use App\Models\Slider;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::factory()->create();

        RegistrationWave::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Gelombang 1',
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-31',
        ]);
        RegistrationWave::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Gelombang 2',
            'start_date' => '2026-04-01',
            'end_date' => '2026-06-30',
            'is_active' => false,
        ]);

        // Enam kompetensi keahlian — nama tetap, bukan acak, supaya konsisten di seluruh situs
        $programData = [
            ['name' => 'Teknik Kendaraan Ringan', 'code' => 'TKR', 'quota' => 72],
            ['name' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ', 'quota' => 72],
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL', 'quota' => 36],
            ['name' => 'Akuntansi dan Keuangan Lembaga', 'code' => 'AKL', 'quota' => 36],
            ['name' => 'Tata Busana', 'code' => 'TBS', 'quota' => 36],
            ['name' => 'Agribisnis Tanaman Pangan dan Hortikultura', 'code' => 'ATPH', 'quota' => 36],
        ];

        $programs = collect($programData)->map(
            fn (array $data, int $i) => Program::factory()->create([
                ...$data,
                'slug' => Str::slug($data['name']),
                'order' => $i,
            ])
        );

        $categories = PostCategory::factory()->count(5)->create();
        Post::factory()->count(12)->create()->each(
            fn (Post $post) => $post->update(['post_category_id' => $categories->random()->id])
        );

        Page::factory()->create(['title' => 'Sejarah Sekolah', 'slug' => 'sejarah']);
        Page::factory()->create(['title' => 'Visi dan Misi', 'slug' => 'visi-misi']);
        Page::factory()->create(['title' => 'Struktur Organisasi', 'slug' => 'struktur-organisasi']);
        Page::factory()->create(['title' => 'Sambutan Kepala Sekolah', 'slug' => 'sambutan-kepala-sekolah']);

        Teacher::factory()->count(24)->create();
        Facility::factory()->count(7)->create();
        Extracurricular::factory()->count(7)->create();
        Achievement::factory()->count(14)->create();

        $programs->each(
            fn (Program $program) => Alumni::factory()->count(3)->create(['program_id' => $program->id])
        );

        Agenda::factory()->count(7)->create();
        Announcement::factory()->count(10)->create();
        Download::factory()->count(6)->create();
        Gallery::factory()->count(16)->create();
        Partner::factory()->count(6)->create();
        Slider::factory()->create();

        // Dibuat satu per satu, bukan lewat count()->create(): Registrant::generateCode()
        // menghitung baris yang sudah tersimpan, sedangkan count()->create() menyiapkan
        // semua definition() dulu sebelum baris pertama benar-benar tersimpan — semua
        // baris dalam satu batch akan mendapat kode yang sama dan tabrakan di database.
        $programs->each(function (Program $program) use ($academicYear) {
            $total = fake()->numberBetween(8, 22);
            for ($i = 0; $i < $total; $i++) {
                Registrant::factory()->create([
                    'academic_year_id' => $academicYear->id,
                    'program_id' => $program->id,
                ]);
            }
        });
    }
}
