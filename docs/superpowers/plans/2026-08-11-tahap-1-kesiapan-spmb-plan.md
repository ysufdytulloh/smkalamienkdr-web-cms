# Rencana Implementasi — Tahap 1 Kesiapan SPMB

Spesifikasi: [2026-08-11-kesiapan-spmb-multi-tahun-design.md](../specs/2026-08-11-kesiapan-spmb-multi-tahun-design.md)
Lingkup: Tahap 1 saja. Tahap 2 direncanakan terpisah setelah tahap ini tuntas.
Tanggal: 11 Agustus 2026

## Batch 0 — Persiapan

**Runner: PHP host (Herd), bukan Sail.** Laravel Sail terpasang sebagai dependensi
pengembangan tetapi kontainernya tidak berjalan, dan seluruh sesi ini sudah memakai
`php artisan` dari host dengan hasil yang konsisten. Menyalakan Sail sekarang akan
mengganti basis data dan versi PHP di tengah jalan tanpa manfaat. Perintah dalam rencana
ini memakai bentuk host; padanannya dengan Sail cukup diawali `sail`.

Basis data pengembangan: SQLite di `database/redesign.sqlite`, terpisah dari MySQL
milik pengguna. Pengujian memakai SQLite memori.

- [ ] Pastikan garis dasar hijau: `php artisan test` → 52 lolos
- [ ] Catat berkas yang akan tersentuh agar `./vendor/bin/pint --dirty` tetap sempit

**Aturan yang berlaku sepanjang rencana ini: tidak membuat commit dan tidak melakukan
push.** Seluruh perubahan dibiarkan sebagai perubahan kerja.

Setiap batch berakhir dengan `php artisan test` hijau sebelum lanjut. Batch tidak
digabung; kegagalan di satu batch dibereskan dulu.

---

## Batch 1 — Skema data dan model dasar

Seluruh migrasi dikerjakan selagi tabel `registrants` kosong.

### Migrasi

- [ ] `add_soft_deletes_to_registrants_and_documents` — `softDeletes()` pada
      `registrants` dan `registrant_documents`
- [ ] `add_lock_and_unique_name_to_academic_years` — `locked_at` timestamp nullable,
      `unique('name')`
- [ ] `add_unique_nik_nisn_per_year_to_registrants` —
      `unique(['academic_year_id','nik'])` dan `unique(['academic_year_id','nisn'])`
- [ ] `add_registration_wave_id_to_registrants` — `foreignId` nullable dengan
      `nullOnDelete()`, berindeks
- [ ] `add_is_admin_to_users` — boolean, bawaan `false`

### Model

- [ ] `Registrant` — `use SoftDeletes`, tambah `registration_wave_id` ke `$fillable`,
      relasi `wave(): BelongsTo`
- [ ] `RegistrantDocument` — `use SoftDeletes`
- [ ] `AcademicYear` — cast `locked_at` ke `datetime`, metode `terkunci(): bool`,
      hook `saving` yang menonaktifkan tahun lain saat satu tahun ditandai aktif
      (dibungkus transaksi)
- [ ] `User` — cast `is_admin` ke `boolean`

### Factory

- [ ] `UserFactory` — bawaan `is_admin => false`, tambah state `admin()`
- [ ] `RegistrantFactory` — ganti `nik` dan `nisn` dari `numerify()` acak menjadi nilai
      berbasis penghitung statis. Alasannya khusus proyek ini: indeks unik yang baru
      membuat tabrakan acak mungkin terjadi, sementara `unique()` bawaan Faker pernah
      menyebabkan kegagalan overflow di proyek ini karena pelacaknya global antar
      factory. Penghitung statis menjamin unik tanpa mengulang masalah itu.
- [ ] `RegistrationWaveFactory` — periksa keberadaannya; buat bila belum ada

### Test (tulis dulu, pastikan merah)

- [ ] Menandai tahun B aktif membuat tahun A otomatis nonaktif
- [ ] Membuat dua tahun ajaran bernama sama ditolak database
- [ ] Menghapus pendaftar menyisakan baris ber-`deleted_at`, dan dokumennya tidak ikut
      hilang; `restore()` mengembalikan keduanya
- [ ] NIK sama pada tahun ajaran sama ditolak di tingkat database; NIK sama pada tahun
      berbeda diterima
- [ ] Dua pendaftar dengan `nik` bernilai null pada tahun sama tetap dapat disimpan

**Titik validasi:** `php artisan test` hijau, 52 test lama tetap lolos. Bila ada test
lama yang gagal karena indeks unik, perbaiki factory-nya — bukan indeksnya.

---

## Batch 2 — Kunci tahun

### Exception

- [ ] `App\Exceptions\TahunAjaranTerkunciException` dengan metode `render()`. Untuk
      permintaan panel mengembalikan notifikasi Filament; untuk permintaan web biasa
      mengembalikan `back()->with('error', ...)`. Pesannya menyebut nama tahun dan
      menunjuk cara membukanya.

### Penjagaan di lapisan model

- [ ] `Registrant` — hook `updating` dan `deleting` melempar exception bila
      `academicYear?->terkunci()`
- [ ] `RegistrantDocument` — hook `updating`, `deleting`, dan `creating` dengan
      pemeriksaan yang sama lewat `registrant->academicYear`
- [ ] `SpmbController::store()` — tolak pendaftaran ke tahun terkunci, sejajar dengan
      pemeriksaan `spmb_open` yang sudah ada

Penjagaan sengaja di model, bukan di Filament, agar aksi massal pada tabel, tinker,
seeder, dan fitur yang ditambahkan kemudian ikut terjaga.

### Filament

- [ ] `RegistrantResource` — sembunyikan aksi Ubah dan Hapus untuk pendaftar dari tahun
      terkunci; tambah lencana "Terkunci" di kolom tahun ajaran
- [ ] `AcademicYearResource` — aksi **Kunci tahun** dan **Buka kunci tahun**, keduanya
      dengan dialog konfirmasi yang menyebut nama tahun

### Test

- [ ] Mengubah pendaftar dari tahun terkunci melempar `TahunAjaranTerkunciException`
- [ ] Menghapus pendaftar dari tahun terkunci ditolak
- [ ] Menambah dokumen ke pendaftar dari tahun terkunci ditolak
- [ ] `POST /spmb/daftar` ke tahun terkunci dialihkan dengan pesan galat dan tidak
      menyimpan baris
- [ ] Setelah kunci dibuka, ketiga operasi di atas berhasil kembali

**Titik validasi:** `php artisan test` hijau.

---

## Batch 3 — Berkas pendaftar ke penyimpanan privat

Dikerjakan sebelum Batch 6 karena cadangan lengkap membaca berkas dari disk ini.

- [ ] `config/filesystems.php` — disk `spmb`, driver `local`, root
      `storage_path('app/spmb')`, `'visibility' => 'private'`, tanpa `url`
- [ ] `SpmbController::store()` — tulis berkas ke disk `spmb`; pola path tidak berubah
- [ ] `SpmbController::store()` — kumpulkan path yang sudah ditulis lalu hapus bila
      transaksi gagal, agar kegagalan tulis tidak meninggalkan berkas tanpa pemilik
- [ ] `RegistrantResource::berkas()` — ganti `->disk('public')` menjadi `->disk('spmb')`.
      Helper `isiBerkasKeForm()`, `pisahkanBerkas()`, dan `simpanBerkasDariForm()` tidak
      berubah.
- [ ] Rute `GET /admin/berkas-pendaftar/{document}` bernama `admin.berkas-pendaftar`,
      dijaga middleware autentikasi panel, mengalirkan lewat
      `Storage::disk('spmb')->download()`; menolak dokumen yang sudah di-soft-delete
- [ ] `.gitignore` — pastikan `storage/app/spmb` tidak ikut terlacak

### Test

- [ ] Tamu yang membuka rute berkas dialihkan ke login dan tidak menerima isi berkas
- [ ] Pengguna panel yang sah menerima berkas dengan nama asli
- [ ] Dokumen yang di-soft-delete menghasilkan 404
- [ ] Pendaftaran publik menyimpan berkas ke disk `spmb`, bukan `public`
- [ ] Bila penulisan dokumen gagal, tidak ada baris pendaftar tersimpan dan tidak ada
      berkas tersisa di disk

**Titik validasi:** `php artisan test` hijau. Periksa manual bahwa
`storage/app/public/spmb` tetap kosong.

---

## Batch 4 — Akses panel

- [ ] `User implements FilamentUser` dengan `canAccessPanel(Panel $panel): bool` yang
      mengembalikan `$this->is_admin`
- [ ] Perintah `spmb:admin {email} [--nama=] [--sandi=]`. Surel baru membuat akun
      dengan `is_admin` menyala; surel yang sudah ada diganti sandinya dan dipastikan
      `is_admin` menyala. Tanpa `--sandi`, bangkitkan sandi acak dan cetak sekali.

### Test

- [ ] Pengguna dengan `is_admin` false ditolak masuk panel
- [ ] Pengguna dengan `is_admin` true diterima
- [ ] `spmb:admin` membuat akun baru dengan `is_admin` true
- [ ] `spmb:admin` pada surel yang sudah ada mengganti sandinya tanpa menggandakan baris

**Titik validasi:** `php artisan test` hijau. Perhatikan test lama yang memakai
`User::factory()` untuk mengakses halaman Filament — tambahkan state `admin()` di sana.

---

## Batch 5 — Rem pada formulir publik

- [ ] `routes/web.php` — `throttle:30,60` pada `POST /spmb/daftar`, `throttle:5,60` pada
      `POST /kontak`
- [ ] Halaman galat 429 berbahasa Indonesia di `resources/views/errors/429.blade.php`
- [ ] Komponen `<x-honeypot />` — satu isian tersembunyi yang harus kosong, ditambah
      kolom kedua berisi waktu render hasil `encrypt()`
- [ ] Middleware `CegahBot` pada kedua rute POST: tolak bila isian jebakan terisi atau
      selisih waktu di bawah lima detik; catat ke log lalu kembalikan galat validasi
      biasa, bukan berpura-pura berhasil
- [ ] Sisipkan `<x-honeypot />` di `spmb/create.blade.php` dan `contact/show.blade.php`

### Test

- [ ] Kiriman ke-31 ke formulir SPMB dalam satu jam menerima 429
- [ ] Kiriman ke-6 ke formulir kontak dalam satu jam menerima 429
- [ ] Isian jebakan terisi menolak kiriman dan tidak menyimpan baris
- [ ] Kiriman di bawah lima detik ditolak
- [ ] Kiriman wajar tetap lolos, memastikan rem tidak memblokir pendaftar sungguhan

**Titik validasi:** `php artisan test` hijau. Batas throttle di lingkungan uji perlu
dibersihkan antar test lewat `RateLimiter::clear()`.

---

## Batch 6 — Cadangan dan pemulihan

- [ ] Service `App\Services\CadanganSpmb` dengan dua metode: `ringkas()` dan `lengkap()`.
      Keduanya menerima `AcademicYear` dan mengembalikan path zip di
      `storage/app/tmp`.
- [ ] Isi cadangan ringkas: `pendaftar.xlsx` memakai ulang `RegistrantsDapodikExport`,
      `pendaftar.json`, `INFO.txt` berisi nama tahun, tanggal cadangan, dan jumlah
      pendaftar
- [ ] Cadangan lengkap menambahkan folder `berkas/{kode}/…` dari disk `spmb`
- [ ] Zip ditulis bertahap ke disk; berkas JPG dan PDF dimasukkan dengan mode simpan
      tanpa kompresi ulang
- [ ] Sapu berkas di `storage/app/tmp` yang berumur lebih dari satu jam setiap halaman
      dibuka
- [ ] Halaman Filament `CadanganData` — pilih tahun ajaran (bawaan tahun aktif), dua
      tombol unduh, memakai `response()->download()->deleteFileAfterSend()`
- [ ] Perintah `spmb:pulihkan-cadangan {zip} [--timpa]` — cocokkan per
      `registration_code`, tampilkan ringkasan masuk/dilewati/ditimpa untuk
      dikonfirmasi, bungkus transaksi

### Test

- [ ] Cadangan ringkas berisi tiga berkas yang dijanjikan dan jumlah barisnya cocok
- [ ] Cadangan lengkap menyertakan berkas unggahan dari disk `spmb`
- [ ] `INFO.txt` memuat nama tahun dan jumlah pendaftar yang benar
- [ ] Pemulihan dari zip mengembalikan pendaftar beserta berkasnya
- [ ] Pemulihan melewati kode yang sudah ada bila tanpa `--timpa`
- [ ] Pemulihan memperbarui baris yang sudah ada bila dengan `--timpa`
- [ ] Berkas sementara terhapus setelah diunduh

**Titik validasi:** `php artisan test` hijau. Buat satu cadangan sungguhan di basis data
pengembangan, pulihkan ke basis data kosong, lalu bandingkan jumlah barisnya — jangan
hanya mengandalkan test.

---

## Batch 7 — Gerbang mutu dan verifikasi akhir

- [ ] `./vendor/bin/pint --dirty` bersih. Gunakan `--dirty`; menjalankan Pint tanpa
      penanda ini pernah memformat ulang sekitar 50 berkas di luar lingkup.
- [ ] `php artisan test` — seluruh test hijau, termasuk 52 test lama
- [ ] `npm run build` lolos
- [ ] Verifikasi di peramban: formulir SPMB publik masih dapat dikirim dari langkah 1
      sampai 4, kartu peserta terbit, dan panel admin masih dapat membuka berkas
- [ ] Perbarui daftar periksa sebelum go-live di spesifikasi bila ada temuan baru

---

## Urutan dan ketergantungan

Batch 1 menjadi dasar bagi semuanya. Batch 2 bergantung pada `locked_at` dari Batch 1.
Batch 6 bergantung pada disk `spmb` dari Batch 3. Batch 4 dan 5 berdiri sendiri dan
boleh ditukar urutannya. Batch 7 dijalankan terakhir.

## Risiko yang sudah diketahui

**Indeks unik menabrak test lama.** `RegistrantFactory` saat ini membuat NIK dan NISN
acak. Diselesaikan dengan penghitung statis di Batch 1, bukan dengan melonggarkan
indeks.

**Test Filament yang memakai `User::factory()`.** Setelah `canAccessPanel` aktif, test
yang mengakses halaman panel akan gagal sampai factory-nya memakai state `admin()`.
Sudah diantisipasi di Batch 4.

**Throttle bocor antar test.** Batas dihitung per IP dan tersimpan di cache; tanpa
pembersihan, test yang berjalan berurutan bisa saling menjatuhkan. Diselesaikan dengan
`RateLimiter::clear()` di Batch 5.

**Ukuran cadangan lengkap.** Tidak dapat diukur dari lingkungan pengembangan yang
datanya kosong. Pengukuran sungguhan masuk daftar periksa sebelum go-live, bukan bagian
dari rencana ini.
