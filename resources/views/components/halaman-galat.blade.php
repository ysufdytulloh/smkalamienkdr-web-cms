@props(['tag', 'pesan'])

{{--
    Isi bersama untuk halaman galat HTTP (404/403/500/dst) — dipakai lewat
    resources/views/errors/{kode}.blade.php. Satu tempat supaya ketiganya tetap
    konsisten dan sekali ubah gaya, semua ikut berubah.
--}}
<div class="zona">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />
    <x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:60px" />

    <div class="section flex flex-col items-center py-24 text-center">
        <x-tag>{{ $tag }}</x-tag>

        <h1 class="mt-4 max-w-lg text-2xl sm:text-[2rem]">
            {{ $slot }}
        </h1>

        <p class="mt-4 max-w-md text-[15px] leading-relaxed text-muted">
            {{ $pesan }}
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-btn :href="route('home')" variant="kuning">Kembali ke beranda</x-btn>
            <x-btn :href="route('kontak.show')" variant="out">Hubungi kami</x-btn>
        </div>
    </div>
</div>
