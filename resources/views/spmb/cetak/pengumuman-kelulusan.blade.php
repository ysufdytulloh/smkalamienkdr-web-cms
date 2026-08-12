<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pengumuman Kelulusan — {{ $tahun->name }}</title>
    <style>
        @page { margin: 1.5cm; }
        body { margin: 0; font-family: "Times New Roman", serif; color: #000000; font-size: 11px; }
        h1 { font-size: 14px; text-align: center; text-transform: uppercase; margin: 16px 0 2px 0; }
        .sub { text-align: center; font-size: 12px; margin-bottom: 4px; }
        .nomor { text-align: center; font-size: 11px; margin-bottom: 16px; }
        h2 { font-size: 12px; font-weight: bold; background-color: #E5E7EB; color: #000000; padding: 6px 10px; margin: 16px 0 6px 0; border: 1px solid #000000; }
        {{-- Tabel gaya polos resmi: border hitam solid semua sisi, header abu-abu,
             teks rata tengah — niru contoh yang dikasih user, bukan gaya web
             (border tipis hijau + header berwarna). --}}
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #000000; padding: 6px 8px; text-align: center; }
        th { background-color: #E5E7EB; color: #000000; font-size: 10px; text-transform: uppercase; font-weight: bold; }
        .footer { margin-top: 30px; width: 100%; }
        .footer td { border: none; vertical-align: top; }
        .footer .blok-ttd { width: 28%; text-align: left; }
        .footer .nama-ttd { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    @include('spmb.cetak.partials.kop', ['namaSekolah' => $namaSekolah, 'alamatSekolah' => $alamatSekolah])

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
