<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Halaman-halaman ini harus tetap 200 dan menampilkan empty-state, bukan error 500,
// ketika admin belum mengisi konten apa pun.
class EmptyStatePagesTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: string}> */
    public static function pageUrls(): array
    {
        return [
            'beranda' => ['/'],
            'program index' => ['/program'],
            'berita index' => ['/berita'],
            'galeri' => ['/galeri'],
            'guru' => ['/guru'],
            'fasilitas' => ['/fasilitas'],
            'ekstrakurikuler' => ['/ekstrakurikuler'],
            'prestasi' => ['/prestasi'],
            'alumni' => ['/alumni'],
            'agenda' => ['/agenda'],
            'pengumuman' => ['/pengumuman'],
            'unduhan' => ['/unduhan'],
            'spmb index' => ['/spmb'],
        ];
    }

    /** @dataProvider pageUrls */
    public function test_page_returns_200_without_content(string $url): void
    {
        // /spmb butuh tahun ajaran aktif supaya tidak redirect ke halaman lain.
        AcademicYear::factory()->create(['spmb_open' => false]);

        $this->get($url)->assertStatus(200);
    }
}
