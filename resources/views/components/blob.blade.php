@props([
    'warna' => 'kuning',   // kuning | hijau
    'ukuran' => '360px',
    'posisi' => 'left:-100px;top:60px',
])

{{--
    Gumpalan gradasi ambient di belakang section — mengisi ruang kosong tanpa menambah
    elemen yang harus dibaca. Induknya wajib punya kelas .zona (relative + overflow-hidden),
    kalau tidak gumpalannya akan meluber keluar halaman.
--}}
<div
    class="blob {{ $warna === 'hijau' ? 'bg-hijau-500/[0.16]' : 'bg-kuning-500/[0.28]' }}"
    style="width:{{ $ukuran }};height:{{ $ukuran }};{{ $posisi }}"
    aria-hidden="true"
></div>
