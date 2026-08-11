<?php

namespace Tests\Feature;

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
use App\Models\Slider;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        AcademicYear::factory()->create();
        $program = Program::factory()->create(['slug' => 'teknik-kendaraan-ringan']);
        $category = PostCategory::factory()->create();
        Post::factory()->create(['post_category_id' => $category->id, 'slug' => 'contoh-berita']);
        Page::factory()->create(['slug' => 'sejarah']);
        Teacher::factory()->create();
        Facility::factory()->create();
        Extracurricular::factory()->create();
        Achievement::factory()->create();
        // program_id eksplisit — AlumniFactory pakai Program::factory() default yang
        // memilih nama acak dari pool 6 nama tetap; kalau kebetulan sama dengan program
        // di atas, slug bentrok (unique constraint) karena keduanya auto-slug dari nama.
        Alumni::factory()->create(['program_id' => $program->id]);
        Agenda::factory()->create();
        Announcement::factory()->create();
        Download::factory()->create();
        Gallery::factory()->create();
        Partner::factory()->create();
        Slider::factory()->create();
    }

    /** @return array<string, array{0: string}> */
    public static function pageUrls(): array
    {
        return [
            'beranda' => ['/'],
            'profil' => ['/profil/sejarah'],
            'program index' => ['/program'],
            'program show' => ['/program/teknik-kendaraan-ringan'],
            'berita index' => ['/berita'],
            'berita show' => ['/berita/contoh-berita'],
            'galeri' => ['/galeri'],
            'kontak' => ['/kontak'],
            'guru' => ['/guru'],
            'fasilitas' => ['/fasilitas'],
            'ekstrakurikuler' => ['/ekstrakurikuler'],
            'prestasi' => ['/prestasi'],
            'alumni' => ['/alumni'],
            'agenda' => ['/agenda'],
            'pengumuman' => ['/pengumuman'],
            'unduhan' => ['/unduhan'],
            'spmb index' => ['/spmb'],
            'spmb daftar' => ['/spmb/daftar'],
            'spmb cek' => ['/spmb/cek'],
            'kebijakan privasi' => ['/kebijakan-privasi'],
        ];
    }

    /** @dataProvider pageUrls */
    public function test_page_returns_200(string $url): void
    {
        $this->get($url)->assertStatus(200);
    }
}
