@props([
    'src' => null,
    'alt' => '',
    'ratio' => 'aspect-[16/10]',
    'caption' => null,
    'label' => null,   // penanda kecil di pojok, mis. kode jurusan
])

@php
    // 'images/...' adalah aset publik langsung di public/images — logo, foto tetap situs,
    // dan pola placeholder — bukan berkas di storage disk 'public', jadi tidak boleh
    // diberi prefix 'storage/' seperti unggahan admin biasa.
    $kosong = ! $src || $src === 'images/placeholders/frame.svg';
    $resolved = match (true) {
        ! $src => null,
        str_starts_with($src, 'http') => $src,
        str_starts_with($src, 'images/') => asset($src),
        default => asset('storage/'.$src),
    };
@endphp

<figure {{ $attributes->class(['relative overflow-hidden rounded-card bg-mint-200']) }}>
    <div class="{{ $ratio }} w-full">
        @if($kosong)
            {{-- Belum ada foto: bidang mint bertuliskan keterangan, bukan gambar rusak --}}
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-mint-200 to-mint-400 px-4 text-center">
                <span class="text-[11px] font-medium uppercase tracking-[0.06em] text-hutan-600/70">
                    {{ $alt ?: 'Foto belum tersedia' }}
                </span>
            </div>
        @else
            <img src="{{ $resolved }}" alt="{{ $alt }}" loading="lazy" class="h-full w-full object-cover">
        @endif
    </div>

    @if($label)
        <span class="absolute left-3 top-3 rounded-pill bg-kuning-500 px-3 py-1 text-[11px] font-bold text-ink">
            {{ $label }}
        </span>
    @endif

    @if($caption)
        <figcaption class="border-t border-line bg-white px-4 py-2.5 text-xs text-muted">{{ $caption }}</figcaption>
    @endif
</figure>
