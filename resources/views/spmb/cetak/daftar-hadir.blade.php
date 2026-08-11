<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Hadir Seleksi — {{ $gelombang->name }}</title>
    <style>
        {{-- dompdf tidak memuat Tailwind — gaya manual, sama palet dengan card-pdf.blade.php. --}}
        body { margin: 24px; font-family: "DejaVu Sans", sans-serif; color: #16241E; font-size: 11px; }
        h1 { font-size: 13px; text-align: center; text-transform: uppercase; margin: 16px 0 2px 0; }
        .sub { text-align: center; font-size: 11px; color: #5F7269; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #E1EBE5; padding: 6px 8px; text-align: left; }
        th { background-color: #DCEFE4; color: #0F4C36; font-size: 10px; text-transform: uppercase; }
        .ttd { width: 140px; }
        .footer { margin-top: 40px; width: 100%; }
        .footer td { border: none; text-align: center; vertical-align: top; padding-top: 40px; }
    </style>
</head>
<body>
    @include('spmb.cetak.partials.kop', ['namaSekolah' => $namaSekolah, 'alamatSekolah' => $alamatSekolah])

    <h1>Daftar Hadir Seleksi Penerimaan Siswa Baru</h1>
    <div class="sub">Tahun Ajaran {{ $tahun?->name }} — {{ $gelombang->name }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Kode Pendaftaran</th>
                <th>Nama Lengkap</th>
                <th>Asal Sekolah</th>
                <th>Jurusan</th>
                <th class="ttd">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftar as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->registration_code }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->asal_sekolah }}</td>
                    <td>{{ $p->program?->code }}</td>
                    <td></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;">Belum ada pendaftar pada gelombang ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%;">
                Kediri, {{ now()->translatedFormat('d F Y') }}<br>
                Panitia SPMB<br><br><br><br>
                (........................................)
            </td>
        </tr>
    </table>
</body>
</html>
