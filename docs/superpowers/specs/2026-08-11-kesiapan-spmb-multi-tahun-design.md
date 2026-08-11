# Kesiapan Sistem SPMB untuk Dipakai Bertahun-tahun

Tanggal: 11 Agustus 2026
Status: rancangan disetujui, belum diimplementasikan
Sistem: SMK Al-Amien Kediri — Laravel 10.50.2, Filament 3.2, PHP 8.1+

## Ringkasan

Sistem SPMB akan dipakai berulang setiap tahun ajaran dengan siswa yang berbeda.
Dokumen ini merancang apa yang perlu disiapkan agar sistem aman dipakai menerima
pendaftaran sungguhan, dan agar data tiap angkatan tetap terpisah, terlindungi,
dan bisa dipulihkan.

Pekerjaan dibagi dua tahap. Tahap 1 berisi hal yang kalau tidak ada bisa menyebabkan
data pribadi bocor atau hilang; sistem tidak boleh dipakai sebelum tahap ini selesai.
Tahap 2 berisi hal yang mempermudah kerja panitia tapi tidak menimbulkan risiko bila
ditunda.

Kedua tahap dikerjakan sebagai dua rencana implementasi terpisah. Tahap 1 dijalankan
lebih dahulu sampai tuntas dan terverifikasi; tahap 2 baru direncanakan setelahnya.

## Konteks operasional

Keputusan berikut diambil bersama pemilik sistem dan menjadi dasar seluruh rancangan.

| Hal | Keputusan |
| --- | --- |
| Pengguna panel admin | Satu orang, dari panitia SPMB |
| Hosting | cPanel Niagahoster (shared hosting), Terminal/SSH tersedia |
| Strategi cadangan | Tombol unduh manual di panel, bukan cron otomatis |
| Data angkatan lama | Tetap di tabel yang sama, dikunci jadi hanya-baca |
| Kebutuhan cetak | Daftar hadir seleksi, pengumuman kelulusan, kartu massal, formulir per siswa |
| Retensi berkas | Tidak ada penghapusan otomatis |

Kuota sekolah 108 siswa per tahun ajaran. Dengan sekitar enam berkas per siswa,
sepuluh tahun operasi menghasilkan kira-kira 6.500 berkas dan 3 GB — tidak membebani
kuota hosting maupun batas inode. Karena itu tidak ada mekanisme pemangkasan data.

## Yang sudah ada dan tidak dibangun ulang

Fondasi pemisahan per tahun sudah berjalan: tabel `academic_years`, kolom
`registrants.academic_year_id` yang berindeks, kode pendaftaran bernomor per tahun,
halaman `LaporanSpmb` yang bisa memilih tahun, `RegistrantsDapodikExport` untuk ekspor
Excel format Dapodik, kartu peserta PDF dengan QR, dan widget `SpmbStatsOverview`.

Paket yang sudah terpasang dan akan dipakai ulang: `barryvdh/laravel-dompdf`,
`simplesoftwareio/simple-qrcode`, `maatwebsite/excel`.

## Temuan: yang belum ada

1. **Berkas pribadi dapat diakses tanpa login.** Dokumen SPMB disimpan pada disk
   `public` dengan `'visibility' => 'public'`. Kartu keluarga, akta kelahiran, KTP
   orang tua, dan pas foto tersaji di `/storage/spmb/{tahun}/{kode}/{nama}-kk.pdf`.
   Kode pendaftaran berurutan dan nama peserta tercetak di kartu, sehingga alamatnya
   dapat ditebak. Ini data NIK sekaligus dokumen identitas anak di bawah umur.
2. **Panel tidak terkunci.** Tabel `users` hanya berisi nama, surel, dan sandi. Tidak
   ada `canAccessPanel()`, tidak ada folder `app/Policies`.
3. **Hapus bersifat permanen.** Tidak ada model yang memakai `SoftDeletes`. Relasi
   dokumen memakai `cascadeOnDelete`, sehingga menghapus satu pendaftar ikut
   memusnahkan seluruh berkasnya.
4. **Tidak ada jejak audit** perubahan status pendaftar.
5. **Tidak ada cadangan.** Penjadwal hanya berisi `sitemap:generate` harian.
6. **Formulir publik tanpa pembatas.** Tidak ada throttle maupun honeypot pada
   `POST /spmb/daftar` dan `POST /kontak`.
7. **Tidak ada pencegahan pendaftaran ganda.** Kolom `nik` dan `nisn` tidak unik.
8. **Pergantian tahun ajaran rawan.** `is_active` hanya boolean tanpa jaminan bahwa
   hanya satu tahun aktif; `name` tidak unik.
9. **Pendaftar tidak terhubung ke gelombang.** Tabel `registrants` tidak memiliki
   `registration_wave_id`. Gelombang hanya berupa rentang tanggal, sehingga
   pengelompokan pendaftar berubah bila panitia memperpanjang tanggal gelombang.
10. **Cetak masih terbatas** pada kartu peserta dan ekspor Excel.

## Tahap 1 — wajib selesai sebelum sistem dipakai

### 1.1 Perubahan skema data SPMB

Migrasi berikut menyentuh `registrants` dan `academic_years`. Seluruhnya dikerjakan
selagi tabel `registrants` masih kosong, karena perubahan struktur jauh lebih mahal
setelah ada data. Perubahan pada tabel `users` dijelaskan terpisah di bagian 1.5.

**Soft delete.** `softDeletes()` pada `registrants` dan `registrant_documents`.
Menghapus menjadi menyembunyikan. Ini sekaligus menonaktifkan efek `cascadeOnDelete`
yang selama ini ikut memusnahkan berkas.

**Kunci tahun.** Kolom `locked_at` bertipe timestamp nullable pada `academic_years`.
Terisi berarti terkunci. Dipilih timestamp alih-alih boolean agar sekalian tercatat
kapan angkatan ditutup.

**Nama tahun unik.** `unique('name')` pada `academic_years`.

**Cegah daftar ganda.** `unique(['academic_year_id', 'nik'])` dan
`unique(['academic_year_id', 'nisn'])` pada `registrants`. Kunci digabung dengan tahun
agar anak yang gagal tahun ini tetap boleh mendaftar tahun depan. Kedua kolom nullable,
dan baik MySQL maupun SQLite membolehkan banyak NULL dalam indeks unik, sehingga
pendaftar yang belum memiliki NISN tidak saling menabrak.

**Gelombang pendaftaran.** Kolom `registration_wave_id` nullable dengan
`nullOnDelete()` pada `registrants`, diisi saat pendaftaran masuk berdasarkan gelombang
yang rentang tanggalnya sedang berjalan. Nilai ini merekam kenyataan pada saat
pendaftaran, sehingga tidak ikut bergeser bila tanggal gelombang diubah kemudian.

### 1.2 Jaminan satu tahun aktif

`is_active` tidak dapat dijamin oleh indeks unik karena nilai `false` boleh berulang.
Penjaminan dilakukan pada hook `saving` model `AcademicYear`: begitu satu tahun ditandai
aktif, tahun lain dinonaktifkan dalam satu transaksi. Satu tempat, berlaku untuk semua
jalur masuk.

### 1.3 Kunci tahun

Penjagaan dipasang **di lapisan model, bukan di tampilan Filament**. Bila hanya tombol
yang disembunyikan, data tetap dapat berubah lewat aksi massal pada tabel, tinker,
seeder, atau fitur yang ditambahkan kemudian.

- `Registrant` mendapat hook `updating` dan `deleting` yang menolak perubahan bila
  tahun ajarannya terkunci, dengan melempar `TahunAjaranTerkunciException`.
- `RegistrantDocument` dijaga dengan cara sama agar berkas tidak dapat ditimpa atau
  dihapus.
- `SpmbController::store()` menolak pendaftaran baru ke tahun terkunci. Saat ini ia
  hanya memeriksa `spmb_open`.

Di sisi Filament, penjagaan diterjemahkan menjadi tampilan yang wajar: tombol Ubah dan
Hapus disembunyikan untuk pendaftar dari tahun terkunci, dan muncul lencana "Terkunci"
di daftar. Halaman Tahun Ajaran mendapat aksi **Buka kunci tahun** dengan dialog
konfirmasi yang menyebut nama tahunnya, agar membuka kunci selalu menjadi tindakan
sadar.

Tidak ada tabel arsip terpisah dan tidak ada pemindahan data. Angkatan lama tetap di
tabel yang sama, dibedakan oleh `academic_year_id` yang sudah berindeks.

### 1.4 Berkas pendaftar dipindah ke penyimpanan privat

Disk baru bernama `spmb` dengan root `storage/app/spmb` dan `'visibility' => 'private'`.
Pola berkas tetap `spmb/{tahun}/{kode}/{nama}-{jenis}.{ext}`.

Pada cPanel ini justru lebih sederhana daripada keadaan sekarang. Struktur Laravel di
Niagahoster menempatkan isi `public` ke `public_html` dan aplikasinya di luar; disk
`public` karenanya bergantung pada symlink. Disk privat tidak membutuhkan symlink sama
sekali, dan karena letaknya di luar `public_html`, tidak ada URL yang dapat
menjangkaunya. Keamanannya berasal dari struktur folder, bukan dari konfigurasi yang
bisa salah.

Berkas dibuka melalui satu rute bernomor dokumen yang dijaga middleware login panel,
yang mengalirkan berkas lewat `Storage::disk('spmb')->download()`. Rute menolak akses
bila dokumen sudah di-soft-delete.

`RegistrantResource::berkas()` cukup diarahkan ke disk `spmb`. Helper
`isiBerkasKeForm()`, `pisahkanBerkas()`, dan `simpanBerkasDariForm()` tidak berubah.

Berkas pendaftar tidak pernah ditampilkan di halaman publik, sehingga pemindahan ini
tidak mengubah apa pun yang dilihat pengunjung. Folder `storage/app/public/spmb` masih
kosong, jadi tidak ada berkas lama yang perlu diangkut.

### 1.5 Akses panel

Kolom `is_admin` bertipe boolean dengan nilai bawaan `false` pada tabel `users`. Model
`User` mengimplementasikan `FilamentUser` dengan `canAccessPanel()` yang mengembalikan
`$this->is_admin`. Nilai bawaan `false` disengaja: bila kelak ada fitur yang membuat
baris user secara tidak sengaja, akun itu tidak otomatis dapat masuk panel.

Akun admin tidak dapat dibuat lewat peramban — tidak ada halaman registrasi, dan tidak
boleh ada. Pembuatan dilakukan lewat perintah:

```
php artisan spmb:admin {email} [--nama=] [--sandi=]
```

Bila surel belum terdaftar, perintah membuat akun baru dengan `is_admin` bernilai
`true`. Bila sudah ada, perintah mengganti sandinya dan memastikan `is_admin` menyala.
Tanpa `--sandi`, perintah membangkitkan sandi acak dan mencetaknya sekali ke layar.
Ini sekaligus menjadi jalan pemulihan bila panitia lupa sandi. Karena Terminal/SSH tersedia di paket hosting,
perintah ini dapat dijalankan langsung.

Jalur cadangan bila suatu saat Terminal tidak tersedia: buat Cron Job sekali jalan
berisi perintah tersebut, jalankan, lalu hapus cronnya. Alternatif terakhir adalah
menyisipkan baris user lewat phpMyAdmin memakai hash sandi yang dicetak perintah ini.

### 1.6 Rem pada formulir publik

Dua lapis, tanpa captcha.

**Throttle.** `POST /spmb/daftar` dibatasi 30 kiriman per jam per IP; `POST /kontak`
dibatasi 5 per jam. Angka 30 dipilih agar panitia dapat membantu mendaftarkan banyak
siswa sekaligus dari satu komputer sekolah tanpa memblokir dirinya sendiri, sambil tetap
menghentikan skrip yang mengirim ratusan.

**Honeypot.** Satu isian tersembunyi yang harus tetap kosong, ditambah pemeriksaan waktu
isi minimal. Waktu render formulir dikirim sebagai nilai bertanda tangan (`encrypt()`)
di kolom tersembunyi kedua, lalu dibandingkan saat kiriman masuk; kiriman di bawah lima
detik ditolak. Nilai bertanda tangan dipakai agar batas waktunya tidak dapat dipalsukan
dari sisi peramban. Manusia mengisi empat langkah dalam beberapa menit; bot mengirim
seketika.

Captcha sengaja tidak dipakai. Ia menambah ketergantungan pihak ketiga, memperlambat
halaman, dan menyulitkan orang tua yang mengisi dari ponsel lama, sementara ancaman
sebenarnya di sini hanyalah bot pemindai formulir.

### 1.7 Cadangan dan pemulihan

Halaman baru di panel: **Cadangan Data**. Panitia memilih tahun ajaran — bawaannya tahun
aktif — lalu mengunduh. Tersedia dua pilihan.

**Cadangan ringkas** berisi `pendaftar.xlsx` (memakai ulang `RegistrantsDapodikExport`),
`pendaftar.json`, dan `INFO.txt`. Ukurannya ratusan kilobyte dan selesai dalam hitungan
detik.

**Cadangan lengkap** berisi data ditambah seluruh berkas unggahan tahun tersebut,
tersusun per kode pendaftaran.

Pemisahan ini bukan soal kerapian melainkan kenyataan shared hosting. Cadangan lengkap
untuk 108 siswa berukuran sekitar 300 MB dan berisiko menabrak `max_execution_time`.
Cadangan ringkas cukup ringan untuk dijalankan tiap minggu tanpa berpikir, dan justru
inilah yang melindungi dari bahaya paling mungkin terjadi: salah hapus atau salah ubah
status. Cadangan lengkap dipakai sekali di akhir tiap gelombang.

`pendaftar.json` disertakan di samping Excel karena Excel merusak data: NIK 16 digit
berubah menjadi notasi ilmiah, nomor HP kehilangan angka nol di depan, tanggal berubah
format. JSON menyimpan nilai apa adanya; Excel untuk dibaca manusia.

Tiga penyesuaian teknis agar tidak jebol di shared hosting:

- Zip ditulis ke disk secara bertahap, tidak dirakit di memori.
- Berkas yang sudah terkompresi (JPG, PDF) dimasukkan dengan mode simpan tanpa
  kompresi ulang, sehingga beban CPU hampir nol.
- Pengunduhan memakai `response()->download()` yang membaca berkas per potongan.

Berkas sementara ditaruh di `storage/app/tmp` dan dihapus segera setelah terkirim.
Setiap kali halaman dibuka, sisa berkas sementara berumur lebih dari satu jam disapu,
agar kegagalan di tengah jalan tidak diam-diam memakan kuota hosting.

**Pemulihan.** Cadangan yang tidak dapat dipulihkan bukan cadangan. Karena itu
disertakan perintah:

```
php artisan spmb:pulihkan-cadangan cadangan-2026-2027.zip
```

Perintah membaca `pendaftar.json` dan mengembalikan berkasnya. Pencocokan dilakukan per
`registration_code`. Kode yang belum ada di database dimasukkan; kode yang sudah ada
dilewati, kecuali perintah dijalankan dengan penanda `--timpa` yang eksplisit — barulah
barisnya diperbarui dan berkasnya ditulis ulang. Sebelum menulis apa pun, perintah
menampilkan ringkasan berapa yang akan dimasukkan, dilewati, dan ditimpa, untuk
dikonfirmasi. Seluruh proses dibungkus transaksi.

Cakupan tombol ini khusus data SPMB per tahun ajaran, **bukan** cadangan seluruh situs.
Berita, galeri, dan pengaturan tidak ikut; itu ranah backup bawaan Niagahoster yang
beroperasi di tingkat server. Yang ditambahkan di sini adalah jaring pengaman untuk data
yang paling tidak tergantikan, dalam bentuk yang dipegang sekolah sendiri.

## Tahap 2 — menyusul setelah sistem berjalan

### 2.1 Empat cetakan

Seluruhnya PDF lewat dompdf yang sudah terpasang, tanpa ketergantungan baru.

**Daftar hadir seleksi.** Dipilih per gelombang, memakai `registration_wave_id` dari
tahap 1. Kop sekolah, judul, tahun ajaran dan nama gelombang, lalu tabel berisi nomor,
kode pendaftaran, nama, asal sekolah, jurusan, dan satu kolom tanda tangan yang
dikosongkan. Ditutup baris tempat-tanggal dan tanda tangan panitia.

**Pengumuman kelulusan.** Hanya pendaftar berstatus diterima, dikelompokkan per jurusan.
Tersedia isian nomor surat yang diketik panitia saat mencetak, karena penomoran surat
mengikuti tata usaha sekolah dan tidak boleh ditebak sistem. Ditutup tanda tangan kepala
sekolah.

**Kartu peserta massal.** Mencetak 108 kartu sekaligus berisi 108 gambar QR berisiko
menghabiskan memori dompdf di shared hosting. Dua penyesuaian: QR dibuat sebagai SVG
sebaris alih-alih PNG — jauh lebih ringan dan sudah didukung
`simplesoftwareio/simple-qrcode` — dan pencetakan dipilih **per jurusan**, yang dengan
kuota 36 per jurusan secara alami memecah beban menjadi tiga berkas. Dua kartu per
halaman A4 dengan garis potong.

Kolom `program_id` bersifat nullable, sehingga pendaftar yang jurusannya kosong tidak
akan masuk ke berkas mana pun bila pemilihannya hanya per jurusan. Karena itu daftar
pilihan menyertakan satu entri tambahan, "Belum memilih jurusan", agar tidak ada
pendaftar yang luput dicetak.

**Formulir pendaftaran per siswa.** Aksi pada tiap baris tabel. Seluruh data satu
pendaftar dalam tata letak formulir resmi, dengan tempat tanda tangan orang tua dan
panitia, untuk diarsipkan di map fisik.

### 2.2 Jejak audit perubahan status

Tabel `registrant_status_logs` berisi `registrant_id`, `user_id`, `dari`, `ke`,
`catatan`, dan `created_at`. Diisi otomatis oleh observer pada `Registrant` setiap kali
kolom `status` berubah — bukan dipanggil manual dari controller, agar tidak ada jalur
yang terlewat. Ditampilkan sebagai riwayat di halaman lihat pendaftar.

Lingkupnya sengaja sempit: hanya perubahan status, bukan setiap kolom. Paket pencatat
aktivitas penuh berarti menambah ketergantungan dan menyimpan jauh lebih banyak baris,
sementara sengketa yang benar-benar mungkin terjadi hanya satu jenis — orang tua
menanyakan mengapa anaknya ditolak dan kapan keputusan itu dibuat.

### 2.3 Daftar pendaftar menyaring tahun aktif

Penyaring `academic_year_id` pada tabel pendaftar diberi nilai bawaan tahun yang sedang
aktif. Saat ini bawaannya menampilkan semua tahun sehingga angkatan lama dan baru
tercampur di layar. Panitia tetap dapat mengganti pilihan untuk melihat angkatan lama.

### 2.4 Perintah buka tahun ajaran baru

```
php artisan spmb:tahun-baru "2027/2028" [--salin-gelombang]
```

Satu perintah menggantikan rangkaian klik yang rawan terlupa. Urutannya: mengunci tahun
aktif saat ini, membuat tahun baru dan menandainya aktif — hook pada bagian 1.2 otomatis
menonaktifkan yang lama — lalu menyalin susunan gelombang tahun sebelumnya sebagai
rancangan awal bila diminta.

Dua penjagaan: perintah menolak jalan bila nama tahun sudah ada, dan selalu menampilkan
ringkasan apa yang akan terjadi untuk dikonfirmasi sebelum menulis apa pun. Pendaftaran
tidak langsung dibuka — `spmb_open` tetap mati dan harus dinyalakan secara sadar dari
panel setelah gelombang dan kuota diperiksa.

Jurusan tidak disalin karena tabel `programs` tidak terikat tahun ajaran; kuota per
jurusan berlaku lintas tahun.

## Penanganan galat

**Tahun terkunci.** `TahunAjaranTerkunciException` dibuat sebagai exception domain yang
merender dirinya sendiri. Di panel menjadi notifikasi yang menyebut nama tahun dan cara
membuka kuncinya; di formulir publik menjadi pengalihan dengan pesan. Bukan halaman
error 500.

**NIK ganda.** Ditangani dua lapis. Lapis pertama pada `StoreRegistrantRequest` dengan
aturan unik yang dibatasi tahun ajaran aktif, sehingga orang tua mendapat pesan di bawah
kolom NIK beserta tautan ke halaman cek status. Lapis kedua adalah indeks unik di
database, yang hanya terpicu bila dua kiriman datang bersamaan; `QueryException` dengan
kode 23000 ditangkap dan diubah menjadi pesan yang sama. Validasi untuk manusia, indeks
untuk balapan.

**Kegagalan tulis berkas.** `SpmbController::store()` saat ini menulis berkas di dalam
`DB::transaction`. Bila penulisan gagal di tengah — misalnya kuota disk penuh —
transaksi berguling balik dan barisnya hilang, tetapi berkas yang sudah terlanjur
ditulis tertinggal di disk sebagai sampah tanpa pemilik. Rancangan ini mengumpulkan path
yang sudah ditulis lalu menghapusnya bila transaksi gagal.

**Throttle dan honeypot.** Batas terlampaui menampilkan halaman 429 berbahasa Indonesia,
bukan bawaan Laravel. Honeypot yang terpicu dicatat ke log lalu menampilkan galat
validasi biasa — sengaja tidak berpura-pura berhasil, karena pengisian otomatis peramban
dapat mengisi kolom tersembunyi dan pendaftaran orang sungguhan tidak boleh hilang
diam-diam.

**Cadangan gagal.** Berkas zip separuh jadi dihapus, dan penyebabnya ditampilkan apa
adanya kepada panitia.

## Pengujian

Seluruhnya otomatis, gaya PHPUnit mengikuti berkas uji yang sudah ada, di atas SQLite
memori. Saat ini terdapat 52 tes; rancangan ini menambah kira-kira 25.

Tahap 1:

- Dokumen ditolak tanpa login dan dapat diunduh setelah login.
- Akun dengan `is_admin` bernilai `false` ditolak masuk panel.
- Kiriman ke-31 ke formulir SPMB dalam satu jam terkena batas; kiriman ke-6 ke formulir
  kontak juga.
- Honeypot terisi tidak menyimpan baris.
- NIK sama pada tahun sama ditolak; NIK sama pada tahun berbeda diterima.
- Pendaftar yang dihapus masih ada dengan `deleted_at`, dan berkasnya tidak ikut lenyap.
- Mengubah pendaftar dari tahun terkunci melempar exception; membuka kunci
  mengembalikan kemampuannya.
- Menandai satu tahun aktif otomatis menonaktifkan tahun lain.
- `registration_wave_id` terisi sesuai gelombang yang sedang berjalan.
- Zip cadangan berisi berkas yang dijanjikan, baik mode ringkas maupun lengkap.
- Pemulihan dari zip mengembalikan data, dan menolak menimpa tanpa `--timpa`.
- Kegagalan tulis berkas tidak meninggalkan pendaftar separuh jadi maupun berkas tanpa
  pemilik.

Tahap 2:

- Tiap cetakan merespons PDF dan memuat nama yang benar.
- Kartu massal per jurusan hanya berisi jurusan tersebut.
- Mengubah status menghasilkan satu baris log dengan nilai dari/ke dan penggunanya;
  mengubah kolom lain tidak menghasilkan log.
- Penyaring tahun terisi tahun aktif.
- `spmb:tahun-baru` mengunci tahun lama, membuat tahun baru aktif, menolak nama
  duplikat, dan membiarkan `spmb_open` tetap mati.

## Daftar periksa sebelum sistem dipakai

Hal-hal berikut hanya terbukti di server sungguhan dan tidak dapat diuji otomatis.

- [ ] `APP_DEBUG=false` dan `APP_ENV=production` pada `.env` server. Berkas
      `.env.example` saat ini masih `APP_DEBUG=true`; bila terbawa ke hosting, setiap
      galat akan menampilkan isi konfigurasi kepada pengunjung.
- [ ] Versi PHP di Niagahoster minimal 8.1.
- [ ] SMTP cPanel terisi, agar tautan reset sandi sampai. `.env.example` masih menunjuk
      `mailpit` untuk pengembangan.
- [ ] `php artisan storage:link` dijalankan. Berkas SPMB tidak lagi membutuhkannya,
      tetapi foto guru, galeri, dan gambar berita masih.
- [ ] Akun admin dibuat lewat `php artisan spmb:admin`.
- [ ] Satu cadangan lengkap diunduh di server sungguhan dan waktunya diukur. Bila
      melampaui batas eksekusi, pencetakan dipecah per gelombang.
- [ ] Cadangan tersebut dipulihkan di lingkungan uji. Rancangan ini menjanjikan
      pemulihan bekerja; janji itu harus dibuktikan sekali sebelum sistem dipercaya
      menyimpan data sungguhan.

## Keputusan yang sengaja tidak diambil

**Sistem peran dan hak akses.** Hanya ada satu pengguna panel. Membangun peran berarti
menambah tabel, Policy, dan pengujian untuk pembedaan yang tidak dipakai siapa pun.

**Tabel arsip terpisah.** Memindahkan angkatan lama berarti menduplikasi seluruh skema
dan menggandakan tempat bug dapat muncul, sementara pemisahan antar angkatan sudah
terjawab oleh `academic_year_id` yang berindeks.

**Penghapusan berkas otomatis.** Volume data terlalu kecil untuk memerlukannya, dan
penghapusan otomatis akan bertabrakan dengan kunci tahun.

**Cadangan terjadwal lewat cron.** Ditunda sampai tombol manual terbukti berjalan.
Cadangan yang diam-diam tidak jalan lebih berbahaya daripada tidak punya cadangan, sebab
orang merasa aman.

**Captcha.** Honeypot dan throttle memadai untuk ancaman yang nyata di sini.

**Pencatat aktivitas penuh.** Hanya perubahan status yang berpotensi disengketakan.

**Berita acara hasil seleksi dan rekap per jurusan.** Tidak dipakai panitia.

**Kuota jurusan per tahun ajaran.** Tabel `programs` tidak terikat tahun. Bila kelak
sekolah menginginkannya, itu perubahan tersendiri di luar rancangan ini.
