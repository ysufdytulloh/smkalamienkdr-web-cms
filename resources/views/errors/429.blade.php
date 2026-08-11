@extends('layouts.app')

@section('content')

{{--
    Muncul saat throttle pada formulir publik terlampaui (lihat routes/web.php dan
    App\Http\Middleware\CegahBot). Bukan halaman kosong bawaan Laravel — tetap
    memakai bingkai situs supaya pengunjung yang wajar tidak merasa web-nya rusak.
--}}
<x-halaman-galat tag="Terlalu banyak percobaan" pesan="Permintaan dari perangkat Anda terlalu sering dalam waktu singkat. Ini biasanya reda dalam beberapa menit — silakan coba kembali sesudahnya.">
    Mohon Tunggu Sebentar Sebelum Mencoba Lagi
</x-halaman-galat>

@endsection
