@extends('layouts.app')

@section('content')

{{--
    Tidak boleh menampilkan detail teknis apa pun di sini (pesan exception, nama
    berkas, baris kode) — halaman ini juga yang tampil di production kalau
    APP_DEBUG=false, dan membocorkan detail itu ke pengunjung publik adalah
    risiko keamanan, bukan cuma soal rapi.
--}}
<x-halaman-galat tag="500" pesan="Terjadi kendala teknis di server kami. Tim sudah otomatis mendapat catatannya — silakan coba beberapa saat lagi.">
    Terjadi Kesalahan di Server
</x-halaman-galat>

@endsection
