<?php

namespace Tests\Feature;

use App\Filament\Resources\AcademicYearResource\Pages\ListAcademicYears;
use App\Filament\Resources\RegistrantResource\Pages\ListRegistrants;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Batch 2 — bagian tampilan dari kunci tahun. Penjagaan sesungguhnya ada di lapisan
 * model (lihat KunciTahunAjaranTest); test ini memastikan panel tidak menawarkan
 * tombol yang toh akan ditolak, dan aksi kunci/buka-kunci benar-benar mengubah data.
 */
class KunciTahunFilamentTest extends TestCase
{
    use RefreshDatabase;

    public function test_aksi_ubah_dan_hapus_tersembunyi_untuk_pendaftar_tahun_terkunci(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => Program::factory()->create()->id,
        ]);

        Livewire::test(ListRegistrants::class)
            ->assertTableActionHidden('edit', $registrant)
            ->assertTableActionHidden('delete', $registrant)
            ->assertTableActionVisible('view', $registrant);
    }

    public function test_aksi_ubah_dan_hapus_tampil_untuk_pendaftar_tahun_terbuka(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create();
        $registrant = Registrant::factory()->create([
            'academic_year_id' => $tahun->id,
            'program_id' => Program::factory()->create()->id,
        ]);

        Livewire::test(ListRegistrants::class)
            ->assertTableActionVisible('edit', $registrant)
            ->assertTableActionVisible('delete', $registrant);
    }

    public function test_aksi_kunci_mengunci_tahun_dan_aksi_buka_kunci_membukanya(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create();

        Livewire::test(ListAcademicYears::class)
            ->assertTableActionVisible('kunci', $tahun)
            ->assertTableActionHidden('bukaKunci', $tahun)
            ->callTableAction('kunci', $tahun);

        $tahun = $tahun->fresh();
        $this->assertNotNull($tahun->locked_at);

        Livewire::test(ListAcademicYears::class)
            ->assertTableActionHidden('kunci', $tahun)
            ->assertTableActionVisible('bukaKunci', $tahun)
            ->callTableAction('bukaKunci', $tahun);

        $this->assertNull($tahun->fresh()->locked_at);
    }

    public function test_aksi_hapus_tahun_ajaran_tersembunyi_saat_terkunci(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tahun = AcademicYear::factory()->create(['locked_at' => now()]);

        Livewire::test(ListAcademicYears::class)
            ->assertTableActionHidden('delete', $tahun);
    }
}
