@props([
    'hover' => false,
    'padded' => true,
])

<div {{ $attributes->class([
        $hover ? 'kartu-angkat' : 'kartu',
        'p-6' => $padded,
    ]) }}>
    {{ $slot }}
</div>
