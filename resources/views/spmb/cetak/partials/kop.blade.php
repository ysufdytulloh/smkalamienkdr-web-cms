{{--
    Kop surat resmi dipakai di formulir-pendaftaran, daftar-hadir,
    pengumuman-kelulusan, dan surat-diterima.

    Direvisi (2026-08-12) niru foto surat keterangan resmi asli SMK Al-Amien
    (nomor 114/SMK-AAM/SKP/I/2026), lalu disempurnakan pakai spek teknis
    persis dari user (ukuran font, ukuran logo, line-spacing, ketebalan
    garis) — bukan ditaksir dari foto lagi.

    Font dicampur: baris yayasan sans-serif bold, "SMK AL-AMIEN" (tanpa kata
    "Kediri" — beda dari $namaSekolah yang dipakai apa adanya di tempat
    lain) serif bold, baris detail serif standar.

    Ukuran logo 2,2cm x 2,6cm (proporsional sesuai rasio asli file logo,
    409:602 ~ 0.845, dalam rentang 2,2-2,8cm yang diminta).

    Line-spacing dirapatkan (line-height 1.1, margin antar baris cuma 3pt)
    biar baris-baris kop menyatu jadi satu blok, bukan renggang. Ada jarak
    ~1 baris (8pt) sebelum garis pembatas biar ada "ruang napas".

    Garis pembatas BUKAN lagi 1 elemen "border-bottom: double" (yang
    otomatis bikin 2 garis SAMA tebal) — di sini diminta 2 garis beda tebal
    (atas 2pt, bawah 0.75pt, jarak antara 1.25pt), jadi baliknya ke 2
    elemen terpisah biar ketebalannya bisa diatur independen.

    Logo pakai public/images/logo-surat.jpeg (dikirim user, resolusi lebih
    bersih) — khusus buat dokumen cetak ini, TIDAK mengganti logo navbar
    situs publik (public/images/logo.png), itu tetap dipakai apa adanya.

    Nilai NSS/akreditasi/NPSN/konsentrasi/alamat/website tetap dari
    SiteSetting (bukan hardcode) — cuma tata letak & font yang berubah.

    dompdf tidak dukung flexbox, jadi tata letak logo+teks pakai <table> —
    sama seperti pola yang sudah dipakai di file cetak lain untuk blok tanda
    tangan.

    border:none eksplisit di table DAN tiap td — daftar-hadir.blade.php dan
    pengumuman-kelulusan.blade.php punya aturan global "td { border: 1px solid
    ... }" buat tabel isinya, dan tanpa override ini kop ikut kebawa garis
    kotak yang tidak diinginkan.
--}}
@php
    $yayasan = \App\Models\SiteSetting::get('yayasan', 'Yayasan Pondok Pesantren Al-Amien Kediri');
    $nss = \App\Models\SiteSetting::get('nss');
    $npsn = \App\Models\SiteSetting::get('npsn');
    $akreditasi = \App\Models\SiteSetting::get('akreditasi');
    $konsentrasi = \App\Models\SiteSetting::get('konsentrasi_keahlian');
    $email = \App\Models\SiteSetting::get('email');
    $website = \App\Models\SiteSetting::get('website');
    // Alamat versi ringkas khusus kop surat (beda dari alamat lengkap yang
    // dipakai halaman Kontak/footer) — niru persis foto surat resmi asli.
    // Fallback ke $alamatSekolah kalau admin belum isi field ini.
    $alamatKop = \App\Models\SiteSetting::get('alamat_kop', $alamatSekolah);
    // Judul kop pakai nama sekolah TANPA "Kediri" — beda dari $namaSekolah
    // yang dipakai apa adanya di body surat & tempat lain.
    $judulKop = trim(preg_replace('/\s*Kediri\s*$/i', '', $namaSekolah));
@endphp
<div style="width: 100%; margin-bottom: 12px;">
    <table style="width: 100%; border-collapse: collapse; border: none;">
        <tr>
            <td style="width: 2.87cm; vertical-align: middle; border: none; padding: 0;">
                <img src="{{ public_path('images/logo-surat.jpeg') }}" alt="Lambang" style="width: 2.87cm; height: 3.4cm;">
            </td>
            <td style="vertical-align: middle; text-align: center; border: none; padding: 0; line-height: 1.1;">
                {{-- Baris yayasan: sans-serif bold. --}}
                <div style="font-size: 13pt; font-weight: bold; color: #000000; letter-spacing: 0.3px; font-family: Arial, Helvetica, sans-serif; margin: 0 0 3pt 0;">
                    {{ strtoupper($yayasan) }}
                </div>
                {{-- Nama sekolah (tanpa "Kediri"): serif klasik. --}}
                <div style="font-size: 20pt; font-weight: bold; color: #000000; text-transform: uppercase; font-family: 'Times New Roman', Georgia, serif; margin: 0 0 3pt 0;">
                    {{ $judulKop }}
                </div>
                {{-- Baris detail: serif standar, konsisten sama isi surat di bawah kop. --}}
                @if($nss || $akreditasi || $npsn)
                    <div style="font-size: 10.5pt; font-weight: bold; color: #000000; font-family: 'Times New Roman', serif; margin: 0 0 3pt 0;">
                        @if($nss) NSS : {{ $nss }} @endif
                        @if($akreditasi) &nbsp;&nbsp;STATUS AKREDITASI : {{ $akreditasi }} @endif
                        @if($npsn) &nbsp;&nbsp;NPSN : {{ $npsn }} @endif
                    </div>
                @endif
                @if($konsentrasi)
                    <div style="font-size: 10.5pt; font-weight: bold; color: #000000; font-family: 'Times New Roman', serif; margin: 0;">Konsentrasi Keahlian:</div>
                    <div style="font-size: 10.5pt; color: #000000; font-family: 'Times New Roman', serif; margin: 0 0 3pt 0;">{{ $konsentrasi }}</div>
                @endif
                @if($alamatKop)
                    <div style="font-size: 9.5pt; color: #000000; font-family: 'Times New Roman', serif; margin: 0 0 3pt 0;">{{ $alamatKop }}</div>
                @endif
                @if($email || $website)
                    <div style="font-size: 9.5pt; color: #000000; font-family: 'Times New Roman', serif; margin: 0;">
                        @if($email) Email : <span style="text-decoration: underline;">{{ $email }}</span> @endif
                        @if($website) &nbsp;&nbsp;Website : <span style="text-decoration: underline;">{{ $website }}</span> @endif
                    </div>
                @endif
            </td>
        </tr>
    </table>
    {{-- Jarak ~1 baris sebelum garis pembatas. --}}
    <div style="height: 8pt;"></div>
    {{-- Urutan garis 1 & 2 ditukar (diminta user): sekarang tipis dulu, baru tebal. --}}
    {{-- Garis tipis: 0.75pt. --}}
    <div style="border-top: 0.75pt solid #000000;"></div>
    {{-- Jarak antar garis: 1.25pt. --}}
    <div style="height: 1.25pt;"></div>
    {{-- Garis utama: 2pt, tegas. --}}
    <div style="border-top: 2pt solid #000000;"></div>
    {{-- Garis ketiga (tipis lagi). --}}
    <div style="height: 1.25pt;"></div>
    <div style="border-top: 0.75pt solid #000000;"></div>
</div>
