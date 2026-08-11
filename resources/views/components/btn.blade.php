@props([
    'href' => null,
    'variant' => 'hijau',  // kuning | hijau | out | ghost | teks
    'type' => 'button',
    'sm' => false,
])

@php
    $kelas = match ($variant) {
        'kuning' => 'btn-kuning',
        'out'    => 'btn-out',
        'ghost'  => 'btn-ghost',
        'teks'   => 'btn-teks',
        default  => 'btn-hijau',
    };
    $kelas .= $sm && $variant !== 'teks' ? ' btn-sm' : '';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->class([$kelas]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$kelas]) }}>{{ $slot }}</button>
@endif
