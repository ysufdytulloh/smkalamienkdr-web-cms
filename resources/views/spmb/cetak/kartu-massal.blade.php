<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta Massal — {{ $tahun?->name }}</title>
    <style>
        {{--
            Gaya sama seperti card-pdf.blade.php (kartu tunggal), tapi QR di sini SVG
            sebaris — bukan PNG base64 seperti kartu tunggal. Mencetak 100+ kartu
            sekaligus dengan 100+ gambar base64 berisiko menghabiskan memori dompdf
            di shared hosting; SVG jauh lebih ringan.
        --}}
        @page { margin: 0; }
        body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #16241E; }
        .halaman { page-break-after: always; padding: 20px; }
        .halaman:last-child { page-break-after: auto; }
        .kartu {
            border: 1px solid #E1EBE5;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .garis-potong {
            border-top: 1px dashed #BFE3CF;
            text-align: center;
            font-size: 8px;
            color: #5F7269;
            margin: 4px 0 20px 0;
        }
        .strip { background-color: #0A3B2A; color: #ffffff; padding: 12px 18px; }
        .strip .eyebrow {
            font-family: "DejaVu Sans Mono", monospace; font-size: 8px;
            letter-spacing: 2px; text-transform: uppercase; color: #FFC93C;
        }
        .strip .year { font-family: "DejaVu Sans Mono", monospace; font-size: 9px; float: right; }
        .body { padding: 16px 18px; }
        .label {
            font-family: "DejaVu Sans Mono", monospace; font-size: 7px;
            letter-spacing: 1.5px; text-transform: uppercase; color: #5F7269;
        }
        .name { font-size: 14px; font-weight: bold; margin: 3px 0 8px 0; }
        .chip {
            display: inline-block; background-color: #DCEFE4; color: #0F4C36;
            font-size: 9px; font-weight: bold; padding: 3px 9px; border-radius: 20px;
        }
        .divider { border-top: 1px dashed #E1EBE5; margin: 12px 0; }
        table.footer-table { width: 100%; }
        .kode { font-family: "DejaVu Sans Mono", monospace; font-size: 13px; font-weight: bold; color: #0F4C36; }
        .qr { width: 70px; height: 70px; }
    </style>
</head>
<body>
    {{-- values() mengulang ulang kunci per pasangan — chunk() sendiri mempertahankan
         indeks asli koleksi, jadi tanpa ini penanda "$i === 0" di bawah cuma benar
         untuk pasangan pertama, tidak untuk halaman-halaman berikutnya. --}}
    @foreach($pendaftar->chunk(2) as $dua)
        <div class="halaman">
            @foreach($dua->values() as $i => $p)
                <div class="kartu">
                    <div class="strip">
                        <span class="eyebrow">Kartu Peserta SPMB</span>
                        <span class="year">{{ $tahun?->name }}</span>
                    </div>
                    <div class="body">
                        <div class="label">Nama Lengkap</div>
                        <div class="name">{{ $p->nama_lengkap }}</div>
                        <span class="chip">{{ $p->program?->name ?? 'Belum memilih jurusan' }} &middot; {{ $p->program?->code }}</span>

                        <div class="divider"></div>

                        <table class="footer-table">
                            <tr>
                                <td style="vertical-align: bottom;">
                                    <div class="label">Kode Pendaftaran</div>
                                    <div class="kode">{{ $p->registration_code }}</div>
                                </td>
                                <td style="width: 80px; text-align: right;">
                                    <div class="qr">{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->margin(0)->generate($p->registration_code) !!}</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                @if($i === 0)
                    <div class="garis-potong">&#9986; potong di sini &#9986;</div>
                @endif
            @endforeach
        </div>
    @endforeach
</body>
</html>
