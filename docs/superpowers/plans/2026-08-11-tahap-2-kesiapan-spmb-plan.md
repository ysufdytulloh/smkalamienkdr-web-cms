# Rencana Implementasi — Tahap 2 Kesiapan SPMB

Spesifikasi: [2026-08-11-kesiapan-spmb-multi-tahun-design.md](../specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md) §2
Prasyarat: Tahap 1 selesai dan terverifikasi (lihat
[2026-08-11-tahap-1-kesiapan-spmb-plan.md](2026-08-11-tahap-1-kesiapan-spmb-plan.md)).
Tanggal: 11 Agustus 2026

## Batch 0 — Persiapan

- [ ] `php artisan test` → 104 lolos (garis dasar akhir Tahap 1)
- [ ] `php artisan migrate` sudah dijalankan di basis data pengembangan (Batch 6 Tahap 1
      sempat ketinggalan menjalankan ini di `redesign.sqlite`; jangan ulangi)
- Runner: PHP host (Herd), sama seperti Tahap 1. Tidak ada commit, tidak ada push.

**Catatan cakupan yang perlu diketahui sebelum mulai:** tidak ada halaman admin untuk
mengelola gelombang pendaftaran (`registration_waves`) sama sekali — gelombang saat ini
hanya bisa dibuat lewat seeder/tinker. Ini di luar cakupan spesifikasi Tahap 2 (yang
hanya meminta *cetak* daftar hadir per gelombang, bukan CRUD gelombang), jadi rencana
ini tidak membangunnya. Halaman cetak akan memilih dari gelombang yang **sudah ada**.
Kalau panitia butuh membuat/mengubah gelombang lewat panel, itu pekerjaan terpisah di
luar rencana ini — sebutkan ke saya kalau ternyata dibutuhkan sebelum tahun ajaran
berjalan.

---

## Batch 1 — Jejak audit perubahan status

### Migrasi dan model

- [ ] `create_registrant_status_logs_table` — `registrant_id` (`constrained`,
      `cascadeOnDelete`), `user_id` nullable (`constrained('users')`, `nullOnDelete`),
      `dari` nullable string, `ke` string, `catatan` nullable text, hanya
      `$table->timestamp('created_at')->useCurrent()` — **tanpa** `updated_at`, sesuai
      spesifikasi
- [ ] Model `RegistrantStatusLog` — `public $timestamps = false`; relasi `registrant()`
      dan `user()`
- [ ] `Registrant::statusLogs(): HasMany`

### Observer

- [ ] `app/Observers/RegistrantObserver.php` — method `updated()` memeriksa
      `$registrant->wasChanged('status')`; kalau berubah, buat baris log dengan
      `dari` = `getOriginal('status')`, `ke` = status baru, `user_id` = `auth('web')->id()`
- [ ] Daftarkan `Registrant::observe(RegistrantObserver::class)` di
      `AppServiceProvider::boot()`
- [ ] Dipasang sebagai observer terpisah, bukan ditambahkan ke `Registrant::booted()`
      yang sudah ada — supaya penjagaan kunci tahun (Tahap 1) dan pencatatan audit
      (Tahap 2) tetap dua tanggung jawab yang terpisah dan mudah dibaca sendiri-sendiri

### Tampilan

- [ ] Tambah `Placeholder` baru di fieldset "Log Sistem" yang sudah ada pada
      `RegistrantResource` Step 4, menampilkan riwayat status terbaru-lebih-dulu:
      `{dari} → {ke} oleh {nama user atau "Sistem"}, {tanggal}`

### Test (tulis dulu, pastikan merah)

- [ ] Mengubah `status` menghasilkan satu baris log dengan `dari`/`ke`/`user_id` yang
      benar
- [ ] Mengubah kolom lain (mis. `catatan_admin`) tanpa menyentuh `status` tidak
      menghasilkan log
- [ ] Membuat pendaftar baru (bukan mengubah) tidak menghasilkan log
- [ ] Menghapus pendaftar ikut menghapus log-nya (`cascadeOnDelete`)

**Titik validasi:** `php artisan test` hijau.

---

## Batch 2 — Daftar pendaftar menyaring tahun aktif

- [ ] `SelectFilter::make('academic_year_id')` pada `RegistrantResource::table()` diberi
      `->default(fn () => AcademicYear::where('is_active', true)->value('id'))`
- [ ] Panitia tetap bisa mengganti ke "Semua" atau tahun lain lewat filter yang sama

### Test

- [ ] Membuka `ListRegistrants` tanpa mengubah filter apa pun hanya menampilkan
      pendaftar dari tahun aktif; pendaftar tahun nonaktif tidak terlihat
- [ ] Mengubah filter ke "Semua" menampilkan pendaftar dari semua tahun

**Titik validasi:** `php artisan test` hijau.

---

## Batch 3 — Perintah buka tahun ajaran baru

- [ ] Perintah `spmb:tahun-baru {nama} {--salin-gelombang}`
- [ ] Tolak kalau `AcademicYear::where('name', $nama)->exists()`
- [ ] Tampilkan ringkasan (nama tahun aktif saat ini yang akan dikunci, nama tahun baru,
      apakah gelombang akan disalin) dan `$this->confirm(...)` sebelum menulis apa pun
- [ ] Di dalam `DB::transaction`: kunci tahun aktif saat ini
      (`$aktif?->update(['locked_at' => now()])`), buat tahun baru dengan
      `is_active => true` — hook `AcademicYear::booted()` dari Tahap 1 otomatis
      menonaktifkan yang lama — dan `spmb_open => false` eksplisit
- [ ] Tanggal `start_date`/`end_date` tahun baru ditebak dari pola nama
      (`"2027/2028"` → 1 Juli 2027 s.d. 30 Juni 2028), sama seperti helper yang sudah
      ada di `PulihkanCadanganSpmb::tahunBawaan()`. Duplikasi kecil ini sengaja
      dibiarkan, bukan diekstrak jadi helper bersama — dua tempat pakainya punya
      kebutuhan sedikit berbeda (satu jaring pengaman saat pulih cadangan, satu jalur
      utama saat buka tahun), dan menyatukannya menambah tingkat abstraksi untuk
      belasan baris kode.
- [ ] `--salin-gelombang` menyalin `registration_waves` milik tahun lama (nama, tanggal,
      kuota) apa adanya sebagai rancangan awal — tanggalnya **tidak** digeser otomatis,
      panitia yang menyesuaikan manual setelahnya

### Test

- [ ] Menjalankan perintah mengunci tahun lama, membuat tahun baru aktif, dan
      `spmb_open` tetap `false`
- [ ] Nama tahun yang sudah ada ditolak, tidak ada baris baru tercipta
- [ ] `--salin-gelombang` menghasilkan jumlah gelombang yang sama pada tahun baru
- [ ] Tanpa opsi itu, tahun baru tidak punya gelombang sama sekali
- [ ] Menolak konfirmasi (`no`) tidak mengubah apa pun

**Titik validasi:** `php artisan test` hijau.

---

## Batch 4 — Fondasi cetak: service `CetakSpmb`

Satu service dipakai bersama oleh Batch 5–7, supaya logika pengambilan dan
pengelompokan data bisa diuji langsung tanpa merender PDF sungguhan di setiap test —
hanya satu test di setiap batch yang benar-benar memeriksa keluaran PDF, sisanya
menguji data yang masuk ke situ.

- [ ] `App\Services\CetakSpmb` dengan tiga metode data murni (mengembalikan
      `Collection`, bukan response):
  - `daftarHadir(RegistrationWave $gelombang): Collection<Registrant>` — diurutkan nama
  - `pengumumanKelulusan(AcademicYear $tahun): Collection` — pendaftar `status=accepted`
    dikelompokkan per nama jurusan (`groupBy`), kunci `'Belum memilih jurusan'` untuk
    `program_id` null
  - `kartuMassal(AcademicYear $tahun, ?int $programId): Collection<Registrant>` —
    `$programId` null berarti mengambil pendaftar yang `program_id`-nya juga null
    ("Belum memilih jurusan"), bukan "semua jurusan"

### Test

- [ ] `daftarHadir()` hanya mengembalikan pendaftar gelombang yang diminta, terurut nama
- [ ] `pengumumanKelulusan()` hanya memuat status `accepted`, dikelompokkan benar per
      jurusan, dan pendaftar tanpa jurusan masuk kelompok "Belum memilih jurusan"
- [ ] `kartuMassal(..., programId: null)` hanya mengambil pendaftar tanpa jurusan, bukan
      seluruh pendaftar

**Titik validasi:** `php artisan test` hijau.

---

## Batch 5 — Cetak: daftar hadir seleksi dan pengumuman kelulusan

- [ ] Halaman baru `App\Filament\Pages\CetakDokumen` (`Manajemen SPMB`), memakai pola
      `LaporanSpmb`/`CadanganData` yang sudah ada
- [ ] View `resources/views/spmb/cetak/daftar-hadir.blade.php` — CSS manual gaya
      `card-pdf.blade.php` (dompdf tidak memuat Tailwind), kop sekolah, tabel nomor/kode/
      nama/asal sekolah/jurusan/kolom tanda tangan kosong, baris tempat-tanggal dan
      tanda tangan panitia di bawah
- [ ] View `resources/views/spmb/cetak/pengumuman-kelulusan.blade.php` — dikelompokkan
      per jurusan, isian nomor surat yang diketik panitia lewat form Action (bukan
      ditebak sistem), tanda tangan kepala sekolah
- [ ] Action `daftarHadir` di `CetakDokumen`: form kecil untuk memilih gelombang (dari
      tahun yang dipilih di halaman) → `Pdf::loadView(...)->download(...)`
- [ ] Action `pengumumanKelulusan` di `CetakDokumen`: form kecil berisi input teks
      "Nomor surat" (`required`) → PDF

### Test

- [ ] Action `daftarHadir` menghasilkan respons PDF (`content-type: application/pdf`)
- [ ] Action `pengumumanKelulusan` menghasilkan PDF dan menolak jalan tanpa nomor surat
      diisi (validasi form Action)

**Titik validasi:** `php artisan test` hijau. Verifikasi manual: buka halaman di
browser, jalankan kedua aksi, buka PDF yang terunduh dan periksa isinya benar secara
kasat mata (bukan cuma status 200).

---

## Batch 6 — Cetak: kartu peserta massal

- [ ] View `resources/views/spmb/cetak/kartu-massal.blade.php` — 2 kartu per halaman A4
      dengan garis potong, memakai ulang gaya visual `card-pdf.blade.php`
- [ ] QR dibuat sebagai **SVG sebaris** (`QrCode::format('svg')->generate($kode)`,
      dirender langsung lewat `{!! $qrSvg !!}`), **bukan** PNG base64 seperti kartu
      tunggal di `SpmbController::cardPdf()` — 100+ QR base64 sekaligus berisiko
      menghabiskan memori dompdf di shared hosting; SVG jauh lebih ringan
- [ ] Action `kartuMassal` di `CetakDokumen`: form pilih jurusan (termasuk opsi
      "Belum memilih jurusan") → PDF

### Test

- [ ] Action menghasilkan PDF untuk satu jurusan berisi hanya pendaftar jurusan itu
      (diuji lewat `CetakSpmb::kartuMassal()` dari Batch 4, bukan dengan mem-parsing PDF)
- [ ] QR yang dirender berbentuk elemen `<svg>`, bukan tag `<img>` — periksa lewat
      `view($namaView, $data)->render()` dan `assertStringContainsString('<svg', ...)`,
      tanpa perlu merender PDF sungguhan untuk test ini

**Titik validasi:** `php artisan test` hijau. Verifikasi manual: cetak jurusan dengan
30+ pendaftar, ukur waktu dan pastikan tidak habis memori (`memory_limit` php-cli lokal
dulu, lalu idealnya sekali lagi nanti di server sungguhan — dicatat di daftar periksa
go-live).

---

## Batch 7 — Cetak: formulir pendaftaran per siswa

- [ ] View `resources/views/spmb/cetak/formulir-pendaftaran.blade.php` — seluruh data
      satu pendaftar dalam tata letak formulir resmi, ruang tanda tangan orang tua dan
      panitia
- [ ] Aksi baris baru `cetakFormulir` di `RegistrantResource` table actions
      (`ActionGroup`, sejajar dengan `ViewAction`/`EditAction`) →
      `Pdf::loadView(...)->download("formulir-{$record->registration_code}.pdf")`
- [ ] Aksi ini **tidak** disembunyikan untuk pendaftar dari tahun terkunci — mencetak
      bukan mengubah data, konsisten dengan `ViewAction` yang juga tetap tampil (lihat
      Tahap 1 §1.3)

### Test

- [ ] Aksi menghasilkan PDF yang bisa diunduh untuk satu pendaftar
- [ ] Aksi tetap tampil (bukan tersembunyi) untuk pendaftar dari tahun terkunci

**Titik validasi:** `php artisan test` hijau.

---

## Batch 8 — Gerbang mutu dan verifikasi akhir

- [ ] `./vendor/bin/pint --dirty` bersih
- [ ] `php artisan test` — seluruh test hijau, termasuk 104 test Tahap 1
- [ ] `npm run build` lolos
- [ ] Verifikasi di peramban: halaman `CetakDokumen` dan aksi `cetakFormulir` diuji
      langsung dari panel, bukan cuma lewat Livewire test — buka PDF yang dihasilkan
      dan periksa isinya
- [ ] Perbarui bagian "Yang sengaja tidak diambil" di spesifikasi kalau ada keputusan
      baru yang muncul selama batch ini (mis. soal gelombang) yang perlu didokumentasikan

---

## Urutan dan ketergantungan

Batch 1–3 berdiri sendiri, boleh dikerjakan dengan urutan ditukar. Batch 5–7 semuanya
bergantung pada Batch 4 (`CetakSpmb`). Batch 8 terakhir.

## Risiko yang sudah diketahui

**Tidak ada CRUD gelombang.** Sudah dicatat di Batch 0. Halaman cetak akan kosong atau
tidak berguna kalau tahun ajaran belum punya gelombang tersimpan — pastikan ada
setidaknya satu gelombang di basis data pengembangan sebelum menguji Batch 5 secara
manual.

**Kartu massal dan memori dompdf.** Tidak bisa diukur akurat dari lingkungan
pengembangan yang datanya sedikit. Pengukuran sungguhan di server tetap masuk daftar
periksa go-live di spesifikasi, bukan bagian yang bisa dituntaskan rencana ini.

**Observer vs hook `booted()` yang sudah ada.** `Registrant` sudah punya penjagaan
`updating`/`deleting` di `booted()` dari Tahap 1. Observer baru di Batch 1 memakai event
`updated` (setelah tersimpan), bukan `updating` — keduanya tidak akan saling
mengganggu, tapi pastikan urutan ini tetap dipahami kalau nanti ada penjagaan lain yang
ditambahkan ke `Registrant`.
