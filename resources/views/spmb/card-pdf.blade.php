<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta {{ $registrant->registration_code }}</title>
    <style>
        {{--
            dompdf tidak memuat Tailwind — semua gaya di sini sengaja ditulis manual
            dengan warna heksadesimal yang sama seperti sistem desain web
            (hutan #0F4C36, kuning #FFC93C, ink #16241E, muted #5F7269, line #E1EBE5)
            dan font bawaan dompdf (DejaVu Sans / DejaVu Sans Mono), bukan Outfit/Inter Tight.
        --}}
        @page { margin: 0; }
        body {
            margin: 0;
            font-family: "DejaVu Sans", sans-serif;
            color: #16241E;
        }
        .card {
            margin: 24px;
            border: 1px solid #E1EBE5;
            border-radius: 10px;
            overflow: hidden;
        }
        .strip {
            background-color: #0A3B2A;
            color: #ffffff;
            padding: 14px 20px;
        }
        .strip .eyebrow {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #FFC93C;
        }
        .strip .year {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 10px;
            color: #ffffff;
            float: right;
        }
        .body { padding: 20px; }
        .label {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 8px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #5F7269;
        }
        .name {
            font-size: 16px;
            font-weight: bold;
            color: #16241E;
            margin: 3px 0 10px 0;
        }
        .chip {
            display: inline-block;
            background-color: #DCEFE4;
            color: #0F4C36;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .divider {
            border-top: 1px dashed #E1EBE5;
            margin: 16px 0;
        }
        table.footer-table { width: 100%; }
        .kode {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 15px;
            font-weight: bold;
            color: #0F4C36;
        }
        .status {
            margin-top: 6px;
            font-size: 9px;
            font-weight: bold;
            color: #0F4C36;
        }
        .note {
            margin: 16px 24px 0 24px;
            font-size: 9px;
            color: #5F7269;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="strip">
            <span class="eyebrow">Kartu Peserta SPMB</span>
            <span class="year">{{ $registrant->academicYear?->name }}</span>
        </div>
        <div class="body">
            <div class="label">Nama Lengkap</div>
            <div class="name">{{ $registrant->nama_lengkap }}</div>
            <span class="chip">{{ $registrant->program?->name }} &middot; {{ $registrant->program?->code }}</span>

            <div class="divider"></div>

            <table class="footer-table">
                <tr>
                    <td style="vertical-align: bottom;">
                        <div class="label">Kode Pendaftaran</div>
                        <div class="kode">{{ $registrant->registration_code }}</div>
                        <div class="status">{{ \App\Models\Registrant::statusOptions()[$registrant->status] ?? '' }}</div>
                    </td>
                    <td style="width: 100px; text-align: right;">
                        <img src="data:image/png;base64,{{ $qr }}" width="90" height="90" alt="QR kode pendaftaran">
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <p class="note">
        Kartu ini adalah bukti pendaftaran SPMB SMK Al-Amien Kediri. Bawa kartu ini (cetak atau tunjukkan
        di ponsel) saat verifikasi berkas di sekolah. Simpan kode pendaftaran untuk mengecek status
        melalui situs resmi sekolah.
    </p>
</body>
</html>
