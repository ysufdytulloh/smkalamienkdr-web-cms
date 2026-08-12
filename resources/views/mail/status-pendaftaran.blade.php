@php
    $namaSekolah = \App\Models\SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri');
    $telepon = \App\Models\SiteSetting::get('phone');
    $whatsapp = \App\Models\SiteSetting::get('whatsapp');
    $email = \App\Models\SiteSetting::get('email');
    $alamat = \App\Models\SiteSetting::get('address');

    // Sama seperti x-tag di web (rounded-pill, latar terang, teks berwarna solid),
    // dipetakan manual ke hex karena email tidak bisa baca kelas Tailwind.
    $lencana = match ($registrant->status) {
        'verified' => ['label' => 'Berkas Terverifikasi', 'bg' => '#EAF6EF', 'teks' => '#0E8442'],
        'accepted' => ['label' => 'Dinyatakan Diterima', 'bg' => '#EAF6EF', 'teks' => '#0E8442'],
        'rejected' => ['label' => 'Belum Diterima', 'bg' => '#FDECEC', 'teks' => '#961E23'],
        default => ['label' => 'Update Status', 'bg' => '#EAF6EF', 'teks' => '#0E8442'],
    };
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#F2FAF6;font-family:-apple-system,Segoe UI,Arial,Helvetica,sans-serif;color:#16241E;">
    {{-- Preheader: cuplikan yang muncul di daftar inbox, disembunyikan dari tampilan email itu sendiri. --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;">
        {{ $lencana['label'] }}: {{ $registrant->nama_lengkap }}, kode {{ $registrant->registration_code }}.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F2FAF6;padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;">

                    {{-- Kop: logo + nama sekolah, meniru navbar situs --}}
                    <tr>
                        <td style="padding:0 4px 20px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding-right:12px;">
                                        <img src="{{ asset('images/logo.png') }}" width="40" height="40" alt="{{ $namaSekolah }}" style="display:block;border-radius:10px;">
                                    </td>
                                    <td>
                                        <p style="margin:0;font-size:15px;font-weight:800;color:#0F4C36;">{{ $namaSekolah }}</p>
                                        <p style="margin:1px 0 0;font-size:11.5px;font-weight:600;letter-spacing:0.05em;text-transform:uppercase;color:#5F7269;">Sistem Penerimaan Murid Baru</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Kartu utama --}}
                    <tr>
                        <td style="background:#ffffff;border-radius:20px;box-shadow:0 1px 3px rgba(15,76,54,0.06);overflow:hidden;">

                            {{-- Aksen atas berwarna, bukan bidang gelap penuh, biar tetap ringan --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr><td style="height:6px;background:linear-gradient(90deg,#FFC93C,#12A150);line-height:6px;font-size:0;">&nbsp;</td></tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding:36px 36px 8px;">
                                        <span style="display:inline-block;padding:6px 14px;border-radius:999px;background:{{ $lencana['bg'] }};color:{{ $lencana['teks'] }};font-size:12.5px;font-weight:700;letter-spacing:0.02em;">
                                            {{ $lencana['label'] }}
                                        </span>

                                        <p style="margin:20px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                            Assalamu'alaikum warahmatullahi wabarakatuh,<br>
                                            Yth. Bapak/Ibu wali dari <strong>{{ $registrant->nama_lengkap }}</strong>,
                                        </p>

                                        @if($registrant->status === 'verified')
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Kami informasikan bahwa berkas pendaftaran dengan kode
                                                <strong>{{ $registrant->registration_code }}</strong> untuk jurusan
                                                <strong>{{ $registrant->program?->name }}</strong> sudah kami verifikasi
                                                dan lengkap. Pendaftaran akan lanjut ke tahap seleksi berikutnya.
                                            </p>
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Mohon pantau status pendaftaran secara berkala melalui tombol di bawah.
                                                Jadwal dan informasi tahap selanjutnya akan kami sampaikan menyusul.
                                            </p>
                                        @elseif($registrant->status === 'accepted')
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Alhamdulillah, dengan penuh syukur kami sampaikan bahwa
                                                <strong>{{ $registrant->nama_lengkap }}</strong> dengan kode pendaftaran
                                                <strong>{{ $registrant->registration_code }}</strong> dinyatakan
                                                <strong>diterima</strong> di jurusan <strong>{{ $registrant->program?->name }}</strong>
                                                tahun ajaran {{ $registrant->academicYear?->name }}.
                                            </p>
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Selamat bergabung bersama {{ $namaSekolah }}. Selanjutnya mohon segera
                                                melakukan daftar ulang sesuai jadwal yang berlaku, dengan membawa kode
                                                pendaftaran di atas dan dokumen asli yang dipersyaratkan.
                                            </p>
                                        @elseif($registrant->status === 'rejected')
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Terima kasih atas kepercayaan Bapak/Ibu mendaftarkan
                                                <strong>{{ $registrant->nama_lengkap }}</strong> (kode pendaftaran
                                                <strong>{{ $registrant->registration_code }}</strong>) di {{ $namaSekolah }}.
                                            </p>
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Setelah melalui proses seleksi, dengan berat hati kami sampaikan bahwa
                                                pendaftaran kali ini belum dapat kami terima.
                                                @if($registrant->alasan_ditolak)
                                                    Catatan dari panitia: {{ $registrant->alasan_ditolak }}
                                                @endif
                                            </p>
                                            <p style="margin:16px 0 0;font-size:15px;line-height:1.65;color:#16241E;">
                                                Kami mengucapkan terima kasih atas perhatian dan kepercayaannya, dan
                                                berharap dapat menyambut putra/putri Bapak/Ibu pada kesempatan
                                                pendaftaran berikutnya.
                                            </p>
                                        @endif
                                    </td>
                                </tr>

                                {{-- CTA --}}
                                <tr>
                                    <td style="padding:24px 36px 8px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="border-radius:12px;background:#0F4C36;">
                                                    <a href="{{ route('spmb.check') }}" style="display:inline-block;padding:12px 22px;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;">
                                                        Cek Status Pendaftaran &rarr;
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:24px 36px 32px;">
                                        <p style="margin:0;font-size:15px;line-height:1.65;color:#16241E;">
                                            Wassalamu'alaikum warahmatullahi wabarakatuh.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Footer kontak, dipisah garis tipis, latar mint bukan putih polos --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F2FAF6;border-top:1px solid #E1EBE5;">
                                <tr>
                                    <td style="padding:22px 36px;">
                                        <p style="margin:0 0 6px;font-size:12.5px;font-weight:700;color:#16241E;">{{ $namaSekolah }}</p>
                                        @if($alamat)
                                            <p style="margin:0 0 6px;font-size:12.5px;line-height:1.5;color:#5F7269;">{{ $alamat }}</p>
                                        @endif
                                        <p style="margin:0;font-size:12.5px;color:#5F7269;">
                                            @if($telepon) Telepon {{ $telepon }} @endif
                                            @if($whatsapp) &nbsp;&bull;&nbsp; WhatsApp {{ $whatsapp }} @endif
                                            @if($email) &nbsp;&bull;&nbsp; {{ $email }} @endif
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 4px 0;text-align:center;">
                            <p style="margin:0;font-size:11.5px;line-height:1.6;color:#8FA79A;">
                                Email ini dikirim otomatis oleh sistem SPMB {{ $namaSekolah }}.<br>
                                Mohon tidak membalas email ini, silakan hubungi panitia melalui kontak di atas.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
