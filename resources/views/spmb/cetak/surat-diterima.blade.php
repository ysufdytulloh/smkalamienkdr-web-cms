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
        --}}
        body { margin: 24px; font-family: "DejaVu Sans", sans-serif; color: #16241E; font-size: 12px; line-height: 1.7; }
        h1 { font-size: 13px; text-align: center; text-transform: uppercase; text-decoration: underline; margin: 20px 0 2px 0; }
        .nomor { text-align: center; font-size: 11px; color: #5F7269; margin-bottom: 24px; }
        .isi p { margin: 0 0 10px 0; text-align: justify; }
        table.data { width: 100%; border-collapse: collapse; margin: 14px 0 16px 24px; width: 92%; }
        table.data td { padding: 3px 0; vertical-align: top; font-size: 12px; }
        table.data td.label { width: 32%; }
        table.data td.titik { width: 2%; }
        table.data td.isi { font-weight: bold; }
        .footer { margin-top: 40px; width: 100%; }
        .footer td { border: none; text-align: center; vertical-align: top; padding-top: 60px; width: 100%; }
        .footer .nama-ttd { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    @include('spmb.cetak.partials.kop', ['namaSekolah' => $namaSekolah, 'alamatSekolah' => $alamatSekolah])

    <h1>Surat Keterangan Diterima</h1>
    <div class="nomor">Nomor: {{ $nomorSurat }}</div>

    <div class="isi">
        <p>
            Yang bertanda tangan di bawah ini, Kepala {{ $namaSekolah }}, dengan ini menerangkan bahwa:
        </p>

        <table class="data">
            <tr>
                <td class="label">Nama lengkap</td>
                <td class="titik">:</td>
                <td class="isi">{{ $p->nama_lengkap }}</td>
            </tr>
            <tr>
                <td class="label">Tempat, tanggal lahir</td>
                <td class="titik">:</td>
                <td class="isi">{{ trim($p->tempat_lahir.', '.$p->tanggal_lahir?->translatedFormat('d F Y')) }}</td>
            </tr>
            <tr>
                <td class="label">Asal sekolah</td>
                <td class="titik">:</td>
                <td class="isi">{{ $p->asal_sekolah }}</td>
            </tr>
            <tr>
                <td class="label">Kode pendaftaran</td>
                <td class="titik">:</td>
                <td class="isi">{{ $p->registration_code }}</td>
            </tr>
        </table>

        <p>
            Nama tersebut di atas benar telah dinyatakan <strong>DITERIMA</strong> sebagai peserta didik baru
            di {{ $namaSekolah }} pada program keahlian <strong>{{ $p->program?->name }}</strong>,
            tahun ajaran <strong>{{ $p->academicYear?->name }}</strong>, melalui jalur Seleksi Penerimaan
            Murid Baru (SPMB) yang diselenggarakan sekolah ini.
        </p>

        <p>
            Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    <table class="footer">
        <tr>
            <td>
                Kediri, {{ now()->translatedFormat('d F Y') }}<br>
                Kepala {{ $namaSekolah }}<br><br><br><br>
                <span class="nama-ttd">(........................................)</span>
            </td>
        </tr>
    </table>
</body>
</html>
