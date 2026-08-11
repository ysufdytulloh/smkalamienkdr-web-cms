@props(['variant' => 'mint']) {{-- mint | terang | kuning | status --}}

@php
    $kelas = match ($variant) {
        'terang' => 'tag-terang',
        'kuning' => 'tag-kuning',
        'status' => 'tag-status',
        default  => 'tag',
    };
@endphp

<span {{ $attributes->class([$kelas]) }}>{{ $slot }}</span>
