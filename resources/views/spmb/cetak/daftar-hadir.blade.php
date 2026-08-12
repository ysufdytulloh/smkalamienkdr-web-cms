<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Hadir Seleksi — {{ $gelombang->name }}</title>
    <style>
        {{-- dompdf tidak memuat Tailwind — gaya manual, sama palet dengan card-pdf.blade.php. --}}
        @page { margin: 1.5cm; }
        body { margin: 0; font-family: "Times New Roman", serif; color: #000000; font-size: 11px; }
        h1 { font-size: 14px; text-align: center; text-transform: uppercase; margin: 16px 0 2px 0; }
        .sub { text-align: center; font-size: 12px; margin-bottom: 16px; }
        {{-- Tabel gaya polos resmi: border hitam solid, header abu-abu, teks
             rata tengah — niru contoh yang dikasih user. --}}
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000000; padding: 6px 8px; text-align: center; }
        th { background-color: #E5E7EB; color: #000000; font-size: 10px; text-transform: uppercase; font-weight: bold; }
        .ttd { width: 140px; }
        .footer { margin-top: 30px; width: 100%; }
        .footer td { border: none; vertical-align: top; }
        .footer .blok-ttd { width: 28%; text-align: left; }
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
            <td style="width: 72%;"></td>
            <td class="blok-ttd">
                Kediri, {{ now()->translatedFormat('d F Y') }}<br>
                Panitia SPMB,<br><br><br><br>
                (........................................)
            </td>
        </tr>
    </table>
</body>
</html>
