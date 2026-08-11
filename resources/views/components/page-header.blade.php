@props([
    'tag' => null,
    'title' => null,
    'description' => null,
    'breadcrumb' => [],
])

{{--
    Kepala halaman bagian dalam. Hijau gelap dengan gumpalan kuning samar supaya
    tiap halaman punya pembuka yang sama tegasnya dengan beranda, bukan langsung
    teks di atas putih.

    Kata yang dicoret kuning dikirim lewat <x-slot:title>.
--}}
<header class="zona bg-gradient-to-br from-hutan-500 via-hutan-600 to-hutan-800 text-white">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-90px;top:-80px" />

    <div class="relative z-10 mx-auto max-w-container px-5 pb-12 pt-12 sm:px-8 sm:pb-14 sm:pt-14">
        @if(!empty($breadcrumb))
            <x-breadcrumb :items="$breadcrumb" invert class="mb-5" />
        @endif

        @if($tag)
            <x-tag variant="terang">{{ $tag }}</x-tag>
        @endif

        {{--
            Ukuran di ponsel sengaja lebih kecil: judul terpanjang ("Guru dan Tenaga
            Kependidikan") pada layar 375px nyaris menyentuh tepi kanan bila 2rem.
            text-wrap: balance membagi baris lebih rata sehingga tidak ada baris
            yang mepet sendirian.
        --}}
        <h1 class="mt-4 max-w-3xl text-[1.75rem] font-extrabold leading-[1.16] text-white [text-wrap:balance] sm:text-[2.6rem] sm:leading-[1.14]">
            {{ $title ?? $slot }}
        </h1>

        @if($description)
            <p class="mt-4 max-w-xl text-[15px] leading-relaxed text-white/70">{{ $description }}</p>
        @endif

        {{--
            Slot tindakan: tombol utama halaman ikut di dalam kepala hijau, bukan
            mengambang sendiri di atas latar putih di bawahnya. Di ponsel tombol
            dibuat selebar layar supaya sasaran sentuhnya seragam.
        --}}
        @isset($aksi)
            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                {{ $aksi }}
            </div>
        @endisset
    </div>
</header>
