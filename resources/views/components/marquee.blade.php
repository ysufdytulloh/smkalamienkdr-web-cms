@props([
    'balik' => false,   // arah berlawanan, untuk baris kedua
    'durasi' => null,   // mis. '52s' — biar dua baris tak berjalan seirama
])

{{--
    Baris berjalan mendatar. Isi slot digandakan dua kali di sini (bukan di
    pemanggil) supaya sambungan gulungan mulus; salinan kedua disembunyikan dari
    pembaca layar agar isinya tidak dibacakan dua kali.
--}}
<div {{ $attributes->class(['marquee']) }}>
    <div class="marquee-track {{ $balik ? 'marquee-track-balik' : '' }}"
         @if($durasi) style="animation-duration: {{ $durasi }}" @endif>
        {{ $slot }}
    </div>
    <div class="marquee-track {{ $balik ? 'marquee-track-balik' : '' }} ml-4"
         @if($durasi) style="animation-duration: {{ $durasi }}" @endif
         aria-hidden="true">
        {{ $slot }}
    </div>
</div>
