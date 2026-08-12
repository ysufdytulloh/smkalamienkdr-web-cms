<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta Massal — {{ $tahun?->name }}</title>
    <style>
        {{--
            Sebelumnya kartu massal dicetak tanpa margin halaman, gaya strip
            hijau tua per kartu (sama seperti card-pdf.blade.php versi lama).
            Direvisi total (2026-08-12) diminta user: sekarang A4 dengan kop
            resmi di tiap halaman + kartu bergaya formal (border hitam),
            konsisten sama card-pdf.blade.php yang sudah direvisi duluan.

            QR tadinya dicoba format SVG inline (biar hemat memori buat cetak
            banyak sekaligus) tapi ternyata TIDAK ikut tervisualisasikan sama
            dompdf di layout tabel ini walau markup SVG-nya valid di HTML
            (ketauan pas render PDF beneran, bukan cuma baca kode/test string
            doang) — jadi balik pakai PNG base64 seperti card-pdf.blade.php
            yang sudah kebukti render benar. Kalau nanti kartu massal dicetak
            ratusan sekaligus dan kena limit memori, itu masalah terpisah buat
            dipecahkan lain waktu (mis. batasi jumlah per unduhan).
        --}}
        @page { margin: 1.5cm; }
        body { margin: 0; font-family: "Times New Roman", serif; color: #000000; font-size: 11px; }
        .halaman { page-break-after: always; }
        .halaman:last-child { page-break-after: auto; }
        h1 { font-size: 13pt; font-weight: bold; text-align: center; text-transform: uppercase; margin: 12pt 0 4pt 0; }
        .sub { text-align: center; font-size: 11.5pt; margin-bottom: 14pt; }

        .kartu { border: 1.5pt solid #000000; padding: 12pt 14pt; margin-bottom: 14pt; }
        .kartu-judul {
            text-align: center; font-size: 10.5pt; font-weight: bold; text-transform: uppercase;
            border-bottom: 1px solid #000000; padding-bottom: 6pt; margin-bottom: 8pt;
        }
        {{-- Tabel pembungkus 2 kolom (info | QR) — dipisah dari tabel identitas
             biar tidak pakai rowspan (kombinasi rowspan + SVG inline pernah
             bikin QR tidak muncul di render dompdf). --}}
        table.bungkus { width: 100%; border-collapse: collapse; }
        table.bungkus td { border: none; vertical-align: top; padding: 0; }
        table.bungkus td.qr { width: 80px; text-align: center; }
        table.identitas { width: 100%; border-collapse: collapse; }
        table.identitas td { padding: 2pt 0; vertical-align: top; font-size: 10.5pt; border: none; }
        table.identitas td.label { width: 120px; }
        table.identitas td.titik { width: 12px; }
        .kode { font-size: 11pt; font-weight: bold; margin-top: 2pt; }
    </style>
</head>
<body>
    {{-- values() mengulang ulang kunci per pasangan — chunk() sendiri mempertahankan
         indeks asli koleksi, jadi tanpa ini penanda "$i === 0" di bawah cuma benar
         untuk pasangan pertama, tidak untuk halaman-halaman berikutnya. --}}
    @foreach($pendaftar->chunk(3) as $halamanKe => $tiga)
        <div class="halaman">
            @include('spmb.cetak.partials.kop', ['namaSekolah' => \App\Models\SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'), 'alamatSekolah' => \App\Models\SiteSetting::get('address')])

            @if($halamanKe === 0)
                <h1>Kartu Peserta SPMB — Cetak Massal</h1>
                <div class="sub">Tahun Ajaran {{ $tahun?->name }}</div>
            @endif

            @foreach($tiga as $p)
                <div class="kartu">
                    <div class="kartu-judul">Kartu Peserta Seleksi Penerimaan Murid Baru</div>
                    <table class="bungkus">
                        <tr>
                            <td class="isi-kartu">
                                <table class="identitas">
                                    <tr>
                                        <td class="label">Nama Lengkap</td>
                                        <td class="titik">:</td>
                                        <td>{{ $p->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <td class="label">Jurusan Pilihan</td>
                                        <td class="titik">:</td>
                                        <td>{{ $p->program?->name ?? 'Belum memilih jurusan' }} ({{ $p->program?->code }})</td>
                                    </tr>
                                    <tr>
                                        <td class="label">Kode Pendaftaran</td>
                                        <td class="titik">:</td>
                                        <td><div class="kode">{{ $p->registration_code }}</div></td>
                                    </tr>
                                </table>
                            </td>
                            <td class="qr">
                                @php
                                    $qrPng = base64_encode(
                                        \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(140)->margin(1)->errorCorrection('M')->generate($p->registration_code)
                                    );
                                @endphp
                                <img src="data:image/png;base64,{{ $qrPng }}" width="70" height="70" alt="QR kode pendaftaran">
                            </td>
                        </tr>
                    </table>
                </div>
            @endforeach
        </div>
    @endforeach
</body>
</html>
