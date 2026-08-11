@props([
    'value',
    'label',
    'invert' => false,
])

<div {{ $attributes }}>
    <p class="angka font-display text-[1.7rem] font-extrabold leading-none {{ $invert ? 'text-white' : 'text-hutan-600' }}">
        {{ $value }}
    </p>
    <p class="mt-2 text-[12.5px] {{ $invert ? 'text-white/60' : 'text-muted' }}">{{ $label }}</p>
</div>
