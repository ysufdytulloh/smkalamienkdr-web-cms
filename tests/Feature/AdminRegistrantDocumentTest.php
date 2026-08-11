<?php

namespace Tests\Feature;

use App\Filament\Resources\RegistrantResource;
use App\Filament\Resources\RegistrantResource\Pages\EditRegistrant;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Panel admin tidak punya kolom doc_* di tabel registrants — berkas hidup di
 * registrant_documents. Test ini menjalankan halaman Edit sungguhan, bukan
 * helper-nya saja, supaya sambungan mutateFormDataBeforeFill/afterSave ikut teruji.
 */
class AdminRegistrantDocumentTest extends TestCase
{
    use RefreshDatabase;

    private function pendaftar(): Registrant
    {
        return Registrant::factory()->create([
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'program_id' => Program::factory()->create()->id,
            'nama_lengkap' => 'Budi Santoso',
        ]);
    }

    public function test_berkas_dari_formulir_publik_tampil_di_form_admin(): void
    {
        Storage::fake('spmb');
        $this->actingAs(User::factory()->admin()->create());
        $r = $this->pendaftar();

        $kk = 'spmb/2026-2027/'.$r->registration_code.'/budi-santoso-kk.pdf';
        Storage::disk('spmb')->put($kk, 'isi');
        $r->documents()->create(['type' => 'kk', 'file_path' => $kk]);

        $state = Livewire::test(EditRegistrant::class, ['record' => $r->getRouteKey()])
            ->get('data.doc_kk');

        $this->assertContains($kk, (array) $state);
    }

    public function test_unggahan_petugas_tersimpan_ke_registrant_documents(): void
    {
        Storage::fake('spmb');
        $this->actingAs(User::factory()->admin()->create());
        $r = $this->pendaftar();

        $akta = 'spmb/2026-2027/'.$r->registration_code.'/budi-santoso-akta.pdf';
        Storage::disk('spmb')->put($akta, 'isi');

        Livewire::test(EditRegistrant::class, ['record' => $r->getRouteKey()])
            ->set('data.doc_akta', [(string) Str::uuid() => $akta])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(1, $r->documents()->where('type', 'akta')->count());
        $this->assertSame($akta, $r->documents()->where('type', 'akta')->first()->file_path);
    }

    public function test_kolom_doc_tidak_ada_di_tabel_registrants(): void
    {
        // Kalau suatu saat field doc_* dipasang langsung ke model lagi, nilainya akan
        // dibuang diam-diam oleh mass assignment — persis bug yang diperbaiki di sini.
        $fillable = (new Registrant)->getFillable();

        foreach (array_keys(RegistrantResource::DOC_TYPES) as $field) {
            $this->assertNotContains($field, $fillable);
        }
    }
}
