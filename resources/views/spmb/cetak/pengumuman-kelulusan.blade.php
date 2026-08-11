<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pengumuman Kelulusan — {{ $tahun->name }}</title>
    <style>
        body { margin: 24px; font-family: "DejaVu Sans", sans-serif; color: #16241E; font-size: 11px; }
        .kop { text-align: center; border-bottom: 2px solid #0F4C36; padding-bottom: 10px; margin-bottom: 16px; }
        .kop .nama-sekolah { font-size: 16px; font-weight: bold; color: #0F4C36; }
        .kop .alamat { font-size: 10px; color: #5F7269; margin-top: 2px; }
        h1 { font-size: 13px; text-align: center; text-transform: uppercase; margin: 16px 0 2px 0; }
        .sub { text-align: center; font-size: 11px; color: #5F7269; margin-bottom: 4px; }
        .nomor { text-align: center; font-size: 10px; color: #5F7269; margin-bottom: 16px; }
        h2 { font-size: 11px; background-color: #DCEFE4; color: #0F4C36; padding: 6px 10px; margin: 16px 0 6px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #E1EBE5; padding: 6px 8px; text-align: left; }
        th { background-color: #F2FAF6; font-size: 10px; text-transform: uppercase; color: #5F7269; }
        .footer { margin-top: 40px; width: 100%; }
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

    <h1>Pengumuman Kelulusan Penerimaan Siswa Baru</h1>
    <div class="sub">Tahun Ajaran {{ $tahun->name }}</div>
    <div class="nomor">Nomor: {{ $nomorSurat }}</div>

    @forelse($perJurusan as $namaJurusan => $pendaftar)
        <h2>{{ $namaJurusan }} — {{ $pendaftar->count() }} siswa</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 24px;">No</th>
                    <th>Kode Pendaftaran</th>
                    <th>Nama Lengkap</th>
                    <th>Asal Sekolah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftar as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p->registration_code }}</td>
                        <td>{{ $p->nama_lengkap }}</td>
                        <td>{{ $p->asal_sekolah }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @empty
        <p style="text-align:center;">Belum ada pendaftar berstatus diterima pada tahun ajaran ini.</p>
    @endforelse

    <table class="footer">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%;">
                Kediri, {{ now()->translatedFormat('d F Y') }}<br>
                Kepala Sekolah<br><br><br><br>
                (........................................)
            </td>
        </tr>
    </table>
</body>
</html>
