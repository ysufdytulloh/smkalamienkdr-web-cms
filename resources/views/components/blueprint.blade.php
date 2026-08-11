@props([
    'invert' => false,
    'fade' => 'bottom', // bottom | top | none
])

@php
    $mask = match ($fade) {
        'bottom' => 'mask-image:linear-gradient(to bottom, black, transparent);',
        'top' => 'mask-image:linear-gradient(to top, black, transparent);',
        default => '',
    };
@endphp

<div {{ $attributes->class(['relative overflow-hidden']) }}>
    <div
        class="pointer-events-none absolute inset-0 {{ $invert ? 'bg-blueprint-invert' : 'bg-blueprint' }}"
        style="{{ $mask }}"
        aria-hidden="true"
    ></div>
    <div class="relative">
        {{ $slot }}
    </div>
</div>
