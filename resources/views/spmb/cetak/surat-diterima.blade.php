<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Diterima — {{ $p->registration_code }}</title>
    <style>
        {{--
            Sebelumnya sekolah cuma punya "Pengumuman Kelulusan" (daftar nama per
            jurusan) — tidak ada surat resmi PERSONAL per siswa diterima, padahal
            keluarga sering butuh itu buat syarat administrasi lain (pindah sekolah
            asal, pengajuan KIP, dst). Gaya sama seperti formulir-pendaftaran.blade.php.

            Struktur badan surat direvisi total (2026-08-12) niru POLA (bukan isi —
            user tegas bilang itu cuma contoh format) dari surat keterangan resmi
            asli yang dikirim user: sekarang ada blok "Nama/Jabatan" penanda tangan
            terpisah SEBELUM "Menerangkan bahwa", baru identitas siswa — bukan
            langsung 1 kalimat gabung seperti versi sebelumnya. Ukuran font & jarak
            spasi tiap bagian juga persis spek yang dikasih user (semua dalam pt).
        --}}
        @page { margin: 1.5cm; }
        body { margin: 0; font-family: "Times New Roman", serif; color: #000000; font-size: 11.5pt; line-height: 1.15; }

        {{-- 1. Judul & nomor surat --}}
        h1 { font-size: 13pt; font-weight: bold; text-align: center; text-transform: uppercase; text-decoration: underline; margin: 20pt 0 0 0; line-height: 1.1; }
        .nomor { text-align: center; font-size: 11.5pt; font-weight: normal; margin: 2pt 0 0 0; }

        {{-- 2 & 4. Paragraf pembuka / kalimat transisi --}}
        .pembuka { font-size: 11.5pt; margin: 14pt 0 0 0; }
        .transisi { font-size: 11.5pt; margin: 14pt 0 0 0; }

        {{-- 3 & 5. Tabel identitas (penandatangan & siswa) — rata kiri, titik dua sejajar --}}
        table.identitas { border-collapse: collapse; margin: 6pt 0 0 24pt; }
        table.identitas td { padding: 0 0 3pt 0; vertical-align: top; font-size: 11.5pt; line-height: 1.15; }
        table.identitas td.label { width: 170px; }
        table.identitas td.titik { width: 12px; }
        table.identitas td.isi { font-weight: normal; }

        {{-- 6. Paragraf substansi — rata kiri-kanan (diminta user, sama seperti penutup). --}}
        .substansi { font-size: 11.5pt; line-height: 1.3; margin: 14pt 0 14pt 0; text-align: justify; }

        {{-- 7. Paragraf penutup — rata kiri-kanan --}}
        .penutup { font-size: 11.5pt; line-height: 1.15; text-align: justify; margin: 0; }

        {{-- 8. Kaki surat — kanan bawah --}}
        .footer { margin-top: 24pt; width: 100%; }
        .footer td { border: none; vertical-align: top; font-size: 11.5pt; }
        .footer .blok-ttd { width: 28%; text-align: left; }
        .footer .nama-ttd { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    @include('spmb.cetak.partials.kop', ['namaSekolah' => $namaSekolah, 'alamatSekolah' => $alamatSekolah])

    {{-- 1. Judul & Nomor Surat --}}
    <h1>Surat Keterangan Diterima</h1>
    <div class="nomor">Nomor : {{ $nomorSurat }}</div>

    {{-- 2. Paragraf pembuka --}}
    <p class="pembuka">Yang bertanda tangan di bawah ini :</p>

    {{-- 3. Identitas penandatangan --}}
    <table class="identitas">
        <tr>
            <td class="label">Nama</td>
            <td class="titik">:</td>
            <td class="isi">{{ strtoupper(\App\Models\SiteSetting::get('kepala_sekolah_nama', '')) }}</td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td class="titik">:</td>
            <td class="isi">Kepala Sekolah</td>
        </tr>
    </table>

    {{-- 4. Kalimat transisi --}}
    <p class="transisi">Menerangkan bahwa :</p>

    {{-- 5. Identitas siswa --}}
    <table class="identitas">
        <tr>
            <td class="label">Nama Lengkap</td>
            <td class="titik">:</td>
            <td class="isi">{{ $p->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td class="titik">:</td>
            <td class="isi">{{ trim($p->tempat_lahir.', '.$p->tanggal_lahir?->translatedFormat('d F Y')) }}</td>
        </tr>
        <tr>
            <td class="label">Asal Sekolah</td>
            <td class="titik">:</td>
            <td class="isi">{{ $p->asal_sekolah }}</td>
        </tr>
        <tr>
            <td class="label">Kode Pendaftaran</td>
            <td class="titik">:</td>
            <td class="isi">{{ $p->registration_code }}</td>
        </tr>
    </table>

    {{-- 6. Paragraf substansi --}}
    <p class="substansi">
        Nama tersebut di atas benar telah dinyatakan <strong>DITERIMA</strong> sebagai peserta didik baru
        di {{ $namaSekolah }} pada program keahlian <strong>{{ strtoupper($p->program?->name ?? '') }}</strong>,
        tahun ajaran <strong>{{ $p->academicYear?->name }}</strong>, melalui jalur Seleksi Penerimaan
        Murid Baru (SPMB) yang diselenggarakan sekolah ini.
    </p>

    {{-- 7. Paragraf penutup --}}
    <p class="penutup">
        Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
    </p>

    {{-- 8. Kaki surat --}}
    <table class="footer">
        <tr>
            <td style="width: 72%;"></td>
            <td class="blok-ttd">
                Kediri, {{ now()->translatedFormat('d F Y') }}<br>
                Kepala Sekolah,<br><br><br><br>
                <span class="nama-ttd">{{ \App\Models\SiteSetting::kepalaSekolahTtd() }}</span>
            </td>
        </tr>
    </table>
</body>
</html>
