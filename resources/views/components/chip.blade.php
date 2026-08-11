@props(['variant' => 'mint']) {{-- mint | kuning | status | garis --}}

@php
    $kelas = match ($variant) {
        'kuning' => 'tag-kuning',
        'status' => 'tag-status',
        'garis'  => 'inline-flex items-center gap-1.5 rounded-pill border border-line bg-white px-4 py-2 text-[13.5px] text-ink',
        default  => 'tag',
    };
@endphp

<span {{ $attributes->class([$kelas]) }}>{{ $slot }}</span>
