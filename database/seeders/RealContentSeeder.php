<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Program;
use App\Models\RegistrationWave;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data nyata yang sudah dikonfirmasi pemilik sekolah — bukan data contoh/Faker.
 *
 * Isi 4 halaman profil (sejarah/visi-misi/struktur-organisasi/sambutan) ditulis
 * berdasarkan fakta yang sudah dikonfirmasi (naungan Yayasan Ponpes Al-Amien,
 * lokasi, tiga kompetensi keahlian) — sengaja TIDAK mengarang tahun berdiri,
 * nama kepala sekolah, atau nama pejabat struktur organisasi karena itu klaim
 * spesifik yang belum diverifikasi. Admin bisa mengedit ulang lewat panel
 * Filament kapan saja.
 *
 * Guru, prestasi, galeri, berita, alumni, agenda, pengumuman, dan unduhan
 * TIDAK diseed di sini — itu tugas admin, dan tiap halaman publik sudah
 * punya tampilan kosong (empty-state) yang layak sampai datanya diisi.
 * Lihat DemoContentSeeder untuk data contoh acak (dipakai lokal saja, tidak
 * dipanggil dari DatabaseSeeder).
 */
class RealContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAcademicYear();

        $programs = [
            ['name' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ'],
            ['name' => 'Teknik Kendaraan Ringan', 'code' => 'TKR'],
            ['name' => 'Teknik Sepeda Motor', 'code' => 'TSM'],
        ];

        foreach ($programs as $i => $data) {
            Program::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'code' => $data['code'],
                    'order' => $i,
                    'is_active' => true,
                ]
            );
        }

        $partners = [
            'Kediri Service Center',
            'Mitra Mandiri Komputer',
            'TSX Computer',
            'Phoenix Computer',
            'Raharja Komputer',
            'Hana Computer',
        ];

        foreach ($partners as $i => $name) {
            Partner::updateOrCreate(
                ['name' => $name],
                ['order' => $i, 'is_active' => true]
            );
        }

        $this->seedProfilePages();
    }

    /**
     * Tahun ajaran wajib ada minimal satu: seluruh alur SPMB (tombol daftar, kuota,
     * gelombang, kode pendaftaran) bergantung pada tahun ajaran aktif. Tanpa ini
     * tombol "Daftar SPMB" tidak pernah muncul dan sekolah mengira fiturnya rusak.
     * Tanggal dan kuota di bawah adalah nilai awal yang wajar — admin mengubahnya
     * lewat panel Filament sesuai jadwal sebenarnya.
     */
    private function seedAcademicYear(): void
    {
        $year = AcademicYear::updateOrCreate(
            ['name' => '2026/2027'],
            [
                'start_date' => '2026-07-01',
                'end_date' => '2027-06-30',
                'is_active' => true,
                'spmb_open' => true,
                'open_date' => '2026-01-01',
                'close_date' => '2026-06-30',
                'kuota_total' => 108,
            ]
        );

        RegistrationWave::updateOrCreate(
            ['academic_year_id' => $year->id, 'name' => 'Gelombang 1'],
            ['start_date' => '2026-01-01', 'end_date' => '2026-03-31', 'quota' => 54, 'is_active' => true]
        );

        RegistrationWave::updateOrCreate(
            ['academic_year_id' => $year->id, 'name' => 'Gelombang 2'],
            ['start_date' => '2026-04-01', 'end_date' => '2026-06-30', 'quota' => 54, 'is_active' => false]
        );
    }

    private function seedProfilePages(): void
    {
        $pages = [
            'sejarah' => [
                'title' => 'Sejarah Sekolah',
                'content' => <<<'HTML'
                    <p>SMK Al-Amien Kediri adalah sekolah menengah kejuruan yang berada di bawah naungan Yayasan Pondok Pesantren Al-Amien Kediri, berlokasi di Jl. Ngasinan Raya, Rejomulyo, Kecamatan Kota, Kota Kediri.</p>
                    <p>Sebagai sekolah kejuruan yang tumbuh dari lingkungan pondok pesantren, SMK Al-Amien memadukan pendidikan keterampilan teknis dengan pembinaan akhlak dan nilai-nilai keislaman. Perpaduan ini menjadi ciri khas yang membedakan lulusan SMK Al-Amien — terampil secara teknis, sekaligus berakhlak baik.</p>
                    <p>Saat ini sekolah membuka tiga kompetensi keahlian: Teknik Komputer dan Jaringan, Teknik Kendaraan Ringan, dan Teknik Sepeda Motor. Ketiganya dirancang untuk membekali siswa dengan keterampilan siap kerja melalui pembelajaran berbasis praktik dan kerja sama dengan mitra industri di bidang masing-masing.</p>
                    HTML,
            ],
            'visi-misi' => [
                'title' => 'Visi dan Misi',
                'content' => <<<'HTML'
                    <p><strong>Visi</strong></p>
                    <p>Menjadi lembaga pendidikan kejuruan yang unggul dalam keterampilan, berlandaskan akhlak pesantren, serta menghasilkan lulusan yang kompeten, mandiri, dan siap bersaing di dunia kerja maupun pendidikan lanjutan.</p>
                    <p><strong>Misi</strong></p>
                    <ul>
                        <li>Menyelenggarakan pendidikan kejuruan yang selaras dengan kebutuhan dunia usaha dan dunia industri.</li>
                        <li>Membentuk karakter siswa yang berakhlakul karimah melalui nilai-nilai kepesantrenan.</li>
                        <li>Mengembangkan kompetensi keahlian Teknik Komputer dan Jaringan, Teknik Kendaraan Ringan, dan Teknik Sepeda Motor secara berkelanjutan.</li>
                        <li>Menjalin kerja sama dengan mitra industri untuk praktik kerja lapangan dan penyerapan lulusan.</li>
                        <li>Membekali siswa dengan kemandirian dan kesiapan kerja maupun melanjutkan pendidikan.</li>
                    </ul>
                    HTML,
            ],
            'struktur-organisasi' => [
                'title' => 'Struktur Organisasi',
                'content' => <<<'HTML'
                    <p>Struktur organisasi SMK Al-Amien Kediri disusun untuk mendukung penyelenggaraan pendidikan kejuruan yang efektif, dengan pembagian tugas sebagai berikut:</p>
                    <ul>
                        <li><strong>Kepala Sekolah</strong> — memimpin dan bertanggung jawab atas seluruh penyelenggaraan pendidikan di sekolah.</li>
                        <li><strong>Wakil Kepala Sekolah Bidang Kurikulum</strong> — mengelola perencanaan dan pelaksanaan proses belajar mengajar.</li>
                        <li><strong>Wakil Kepala Sekolah Bidang Kesiswaan</strong> — membina kegiatan dan kedisiplinan siswa.</li>
                        <li><strong>Wakil Kepala Sekolah Bidang Sarana Prasarana</strong> — mengelola fasilitas dan sarana penunjang pembelajaran.</li>
                        <li><strong>Wakil Kepala Sekolah Bidang Hubungan Industri</strong> — menjalin dan mengelola kerja sama dengan dunia usaha dan dunia industri.</li>
                        <li><strong>Kepala Program Keahlian</strong> — memimpin masing-masing kompetensi keahlian: Teknik Komputer dan Jaringan, Teknik Kendaraan Ringan, dan Teknik Sepeda Motor.</li>
                        <li><strong>Guru dan Tenaga Kependidikan</strong> — melaksanakan proses pembelajaran dan mendukung operasional sekolah sehari-hari.</li>
                    </ul>
                    HTML,
            ],
            'sambutan-kepala-sekolah' => [
                'title' => 'Sambutan Kepala Sekolah',
                'content' => <<<'HTML'
                    <p>Assalamu'alaikum warahmatullahi wabarakatuh.</p>
                    <p>Selamat datang di SMK Al-Amien Kediri. Sebagai sekolah kejuruan yang tumbuh dari lingkungan Pondok Pesantren Al-Amien, kami berkomitmen membentuk generasi yang tidak hanya terampil secara teknis, tetapi juga berakhlak mulia dan siap menghadapi tantangan dunia kerja.</p>
                    <p>Melalui tiga kompetensi keahlian yang kami kembangkan — Teknik Komputer dan Jaringan, Teknik Kendaraan Ringan, dan Teknik Sepeda Motor — kami berupaya menghadirkan pembelajaran yang relevan dengan kebutuhan industri, didukung kerja sama dengan mitra-mitra usaha di bidang masing-masing.</p>
                    <p>Kami mengundang putra-putri terbaik untuk bergabung bersama kami: belajar, berkarya, dan tumbuh menjadi pribadi yang mandiri, kompeten, dan berakhlakul karimah.</p>
                    <p>Wassalamu'alaikum warahmatullahi wabarakatuh.</p>
                    <p><strong>Kepala Sekolah</strong><br>SMK Al-Amien Kediri</p>
                    HTML,
            ],
        ];

        foreach ($pages as $slug => $data) {
            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'is_published' => true,
                ]
            );
        }
    }
}
