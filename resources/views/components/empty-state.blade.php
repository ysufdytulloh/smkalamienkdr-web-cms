@props([
    'title',
    'description' => null,
    'ctaText' => null,
    'ctaHref' => null,
])

<div {{ $attributes->class(['rounded-card border border-dashed border-line bg-mint-50 px-6 py-16 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-mint-200" aria-hidden="true">
        <span class="text-lg text-hutan-600/60">&#9711;</span>
    </div>

    <h3 class="mt-4 font-display text-lg font-bold text-ink">{{ $title }}</h3>

    @if($description)
        <p class="mx-auto mt-2 max-w-sm text-sm text-muted">{{ $description }}</p>
    @endif

    @if($ctaText && $ctaHref)
        <x-btn :href="$ctaHref" variant="out" class="mt-6">{{ $ctaText }}</x-btn>
    @endif
</div>
