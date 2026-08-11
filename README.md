# SMK Al-Amien Kediri — Situs Sekolah & SPMB

Situs publik dan sistem penerimaan siswa baru (SPMB) untuk SMK Al-Amien Kediri,
di bawah naungan Yayasan Pondok Pesantren Al-Amien. Dibangun dengan Laravel 10
dan panel admin Filament 3.

## Yang ada di dalamnya

**Situs publik** — beranda, profil sekolah, jurusan, berita & kegiatan, galeri,
guru, fasilitas, ekstrakurikuler, prestasi, alumni, agenda, pengumuman, unduhan,
dan kontak. Seluruh konten dikelola dari panel admin — tidak ada data statis
yang ditulis di kode.

**SPMB (Penerimaan Siswa Baru)** — formulir pendaftaran daring multi-langkah,
unggah berkas (KK, akta, KTP orang tua, pas foto, SKL), kartu peserta dengan QR
code, cek status pendaftaran, dan pengelolaan pendaftar dari panel admin.

**Panel admin (Filament)** — kelola seluruh konten situs, kelola tahun
ajaran & gelombang pendaftaran, verifikasi pendaftar, cetak dokumen (daftar
hadir, pengumuman kelulusan, kartu peserta massal, formulir per siswa),
laporan & ekspor data (format Dapodik), serta cadangan data SPMB per tahun
ajaran.

## Kesiapan sistem SPMB untuk dipakai bertahun-tahun

Sistem ini dirancang untuk dipakai berulang setiap tahun ajaran dengan data
siswa yang berbeda-beda. Sudah diterapkan:

- Data pendaftar terpisah per tahun ajaran; tahun yang sudah selesai dikunci
  jadi hanya-baca
- Dokumen pendaftar (KK, akta, KTP) disimpan di penyimpanan privat, tidak bisa
  diakses lewat tautan langsung
- Panel admin dikunci per akun (`is_admin`); tidak ada halaman registrasi
- Rem anti-bot pada formulir publik (pembatas laju + honeypot)
- Cadangan data SPMB per tahun ajaran, dengan perintah pemulihan
- Jejak audit setiap perubahan status pendaftar
- Hapus data bersifat lunak (soft delete), bisa dipulihkan

Rancangan lengkap dan alasan tiap keputusan ada di
[`docs/superpowers/specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md`](docs/superpowers/specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md).

## Tumpukan teknologi

- PHP 8.1+, Laravel 10
- Filament 3 (panel admin)
- Tailwind CSS 3 + Alpine.js (tampilan publik)
- Vite (build aset)
- barryvdh/laravel-dompdf + simplesoftwareio/simple-qrcode (cetak PDF & QR)
- maatwebsite/excel (ekspor data)
- artesaos/seotools + spatie/laravel-sitemap (SEO & sitemap)

## Menjalankan di lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Untuk pengembangan tampilan dengan hot-reload, jalankan `npm run dev` di
terminal terpisah.

### Membuat akun panel admin

Tidak ada halaman registrasi — akun admin dibuat lewat perintah:

```bash
php artisan spmb:admin admin@sekolah.test --nama="Nama Anda"
```

Tanpa `--sandi`, perintah ini membangkitkan sandi acak dan mencetaknya sekali
di layar.

## Perintah artisan khusus proyek ini

| Perintah | Kegunaan |
| --- | --- |
| `spmb:admin {email}` | Membuat atau memulihkan akun panel admin |
| `spmb:tahun-baru {nama}` | Membuka tahun ajaran baru, mengunci tahun sebelumnya |
| `spmb:pulihkan-cadangan {zip}` | Memulihkan cadangan data SPMB dari berkas zip |
| `sitemap:generate` | Membuat ulang `sitemap.xml` (terjadwal harian) |

## Menjalankan test

```bash
php artisan test
```

## Dokumentasi tambahan

- [`docs/superpowers/specs/`](docs/superpowers/specs) — rancangan teknis dan
  alasan di balik keputusan desain sistem
- [`docs/superpowers/plans/`](docs/superpowers/plans) — rencana implementasi
  per tahap

## Sebelum situs dibuka ke publik

Beberapa hal masih perlu disiapkan pemilik sistem sebelum go-live, dijelaskan
lengkap di bagian "Daftar periksa sebelum sistem dipakai" pada dokumen
spesifikasi di atas — di antaranya mematikan mode debug di server produksi,
mengisi konfigurasi SMTP, dan mengisi konten publik (data guru, berita, galeri,
dll) yang saat ini masih kosong menunggu diisi dari panel admin.
