<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta {{ $registrant->registration_code }}</title>
    <style>
        {{--
            Sebelumnya kartu peserta dicetak di kertas ukuran kecil ala ID card
            (420x620pt) pakai gaya web (strip hijau tua, rounded corner, chip
            berwarna) — beda sendiri dari dokumen cetak lain yang sekarang semua
            A4 + kop resmi + Times New Roman. Direvisi total (2026-08-12) diminta
            user: "dibuat juga seperti cetak A4, sesuaikan sama yang sudah kita
            bangun" — jadi sekarang halaman penuh A4, kop di atas, lalu kotak
            "Kartu Peserta SPMB" bergaya formal (border hitam, bukan warna).
        --}}
        @page { margin: 1.5cm; }
        body { margin: 0; font-family: "Times New Roman", serif; color: #000000; font-size: 11.5pt; }
        h1 { font-size: 13pt; font-weight: bold; text-align: center; text-transform: uppercase; margin: 20pt 0 4pt 0; }
        .sub { text-align: center; font-size: 11.5pt; margin-bottom: 20pt; }

        .kartu { border: 1.5pt solid #000000; padding: 18pt 20pt; }
        .kartu-judul {
            text-align: center; font-size: 12pt; font-weight: bold; text-transform: uppercase;
            border-bottom: 1px solid #000000; padding-bottom: 8pt; margin-bottom: 12pt;
        }
        table.identitas { width: 100%; border-collapse: collapse; }
        table.identitas td { padding: 3pt 0; vertical-align: top; font-size: 11.5pt; }
        table.identitas td.label { width: 140px; }
        table.identitas td.titik { width: 12px; }
        table.identitas td.qr { width: 100px; text-align: center; vertical-align: top; }

        .kode { font-size: 13pt; font-weight: bold; margin-top: 4pt; }
        .status { margin-top: 4pt; font-size: 11pt; font-style: italic; }

        .note { margin-top: 20pt; font-size: 10pt; line-height: 1.5; text-align: justify; }
    </style>
</head>
<body>
    @include('spmb.cetak.partials.kop', ['namaSekolah' => \App\Models\SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'), 'alamatSekolah' => \App\Models\SiteSetting::get('address')])

    <h1>Kartu Peserta SPMB</h1>
    <div class="sub">Tahun Ajaran {{ $registrant->academicYear?->name }}</div>

    <div class="kartu">
        <div class="kartu-judul">Kartu Peserta Seleksi Penerimaan Murid Baru</div>
        <table class="identitas">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="titik">:</td>
                <td>{{ $registrant->nama_lengkap }}</td>
                <td class="qr" rowspan="3">
                    <img src="data:image/png;base64,{{ $qr }}" width="80" height="80" alt="QR kode pendaftaran">
                </td>
            </tr>
            <tr>
                <td class="label">Jurusan Pilihan</td>
                <td class="titik">:</td>
                <td>{{ $registrant->program?->name }} ({{ $registrant->program?->code }})</td>
            </tr>
            <tr>
                <td class="label">Kode Pendaftaran</td>
                <td class="titik">:</td>
                <td>
                    <div class="kode">{{ $registrant->registration_code }}</div>
                    <div class="status">{{ \App\Models\Registrant::statusOptions()[$registrant->status] ?? '' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <p class="note">
        Kartu ini adalah bukti pendaftaran SPMB SMK Al-Amien Kediri. Bawa kartu ini (cetak atau tunjukkan
        di ponsel) saat verifikasi berkas di sekolah. Simpan kode pendaftaran untuk mengecek status
        melalui situs resmi sekolah.
    </p>
</body>
</html>
