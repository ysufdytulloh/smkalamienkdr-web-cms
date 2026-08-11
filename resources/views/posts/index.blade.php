@extends('layouts.app')

@section('content')

<x-page-header
    tag="Informasi"
    description="Kabar kegiatan belajar, prestasi siswa, dan acara sekolah yang berlangsung di SMK Al-Amien."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Berita']]"
>
    <x-slot:title>Berita dan <x-coret>Kegiatan</x-coret></x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />

    <div class="section">
        @if($categories->isNotEmpty())
            <div class="mb-10 flex flex-wrap gap-2.5">
                <a href="{{ route('berita.index') }}"
                   class="rounded-pill px-4 py-2 text-[13.5px] font-medium transition-colors {{ request('kategori') ? 'border border-line bg-white text-ink hover:border-hijau-500' : 'bg-hutan-600 text-white' }}">
                    Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('berita.index', ['kategori' => $category->slug]) }}"
                       class="rounded-pill px-4 py-2 text-[13.5px] font-medium transition-colors {{ request('kategori') === $category->slug ? 'bg-hutan-600 text-white' : 'border border-line bg-white text-ink hover:border-hijau-500' }}">
                        {{ $category->name }}
                        <span class="{{ request('kategori') === $category->slug ? 'text-white/60' : 'text-muted' }}">({{ $category->posts_count }})</span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <a href="{{ route('berita.show', $post->slug) }}" class="kartu-angkat group overflow-hidden">
                    <x-figure :src="$post->thumbnail" :alt="'Foto '.$post->title" class="rounded-none" />
                    <div class="p-6">
                        @if($post->category)
                            <x-tag>{{ $post->category->name }}</x-tag>
                        @endif
                        <h2 class="mt-3 line-clamp-2 text-base transition-colors group-hover:text-hijau-500">{{ $post->title }}</h2>
                        @if($post->excerpt)
                            <p class="mt-2 line-clamp-2 text-[13.5px] leading-relaxed text-muted">{{ $post->excerpt }}</p>
                        @endif
                        <p class="mt-3.5 text-[12.5px] text-muted">{{ $post->published_at?->translatedFormat('d F Y') }}</p>
                    </div>
                </a>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-3" title="Belum ada berita" description="Berita dan kegiatan akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
            @endforelse
        </div>

        @if($posts->hasPages())
            <x-pagination :paginator="$posts" class="mt-12" />
        @endif
    </div>
</section>

@endsection
