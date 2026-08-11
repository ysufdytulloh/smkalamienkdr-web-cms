# Rencana: Redesign Frontend Publik SMK Al-Amien

Branch: `claude/redesign-fe-modern`
Runner: host (PHP 8.4.23, Node 26.6.0) — Sail tidak dipakai di project ini.

## Tujuan

Menulis ulang seluruh tampilan publik (21 halaman) dengan satu bahasa desain yang konsisten,
dan menyelesaikan alur SPMB dari landing sampai kartu peserta yang bisa dicetak.

Kondisi awal: 8 view berukuran 0 byte (gallery, contact, pages/show, dan 5 view SPMB), 8 jenis
data sudah ada di admin tapi belum punya halaman publik, dan token warna di `tailwind.config.js`
masih memuat empat skala yang saling bertabrakan.

## Sistem desain yang disepakati

### Warna

| Token | Hex | Peran |
|---|---|---|
| `emerald-950` | `#012B1E` | footer, blok solid, hero pekat |
| `emerald-900` | `#023B2A` | blok solid sekunder |
| `emerald-700` | `#046C4E` | brand utama, tombol, tautan |
| `emerald-500` | `#10906B` | hover |
| `emerald-100` | `#DDF0E8` | chip, latar lembut |
| `lime-500` | `#FFD23F` | aksen — hanya isian, penanda, garis bawah |
| `lime-700` | `#B88700` | versi teks dari aksen (kontras aman di latar terang) |
| `kabut` | `#F7F9F8` | latar section |
| `grafit` | `#101413` | teks utama |
| `baja` | `#6B7A72` | label, keterangan |
| `garis` | `#E2E8E5` | border, grid blueprint |
| `pita` | `#C1272D` | status dan peringatan saja |

Aturan tegas: `#FFD23F` di atas putih hanya mencapai kontras 1.5:1, jadi tidak pernah dipakai
sebagai warna teks. Teks di atas bidang kuning selalu `grafit`.

### Tipografi

- Display: **Outfit** — 700 untuk H1 (tracking -2.5%), 600 untuk H2 (tracking -1.5%)
- Body: **Inter Tight** — 400/500, 17px, leading 1.65
- Data: **JetBrains Mono** — 500, uppercase, tracking +8%, dipakai untuk kode pendaftaran,
  kode jurusan, angka statistik, dan label eyebrow

Ketiganya tersedia di Google Fonts. Dimuat lewat satu tag `<link>` dengan `preconnect`, subset latin.

### Bentuk dan ritme

- Radius kartu 12px, bukan 20–24px. Presisi, bukan ramah-bulat.
- Kartu memakai border 1px `garis`; bayangan hanya muncul saat hover.
- Grid 12 kolom, kontainer maksimum 1280px, gutter 24px.
- Urutan latar antar section: putih → kabut → emerald-950 solid → putih.
- Grid blueprint 1px opacity 6% hanya di hero dan satu section penutup, memudar ke bawah.

### Signature: Kartu Peserta

Satu objek yang diulang, bukan efek yang berserak.

`Registrant::generateCode()` sudah menghasilkan kode nyata. Kode itu diperlakukan sebagai objek fisik:

1. Beranda — kartu tampil miring tipis di hero, berfungsi sebagai pintu masuk SPMB
2. Form daftar — kartu di samping terisi mengikuti ketikan pengguna
3. Halaman sukses dan cek status — kartu menjadi hasil akhir yang siap dicetak
4. Seluruh situs — strip emerald, blok mono, dan garis potong dipakai ulang di kartu jurusan,
   kartu guru, dan kartu prestasi

## Daftar 21 halaman

| # | Route | View | Status awal |
|---|---|---|---|
| 1 | `/` | `home` | ditulis ulang |
| 2 | `/profil/{slug}` | `profil.show` | ditulis ulang |
| 3 | `/program` | `programs.index` | ditulis ulang |
| 4 | `/program/{slug}` | `programs.show` | ditulis ulang |
| 5 | `/berita` | `posts.index` | ditulis ulang |
| 6 | `/berita/{slug}` | `posts.show` | ditulis ulang |
| 7 | `/galeri` | `gallery.index` | **kosong** |
| 8 | `/kontak` | `contact.show` | **kosong** |
| 9 | `/guru` | `teachers.index` | baru |
| 10 | `/fasilitas` | `facilities.index` | baru |
| 11 | `/ekstrakurikuler` | `extracurriculars.index` | baru |
| 12 | `/prestasi` | `achievements.index` | baru |
| 13 | `/alumni` | `alumni.index` | baru |
| 14 | `/agenda` | `agendas.index` | baru |
| 15 | `/pengumuman` | `announcements.index` | baru |
| 16 | `/unduhan` | `downloads.index` | baru |
| 17 | `/spmb` | `spmb.index` | **kosong** |
| 18 | `/spmb/daftar` | `spmb.create` | **kosong** |
| 19 | `/spmb/sukses/{kode}` | `spmb.success` | **kosong** |
| 20 | `/spmb/cek` | `spmb.check` | **kosong** |
| 21 | `/spmb/kartu/{kode}` | `spmb.card` | **kosong** |

Agenda dan pengumuman memakai pola buka-di-tempat dengan anchor, bukan halaman detail terpisah.
Keduanya bisa dinaikkan jadi halaman detail nanti kalau dibutuhkan untuk berbagi tautan.

---

## Batch 0 — Lingkungan kerja

Tujuan: bisa melihat hasil di browser tanpa menyentuh data yang sudah ada.

1. Salin `.env.example` menjadi `.env`, jalankan `php artisan key:generate`
2. Arahkan database ke SQLite lokal di dalam worktree (`database/redesign.sqlite`), **bukan** ke
   MySQL `smkalamien` milik repo utama — supaya seeder demo tidak menyentuh data asli
3. `composer install` dan `npm install`
4. Buat `.claude/launch.json` untuk menjalankan Vite dan `php artisan serve`
5. Buang pemuatan Alpine ganda: saat ini `layouts/app.blade.php` memuat Alpine dari CDN sementara
   `package.json` juga memasang paket npm-nya. Pertahankan yang npm, buang tag CDN.

Checkpoint: `php artisan serve` menyala dan halaman beranda lama masih terbuka tanpa galat.

## Batch 1 — Data contoh

Tanpa isi, tidak ada yang bisa dinilai secara visual. Ini dikerjakan lebih dulu, bukan belakangan.

1. Buat factory untuk `Program`, `Post`, `PostCategory`, `Page`, `Teacher`, `Facility`,
   `Extracurricular`, `Achievement`, `Alumni`, `Agenda`, `Announcement`, `Download`, `Gallery`,
   `Partner`, `Slider`, `AcademicYear`, `RegistrationWave`, `Registrant`
2. Tulis `DemoContentSeeder` berisi isi berbahasa Indonesia yang masuk akal: enam kompetensi
   keahlian, guru, prestasi, alumni beserta tempat kerjanya
3. Tulis `SiteSettingSeeder` untuk angka dan identitas sekolah
4. Daftarkan keduanya di `DatabaseSeeder`, jalankan `php artisan migrate --seed`

Checkpoint: setiap tabel terisi, `php artisan tinker` bisa mengambil datanya.

## Batch 2 — Fondasi desain

1. Tulis ulang `tailwind.config.js`: hapus skala teal `primary` dan skala `red` bawaan, ganti
   dengan token yang disepakati di atas. Tambahkan `fontFamily` untuk `display`, `sans`, dan `mono`.
2. Perbarui `resources/css/app.css`: variabel CSS, skala tipografi, gaya fokus keyboard yang
   terlihat, penghormatan `prefers-reduced-motion`, dan kelas utilitas grid blueprint.
3. Tulis ulang `layouts/app.blade.php`: pemuatan tiga font, slot meta SEO, lewati-ke-konten.
4. Tulis ulang `components/logo.blade.php` — saat ini memakai gaya sebaris dan menunjuk berkas
   `images/ugoiki.png` yang tidak ada di `public/images/`. Ganti ke kelas Tailwind dengan
   penanda teks sebagai cadangan sampai berkas logo asli tersedia.

Checkpoint: `npm run build` bersih, halaman lama memakai font dan warna baru.

## Batch 3 — Komponen bersama

Semua sebagai komponen Blade di `resources/views/components/`:

| Komponen | Isi |
|---|---|
| `section-head` | eyebrow mono, judul Outfit, deskripsi opsional |
| `btn` | varian solid emerald, garis, dan kuning |
| `card` | kartu dasar dengan bahasa visual kartu peserta |
| `peserta-card` | kartu SPMB — varian statis, hidup, dan cetak |
| `blueprint` | latar grid teknis |
| `stat` | angka mono besar dengan label |
| `chip` | penanda kecil |
| `breadcrumb` | jejak navigasi |
| `pagination` | penomoran halaman |
| `empty-state` | tampilan saat data kosong, selalu mengandung satu ajakan tindakan |
| `figure` | gambar dengan bingkai blueprint |
| `prose` | pembungkus tipografi untuk isi dari editor |

Lalu tulis ulang `partials/navbar.blade.php` dan `partials/footer.blade.php`. Navbar perlu menampung
16 tautan, jadi memakai menu bertingkat: Profil, Akademik, Informasi, Kontak, ditambah tombol
Daftar SPMB yang selalu terlihat. Versi ponsel memakai panel geser.

Checkpoint: buat halaman percobaan yang menampilkan semua komponen, ambil tangkapan layar,
periksa di lebar 375px dan 1440px.

## Batch 4 — Beranda

Susunan section:

1. Hero — judul, kalimat pendukung, dua tombol, tiga angka mono, foto praktik berbingkai
   blueprint, kartu peserta miring di sudut
2. Enam kompetensi keahlian — kartu jurusan dengan kode mono dan kuota
3. Alasan memilih — tiga poin, tanpa ikon generik
4. Prestasi terbaru
5. Berita terbaru — tiga kartu
6. Agenda mendatang
7. Alumni pilihan beserta tempat kerjanya
8. Mitra industri
9. Ajakan daftar SPMB di atas blok emerald pekat

Perbaikan sekalian: `HomeController` saat ini menetapkan `'siswa' => 300` secara langsung di kode.
Pindahkan ke `SiteSetting` supaya bisa diubah dari admin.

Checkpoint: tangkapan layar penuh di ponsel dan desktop, tidak ada gulungan mendatar.

## Batch 5 — Halaman konten

1. `/profil/{slug}` — isi dari editor dalam pembungkus `prose`, daftar isi menempel di samping
2. `/program` — kisi enam jurusan
3. `/program/{slug}` — sampul, deskripsi, prospek kerja, kuota, ajakan daftar
4. `/berita` — kisi berita, saring kategori, penomoran halaman
5. `/berita/{slug}` — artikel, penulis, jumlah dibaca, berita terkait
6. `/galeri` — kisi rapat, saring kategori, lihat besar dengan navigasi papan tombol
7. `/kontak` — form, peta, informasi kontak, penanganan galat yang jelas

Checkpoint: tiap route mengembalikan 200 dan tangkapan layar sudah diperiksa.

## Batch 6 — Delapan halaman baru

1. Tambahkan 8 route ke `routes/web.php`
2. Buat 8 controller invokable ringkas — pengambilan data saja, tanpa logika bisnis
3. Tulis 8 view sesuai bentuk datanya:
   - Guru: kisi kartu, dikelompokkan per jabatan
   - Fasilitas: susunan berselang gambar dan teks
   - Ekstrakurikuler: kartu dengan jadwal
   - Prestasi: dikelompokkan per tahun, dengan penanda tingkat lomba
   - Alumni: kartu berisi tempat kerja dan testimoni
   - Agenda: daftar berurutan tanggal, memisahkan yang akan datang dan yang sudah lewat
   - Pengumuman: daftar buka-di-tempat, yang dipin naik ke atas
   - Unduhan: daftar berkas dengan kategori dan penghitung unduhan

Checkpoint: 8 route mengembalikan 200, tampilan saat data kosong sudah diperiksa.

## Batch 7 — Sistem SPMB

Bagian terpenting. Semua view-nya masih kosong.

1. `/spmb` — jadwal gelombang, kuota per jurusan, alur pendaftaran, syarat berkas, tanya jawab
2. `/spmb/daftar` — form empat langkah dengan Alpine:
   - Langkah 1 pilihan jurusan, 2 data diri, 3 data orang tua, 4 unggah berkas
   - Kartu peserta di samping terisi mengikuti ketikan
   - Isian tersimpan di `localStorage`, dibersihkan setelah berhasil dikirim
   - Pemeriksaan isian per langkah di sisi peramban, pemeriksaan penuh tetap di sisi server
   - Pratinjau berkas dan penjelasan batas ukuran sebelum diunggah
3. `/spmb/sukses/{kode}` — kartu peserta, tombol cetak, tautan grup WhatsApp, langkah berikutnya
4. `/spmb/cek` — masukkan kode, tampilkan status beserta arti tiap status
5. `/spmb/kartu/{kode}` — kartu PDF memakai dompdf dengan QR dari simple-qrcode.
   Ini mengganti `// TODO: generate PDF (Fase 5)` di `SpmbController.php:159`.

Pindahkan aturan validasi dari `SpmbController::store` ke `StoreRegistrantRequest` sekalian —
saat ini 30-an aturan menumpuk di dalam controller.

Checkpoint: satu putaran penuh dari daftar sampai PDF terunduh, dicoba di lebar ponsel.

## Batch 8 — Pengujian dan mutu

1. Feature test: tiap route mengembalikan 200 dan memuat isi yang diharapkan
2. Feature test SPMB: pendaftaran berhasil, penolakan saat pendaftaran ditutup, cek status
   dengan kode yang benar dan yang salah
3. Unit test: `Registrant::generateCode` menghasilkan kode berurutan tanpa tabrakan
4. `./vendor/bin/pint`
5. `php artisan test`
6. `npm run build`
7. Pemeriksaan aksesibilitas: fokus papan tombol terlihat di semua halaman, kontras teks
   memenuhi AA, gambar punya teks alternatif

## Batch 9 — SEO dan penutup

1. Pasang `artesaos/seotools` di semua halaman — saat ini paketnya terpasang tapi tidak dipakai
   sama sekali
2. Perintah artisan untuk membuat sitemap dengan `spatie/laravel-sitemap`
3. Data terstruktur `EducationalOrganization` di beranda
4. Gambar berbagi tautan untuk berita dan jurusan
5. `robots.txt` diperbarui

## Yang tidak dikerjakan di batch ini

- Notifikasi WhatsApp dan surel ke pendaftar (`SpmbController.php:118`) — butuh keputusan
  penyedia layanan terlebih dulu
- Penataan ulang panel admin Filament — di luar cakupan, hanya sisi publik yang dikerjakan
- `spatie/laravel-medialibrary` — tabel `media` sudah ada tapi belum ada model yang memakainya;
  ditunda sampai desainnya selesai

## Catatan yang perlu ditindaklanjuti

- Berkas logo sekolah belum ada. `public/images/` kosong sementara `components/logo.blade.php`
  menunjuk `images/ugoiki.png`. Sementara memakai penanda teks; perlu berkas asli dari pihak sekolah.
- Foto praktik di bengkel dan lab dibutuhkan untuk hero dan halaman jurusan. Sementara memakai
  bidang penampung dengan pola blueprint, bukan foto stok.
