<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistrantFactory extends Factory
{
    // Penghitung statis, bukan Faker::unique(): pelacak unique() Faker bersifat
    // global per nama method di semua factory, dan pernah menyebabkan kegagalan
    // overflow di proyek ini. Dengan indeks unik academic_year_id+nik/nisn yang
    // baru, tabrakan acak dari numerify() polos juga jadi mungkin terjadi —
    // penghitung ini menjaminnya tidak pernah tabrakan dalam satu proses uji.
    private static int $urutan = 0;

    public function definition(): array
    {
        $academicYear = AcademicYear::query()->first() ?? AcademicYear::factory()->create();
        $urutan = ++self::$urutan;

        return [
            'academic_year_id' => $academicYear->id,
            'program_id' => Program::factory(),
            'registration_code' => Registrant::generateCode($academicYear->id),
            'nama_lengkap' => $this->faker->name(),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-16 years', '-14 years')->format('Y-m-d'),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'nik' => sprintf('35710101%08d', $urutan),
            'no_kk' => $this->faker->numerify('################'),
            'alamat' => $this->faker->address(),
            'anak_ke' => (string) $this->faker->numberBetween(1, 4),
            'asal_sekolah' => 'SMP '.$this->faker->lastName(),
            'tahun_lulus' => '2026',
            'nisn' => sprintf('00%08d', $urutan),
            'no_hp' => '628'.$this->faker->numerify('##########'),
            'email' => $this->faker->safeEmail(),
            'nama_ibu' => $this->faker->name('female'),
            'pendidikan_ibu' => $this->faker->randomElement(['SD', 'SMP', 'SMA', 'D3', 'S1']),
            'pekerjaan_ibu' => $this->faker->jobTitle(),
            'nama_ayah' => $this->faker->name('male'),
            'pendidikan_ayah' => $this->faker->randomElement(['SD', 'SMP', 'SMA', 'D3', 'S1']),
            'pekerjaan_ayah' => $this->faker->jobTitle(),
            'no_hp_ortu' => '628'.$this->faker->numerify('##########'),
            'penghasilan_ortu' => $this->faker->randomElement(['<500rb', '500rb-1jt', '1jt-3jt', '>3jt']),
            'alamat_ortu' => $this->faker->address(),
            'status' => $this->faker->randomElement(['pending', 'verified', 'accepted']),
            'submitted_at' => now(),
        ];
    }
}
