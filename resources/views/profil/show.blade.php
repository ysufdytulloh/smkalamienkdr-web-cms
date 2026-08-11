@extends('layouts.app')

@section('content')

<x-page-header
    tag="Profil sekolah"
    {{-- Deskripsi diambil dari meta description yang diisi admin; kalau kosong dipakai
         kalimat umum supaya kepala halaman tidak menyisakan ruang kosong. --}}
    :description="$page->meta_description ?: 'Mengenal SMK Al-Amien Kediri di bawah naungan Yayasan Pondok Pesantren Al-Amien.'"
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Profil'],
        ['label' => $page->title],
    ]"
>
    <x-slot:title>{{ $page->title }}</x-slot:title>
</x-page-header>

<div class="zona">
<x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />
<x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:40px" />

<div class="section grid grid-cols-1 gap-10 lg:grid-cols-4">

    <aside class="lg:col-span-1">
        <nav aria-label="Navigasi profil sekolah" class="sticky top-24 space-y-1.5">
            @foreach($profileNav as $nav)
                <a href="{{ route('profil.show', $nav['slug']) }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition-colors {{ $page->slug === $nav['slug'] ? 'bg-hutan-600 text-white' : 'text-muted hover:bg-mint-50 hover:text-hijau-500' }}">
                    {{ $nav['title'] }}
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="lg:col-span-3">
        {{--
            Halaman sambutan tampil dua kolom: foto kepala sekolah di kiri, sambutan
            di kanan. Selama admin belum mengunggah foto (kolom og_image), slot diisi
            rangka isi (skeleton) supaya jelas ini menunggu gambar, bukan rusak.
        --}}
        @if($page->slug === 'sambutan-kepala-sekolah')
            <div class="mb-9 grid grid-cols-1 gap-7 sm:grid-cols-[minmax(0,240px)_1fr] sm:items-start">
                <figure>
                    @if($page->og_image)
                        <img src="{{ asset('storage/'.$page->og_image) }}"
                             alt="Foto Kepala Sekolah SMK Al-Amien Kediri"
                             class="aspect-[3/4] w-full rounded-card object-cover">
                    @else
                        <div class="rangka aspect-[3/4] w-full rounded-card" role="img" aria-label="Foto kepala sekolah belum tersedia">
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-4 text-center">
                                <span class="h-14 w-14 rounded-full bg-white/60"></span>
                                <span class="h-2.5 w-24 rounded-pill bg-white/60"></span>
                                <span class="h-2.5 w-16 rounded-pill bg-white/45"></span>
                            </div>
                        </div>
                    @endif
                    <figcaption class="mt-3 text-center">
                        <span class="block font-display text-sm font-bold text-ink">Kepala Sekolah</span>
                        <span class="block text-[12.5px] text-muted">SMK Al-Amien Kediri</span>
                    </figcaption>
                </figure>

                <div class="rounded-card border-l-4 border-kuning-500 bg-mint-50 p-6">
                    <p class="text-[15px] italic leading-relaxed text-ink">
                        &ldquo;Kami membentuk generasi yang terampil secara teknis sekaligus berakhlak mulia,
                        siap menghadapi tantangan dunia kerja.&rdquo;
                    </p>
                </div>
            </div>
        @endif

        @if($page->content)
            <x-prose>{!! $page->content !!}</x-prose>
        @else
            <x-empty-state title="Konten belum tersedia" description="Halaman ini belum diisi oleh admin." />
        @endif

        @php
            $currentIndex = collect($profileNav)->search(fn ($n) => $n['slug'] === $page->slug);
            $prev = $currentIndex !== false && $currentIndex > 0 ? $profileNav[$currentIndex - 1] : null;
            $next = $currentIndex !== false && $currentIndex < count($profileNav) - 1 ? $profileNav[$currentIndex + 1] : null;
        @endphp
        @if($prev || $next)
            <div class="mt-12 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-6">
                @if($prev)
                    <x-btn :href="route('profil.show', $prev['slug'])" variant="out" sm>&larr; {{ $prev['title'] }}</x-btn>
                @else
                    <span></span>
                @endif
                @if($next)
                    <x-btn :href="route('profil.show', $next['slug'])" variant="out" sm>{{ $next['title'] }} &rarr;</x-btn>
                @endif
            </div>
        @endif
    </div>
</div>
</div>

@endsection
