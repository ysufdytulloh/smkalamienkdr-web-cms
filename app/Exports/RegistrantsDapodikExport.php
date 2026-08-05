<?php

namespace App\Exports;

use App\Models\Registrant;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RegistrantsDapodikExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(private ?int $academicYearId = null) {}

    public function query()
    {
        return Registrant::with(['program', 'academicYear'])
            ->when($this->academicYearId, fn ($q) => $q->where('academic_year_id', $this->academicYearId))
            ->orderBy('nama_lengkap');
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Pendaftaran', 'Nama Lengkap', 'Tempat Lahir', 'Tanggal Lahir',
            'Jenis Kelamin', 'NIK Siswa', 'No. KK', 'Alamat Siswa', 'Anak Ke-',
            'No. Akta Lahir', 'Asal Sekolah', 'Tahun Lulus', 'NISN',
            'No. HP Siswa', 'Email', 'Prestasi', 'Jurusan',
            'Nama Ibu', 'NIK Ibu', 'Pendidikan Ibu', 'Pekerjaan Ibu',
            'Nama Ayah', 'NIK Ayah', 'Pendidikan Ayah', 'Pekerjaan Ayah',
            'No. HP Ortu', 'Penghasilan Ortu', 'Alamat Ortu',
            'Status', 'Nilai Seleksi', 'Peringkat', 'Tanggal Daftar',
        ];
    }

    public function map($r): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $r->registration_code,
            $r->nama_lengkap,
            $r->tempat_lahir,
            $r->tanggal_lahir?->format('d-m-Y'),
            $r->jenis_kelamin === 'L' ? 'LAKI-LAKI' : 'PEREMPUAN',
            $r->nik,
            $r->no_kk,
            $r->alamat,
            $r->anak_ke,
            $r->no_akta,
            $r->asal_sekolah,
            $r->tahun_lulus,
            $r->nisn,
            $r->no_hp,
            $r->email,
            $r->prestasi,
            $r->program?->code,
            $r->nama_ibu,
            $r->nik_ibu,
            $r->pendidikan_ibu,
            $r->pekerjaan_ibu,
            $r->nama_ayah,
            $r->nik_ayah,
            $r->pendidikan_ayah,
            $r->pekerjaan_ayah,
            $r->no_hp_ortu,
            $r->penghasilan_ortu,
            $r->alamat_ortu,
            Registrant::statusOptions()[$r->status] ?? $r->status,
            $r->nilai_seleksi,
            $r->peringkat,
            $r->submitted_at?->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF2563EB'],
                ],
            ],
        ];
    }
}
