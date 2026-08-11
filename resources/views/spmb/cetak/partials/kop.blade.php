{{--
    Kop surat resmi dipakai di formulir-pendaftaran, daftar-hadir, dan
    pengumuman-kelulusan. Sebelumnya cuma nama sekolah polos + alamat kecil di
    bawah garis tunggal — tidak ada lambang sama sekali, jadi dokumennya tidak
    langsung terlihat resmi/dikeluarkan sekolah kalau di-print lepas dari
    konteks (semua orang tua terbiasa lihat kop surat dengan lambang di kiri).

    dompdf tidak dukung flexbox, jadi tata letak logo+teks pakai <table> —
    sama seperti pola yang sudah dipakai di file cetak lain untuk blok tanda
    tangan. "Yayasan Pondok Pesantren Al-Amien" sengaja disamakan persis
    dengan teks yang sudah dipakai konsisten di footer/login/beranda situs
    publik, bukan teks baru yang belum pernah diverifikasi.
--}}
{{--
    border:none eksplisit di table DAN tiap td — daftar-hadir.blade.php dan
    pengumuman-kelulusan.blade.php punya aturan global "td { border: 1px solid
    ... }" buat tabel isinya, dan tanpa override ini kop ikut kebawa garis
    kotak yang tidak diinginkan (ketauan pas dites render beneran, bukan
    ketebak dari kode doang).
--}}
<table style="width: 100%; border-collapse: collapse; border: none; margin-bottom: 4px;">
    <tr>
        <td style="width: 64px; vertical-align: middle; border: none; padding: 0;">
            <img src="{{ public_path('images/logo.png') }}" alt="Lambang" width="58" height="58">
        </td>
        <td style="vertical-align: middle; text-align: center; border: none; padding: 0;">
            <div style="font-size: 9px; letter-spacing: 1px; text-transform: uppercase; color: #5F7269;">
                Yayasan Pondok Pesantren Al-Amien
            </div>
            <div style="font-size: 16px; font-weight: bold; color: #0F4C36; text-transform: uppercase; margin-top: 1px;">
                {{ $namaSekolah }}
            </div>
            @if($alamatSekolah)
                <div style="font-size: 9px; color: #5F7269; margin-top: 2px;">{{ $alamatSekolah }}</div>
            @endif
        </td>
        {{-- Kolom kosong selebar logo — biar blok teks tengah beneran center
             terhadap lebar halaman, bukan cuma center antara logo dan tepi kanan. --}}
        <td style="width: 64px; border: none; padding: 0;"></td>
    </tr>
</table>
<div style="border-top: 2.5px solid #0F4C36; border-bottom: 0.75px solid #0F4C36; height: 3px; margin-bottom: 14px;"></div>
