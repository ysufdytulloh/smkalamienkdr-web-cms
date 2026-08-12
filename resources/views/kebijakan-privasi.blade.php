@extends('layouts.app')

@section('content')

@php
    $email = \App\Models\SiteSetting::get('email');
    $phone = \App\Models\SiteSetting::get('phone');
    $address = \App\Models\SiteSetting::get('address');
@endphp

<x-page-header
    tag="Kebijakan privasi"
    description="Bagaimana data calon siswa dan orang tua yang mendaftar SPMB dikumpulkan, disimpan, dan dijaga."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kebijakan Privasi']]"
>
    <x-slot:title>Kebijakan <x-coret>Privasi</x-coret></x-slot:title>
</x-page-header>

<div class="zona">
<x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />
<x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:60px" />

<div class="section max-w-3xl">
    <x-prose>
        <p class="text-sm text-muted">Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}</p>

        <h2>Data apa yang kami kumpulkan</h2>
        <p>
            Saat mendaftar SPMB secara daring, kami mengumpulkan data pribadi calon siswa
            dan orang tua/wali yang diperlukan untuk proses seleksi dan pendaftaran, antara
            lain: nama lengkap, NIK, NISN, tempat dan tanggal lahir, alamat, nomor telepon,
            email, data sekolah asal, data orang tua/wali (termasuk NIK, pekerjaan, dan
            penghasilan), serta dokumen pendukung yang diunggah, yaitu kartu keluarga, akta
            kelahiran, KTP orang tua/wali, pas foto, dan surat keterangan lulus.
        </p>

        <h2>Bagaimana data digunakan</h2>
        <p>
            Data yang dikumpulkan digunakan semata-mata untuk keperluan proses penerimaan
            siswa baru: verifikasi kelengkapan berkas, seleksi, penerbitan kartu peserta,
            dan komunikasi terkait status pendaftaran. Data tidak digunakan untuk tujuan
            pemasaran dan tidak dijual atau disewakan kepada pihak mana pun.
        </p>

        <h2>Siapa yang dapat mengakses</h2>
        <p>
            Data pendaftar hanya dapat diakses oleh panitia SPMB dan staf sekolah yang
            berwenang lewat panel admin yang dilindungi kata sandi. Dokumen unggahan
            disimpan di penyimpanan privat yang tidak dapat diakses lewat tautan langsung
            oleh siapa pun di luar panitia.
        </p>

        <h2>Berapa lama data disimpan</h2>
        <p>
            Data pendaftar disimpan selama diperlukan untuk keperluan administrasi sekolah,
            termasuk untuk tahun ajaran yang telah berlalu sebagai arsip penerimaan siswa.
            Data yang sudah tidak relevan dapat dihapus atas permintaan tertulis dari orang
            tua/wali, sepanjang tidak bertentangan dengan kewajiban pengarsipan sekolah.
        </p>

        <h2>Keamanan data</h2>
        <p>
            Kami menerapkan langkah pengamanan teknis yang wajar untuk melindungi data
            pendaftar, termasuk penyimpanan dokumen di luar jangkauan akses publik,
            pembatasan akses panel hanya untuk akun yang berwenang, dan pencadangan data
            secara berkala.
        </p>

        <h2>Hak orang tua/wali</h2>
        <p>
            Orang tua/wali berhak menanyakan data apa yang tersimpan, meminta koreksi data
            yang keliru, atau meminta penjelasan lebih lanjut mengenai penggunaan data
            dengan menghubungi sekolah melalui kontak di bawah ini.
        </p>

        <h2>Hubungi kami</h2>
        <p>
            Pertanyaan seputar kebijakan privasi ini dapat disampaikan ke:
            @if($address)<br>{{ $address }}@endif
            @if($phone)<br>Telepon: {{ $phone }}@endif
            @if($email)<br>Email: {{ $email }}@endif
        </p>
    </x-prose>
</div>
</div>

@endsection
