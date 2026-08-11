@props(['items', 'invert' => false])
{{-- [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Halaman saat ini']] --}}

<nav aria-label="Jejak navigasi" {{ $attributes->class(['text-[13px]']) }}>
    <ol class="flex flex-wrap items-center gap-2 {{ $invert ? 'text-white/55' : 'text-muted' }}">
        @foreach($items as $item)
            <li class="flex items-center gap-2">
                @if(!$loop->first)
                    <span aria-hidden="true" class="{{ $invert ? 'text-white/30' : 'text-line' }}">/</span>
                @endif
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="transition-colors {{ $invert ? 'hover:text-white' : 'hover:text-hijau-500' }}">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="{{ $invert ? 'text-white' : 'text-ink' }}" @if($loop->last) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
