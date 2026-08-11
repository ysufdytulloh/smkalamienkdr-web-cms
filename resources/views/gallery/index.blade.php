@extends('layouts.app')

@section('content')

<x-page-header
    tag="Galeri"
    description="Dokumentasi kegiatan dan fasilitas sekolah."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Galeri']]"
>
    <x-slot:title>Dokumentasi <x-coret>Kegiatan</x-coret></x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="left:-100px;top:60px" />

    <div class="section" x-data="{ aktif: 'Semua', lightbox: null }">

        @if($categories->isNotEmpty())
            <div class="mb-10 flex flex-wrap gap-2.5">
                <button @click="aktif = 'Semua'"
                        class="rounded-pill px-4 py-2 text-[13.5px] font-medium transition-colors"
                        :class="aktif === 'Semua' ? 'bg-hutan-600 text-white' : 'border border-line bg-white text-ink hover:border-hijau-500'">
                    Semua
                </button>
                @foreach($categories as $category)
                    <button @click="aktif = '{{ $category }}'"
                            class="rounded-pill px-4 py-2 text-[13.5px] font-medium transition-colors"
                            :class="aktif === '{{ $category }}' ? 'bg-hutan-600 text-white' : 'border border-line bg-white text-ink hover:border-hijau-500'">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        @endif

        @if($galleries->isEmpty())
            <x-empty-state title="Belum ada foto" description="Dokumentasi kegiatan akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
        @else
            <div class="columns-2 gap-4 sm:columns-3 lg:columns-4">
                @foreach($galleries as $category => $items)
                    @foreach($items as $item)
                        @php
                            // Aturan resolusi path sama dengan x-figure: 'images/...' adalah
                            // aset publik langsung, bukan berkas di storage disk.
                            $src = match (true) {
                                ! $item->image => null,
                                str_starts_with($item->image, 'images/') => asset($item->image),
                                default => asset('storage/'.$item->image),
                            };
                        @endphp
                        <button type="button"
                                x-show="aktif === 'Semua' || aktif === '{{ $category ?? 'Semua' }}'"
                                @if($src) @click="lightbox = { src: '{{ $src }}', title: @js($item->title) }" @endif
                                class="mb-4 block w-full overflow-hidden rounded-card text-left">
                            <x-figure :src="$item->image" :alt="$item->title" ratio="aspect-[4/5]" />
                        </button>
                    @endforeach
                @endforeach
            </div>
        @endif

        {{-- Lightbox --}}
        <div x-show="lightbox" x-cloak
             @keydown.escape.window="lightbox = null"
             @click.self="lightbox = null"
             class="fixed inset-0 z-[60] flex items-center justify-center bg-hutan-900/90 p-6"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <button @click="lightbox = null" class="absolute right-5 top-5 rounded-xl p-2 text-white hover:bg-white/10" aria-label="Tutup">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <template x-if="lightbox">
                <figure class="max-h-[85vh] max-w-3xl">
                    <img :src="lightbox.src" :alt="lightbox.title" class="max-h-[75vh] w-full rounded-card object-contain">
                    <figcaption class="mt-3 text-center text-sm text-white/70" x-text="lightbox.title"></figcaption>
                </figure>
            </template>
        </div>
    </div>
</section>

@endsection
