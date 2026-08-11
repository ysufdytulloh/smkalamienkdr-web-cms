@props([
    'tag' => null,
    'title' => null,
    'description' => null,
    'align' => 'center',   // center | left
    'invert' => false,
])

{{--
    Judul section. Kata kunci yang dicoret kuning dikirim lewat slot <x-slot:title>
    supaya bisa memuat <x-coret>, misalnya:
        <x-section-head tag="Keunggulan">
            <x-slot:title>Mengapa Memilih <x-coret>SMK Al-Amien</x-coret></x-slot:title>
        </x-section-head>
--}}
<div {{ $attributes->class([
        'max-w-xl' => $align === 'center',
        'mx-auto text-center' => $align === 'center',
        'max-w-2xl' => $align === 'left',
    ]) }}>
    @if($tag)
        <x-tag :variant="$invert ? 'terang' : 'mint'">{{ $tag }}</x-tag>
    @endif

    <h2 class="mt-4 text-2xl sm:text-[2.25rem] {{ $invert ? 'text-white' : 'text-ink' }}">
        {{ $title ?? $slot }}
    </h2>

    @if($description)
        <p class="mt-4 text-[15px] leading-relaxed {{ $invert ? 'text-white/70' : 'text-muted' }}">
            {{ $description }}
        </p>
    @endif
</div>
