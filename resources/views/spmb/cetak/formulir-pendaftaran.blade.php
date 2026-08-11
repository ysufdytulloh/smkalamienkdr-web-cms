<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran — {{ $p->registration_code }}</title>
    <style>
        body { margin: 24px; font-family: "DejaVu Sans", sans-serif; color: #16241E; font-size: 11px; }
        .kop { text-align: center; border-bottom: 2px solid #0F4C36; padding-bottom: 10px; margin-bottom: 16px; }
        .kop .nama-sekolah { font-size: 16px; font-weight: bold; color: #0F4C36; }
        .kop .alamat { font-size: 10px; color: #5F7269; margin-top: 2px; }
        h1 { font-size: 13px; text-align: center; text-transform: uppercase; margin: 16px 0 4px 0; }
        .sub { text-align: center; font-size: 11px; color: #5F7269; margin-bottom: 6px; }
        .kode { text-align: center; font-family: "DejaVu Sans Mono", monospace; font-size: 13px; font-weight: bold; color: #0F4C36; margin-bottom: 16px; }
        h2 {
            font-size: 10px; text-transform: uppercase; letter-spacing: 1px;
            background-color: #DCEFE4; color: #0F4C36; padding: 5px 10px; margin: 14px 0 8px 0;
        }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 4px 0; vertical-align: top; }
        td.label { width: 34%; color: #5F7269; }
        td.titik { width: 2%; color: #5F7269; }
        td.isi { font-weight: bold; }
        .footer { margin-top: 50px; width: 100%; }
        .footer td { border: none; text-align: center; vertical-align: top; padding-top: 40px; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="nama-sekolah">{{ $namaSekolah }}</div>
        @if($alamatSekolah)
            <div class="alamat">{{ $alamatSekolah }}</div>
        @endif
    </div>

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
