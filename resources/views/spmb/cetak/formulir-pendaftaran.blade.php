<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran — {{ $p->registration_code }}</title>
    <style>
        @page { margin: 1.5cm; }
        body { margin: 0; font-family: "Times New Roman", serif; color: #000000; font-size: 11.5pt; }
        h1 { font-size: 13pt; font-weight: bold; text-align: center; text-transform: uppercase; margin: 16pt 0 4pt 0; }
        .sub { text-align: center; font-size: 11.5pt; margin-bottom: 4pt; }
        .kode { text-align: center; font-size: 12pt; font-weight: bold; margin-bottom: 14pt; }
        {{-- Judul bagian gaya polos resmi (abu-abu + border hitam), konsisten sama
             tabel & header dokumen lain, bukan lagi hijau khas web. --}}
        h2 {
            font-size: 10.5pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;
            background-color: #E5E7EB; color: #000000; padding: 5px 10px; margin: 12pt 0 6pt 0;
            border: 1px solid #000000;
        }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3pt 0; vertical-align: top; font-size: 11pt; }
        td.label { width: 34%; }
        td.titik { width: 2%; }
        td.isi { font-weight: normal; }
        .footer { margin-top: 40pt; width: 100%; }
        .footer td { border: none; vertical-align: top; font-size: 11.5pt; }
    </style>
</head>
<body>
    @include('spmb.cetak.partials.kop', ['namaSekolah' => $namaSekolah, 'alamatSekolah' => $alamatSekolah])

    <h1>Formulir Pendaftaran Siswa Baru</h1>
    <div class="sub">Tahun Ajaran {{ $p->academicYear?->name }}</div>
    <div class="kode">{{ $p->registration_code }}</div>

    <h2>Data Siswa</h2>
    <table>
        @php
            $dataSiswa = [
                'Nama lengkap' => $p->nama_lengkap,
                'Tempat, tanggal lahir' => trim($p->tempat_lahir.', '.$p->tanggal_lahir?->translatedFormat('d F Y')),
                'Jenis kelamin' => $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'NIK' => $p->nik,
                'No. KK' => $p->no_kk,
                'NISN' => $p->nisn,
                'Anak ke' => $p->anak_ke,
                'No. akta kelahiran' => $p->no_akta,
                'Asal sekolah' => $p->asal_sekolah,
                'Tahun lulus' => $p->tahun_lulus,
                'Jurusan pilihan' => $p->program?->name,
                'Alamat' => $p->alamat,
                'No. HP' => $p->no_hp,
                'Email' => $p->email,
                'Prestasi' => $p->prestasi,
            ];
        @endphp
        @foreach($dataSiswa as $label => $isi)
            <tr>
                <td class="label">{{ $label }}</td>
                <td class="titik">:</td>
                <td class="isi">{{ $isi ?: '-' }}</td>
            </tr>
        @endforeach
    </table>

    <h2>Data Orang Tua / Wali</h2>
    <table>
        @php
            $dataOrtu = [
                'Nama ibu' => $p->nama_ibu,
                'NIK ibu' => $p->nik_ibu,
                'Pendidikan ibu' => $p->pendidikan_ibu,
                'Pekerjaan ibu' => $p->pekerjaan_ibu,
                'Nama ayah' => $p->nama_ayah,
                'NIK ayah' => $p->nik_ayah,
                'Pendidikan ayah' => $p->pendidikan_ayah,
                'Pekerjaan ayah' => $p->pekerjaan_ayah,
                'No. HP orang tua' => $p->no_hp_ortu,
                'Penghasilan orang tua' => $p->penghasilan_ortu,
                'Alamat orang tua' => $p->alamat_ortu,
            ];
        @endphp
        @foreach($dataOrtu as $label => $isi)
            <tr>
                <td class="label">{{ $label }}</td>
                <td class="titik">:</td>
                <td class="isi">{{ $isi ?: '-' }}</td>
            </tr>
        @endforeach
    </table>

    <h2>Status Pendaftaran</h2>
    <table>
        <tr>
            <td class="label">Status</td>
            <td class="titik">:</td>
            <td class="isi">{{ \App\Models\Registrant::statusOptions()[$p->status] ?? $p->status }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal daftar</td>
            <td class="titik">:</td>
            <td class="isi">{{ $p->submitted_at?->translatedFormat('d F Y H:i') }}</td>
        </tr>
    </table>

    <table class="footer">
        <tr>
            <td style="width: 50%;">
                Orang Tua / Wali<br><br><br><br>
                (........................................)
            </td>
            <td style="width: 50%;">
                Kediri, {{ now()->translatedFormat('d F Y') }}<br>
                Panitia SPMB<br><br><br><br>
                (........................................)
            </td>
        </tr>
    </table>
</body>
</html>
