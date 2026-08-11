<?php

namespace Tests\Unit;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrantGenerateCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_generates_sequential_codes_without_collision(): void
    {
        $year = AcademicYear::factory()->create(['name' => '2026/2027']);
        $program = Program::factory()->create();

        $codes = [];
        for ($i = 0; $i < 5; $i++) {
            $code = Registrant::generateCode($year->id);
            $codes[] = $code;

            Registrant::factory()->create([
                'academic_year_id' => $year->id,
                'program_id' => $program->id,
                'registration_code' => $code,
            ]);
        }

        $this->assertSame([
            'SMKA-26-0001',
            'SMKA-26-0002',
            'SMKA-26-0003',
            'SMKA-26-0004',
            'SMKA-26-0005',
        ], $codes);
        $this->assertCount(5, array_unique($codes));
    }

    public function test_codes_are_scoped_per_academic_year(): void
    {
        $yearA = AcademicYear::factory()->create(['name' => '2025/2026', 'is_active' => false]);
        $yearB = AcademicYear::factory()->create(['name' => '2026/2027']);
        $program = Program::factory()->create();

        Registrant::factory()->create([
            'academic_year_id' => $yearA->id,
            'program_id' => $program->id,
            'registration_code' => Registrant::generateCode($yearA->id),
        ]);

        // Tahun ajaran berbeda mulai dari 0001 lagi, tidak melanjutkan hitungan tahun lain.
        $this->assertSame('SMKA-26-0001', Registrant::generateCode($yearB->id));
    }
}
