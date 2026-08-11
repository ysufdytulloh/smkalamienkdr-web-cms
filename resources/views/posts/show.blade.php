@extends('layouts.app')

@section('content')

<x-page-header
    :tag="$post->category?->name"
    :description="$post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 160)"
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Berita', 'url' => route('berita.index')],
        ['label' => $post->title],
    ]"
>
    <x-slot:title>{{ $post->title }}</x-slot:title>
</x-page-header>

<div class="zona">
<x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:50px" />
<x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:60px" />

<div class="section grid grid-cols-1 gap-10 lg:grid-cols-3">
    <article class="lg:col-span-2">
        <div class="flex flex-wrap items-center gap-4 text-[13px] text-muted">
            <span>{{ $post->published_at?->translatedFormat('d F Y') }}</span>
            @if($post->author)
                <span class="text-line">&middot;</span>
                <span>{{ $post->author }}</span>
            @endif
            <span class="text-line">&middot;</span>
            <span>{{ $post->views }} kali dibaca</span>
        </div>

        <x-figure :src="$post->thumbnail" :alt="'Foto '.$post->title" ratio="aspect-[16/9]" class="mt-6" />

        <x-prose class="mt-8">{!! $post->content !!}</x-prose>

        <div class="mt-10 border-t border-line pt-6">
            <x-btn :href="route('berita.index')" variant="out" sm>&larr; Semua berita</x-btn>
        </div>
    </article>

    @if($relatedPosts->isNotEmpty())
        <aside>
            <p class="text-[13px] font-bold text-hutan-600">Berita terkait</p>
            <div class="mt-4 space-y-4">
                @foreach($relatedPosts as $related)
                    <a href="{{ route('berita.show', $related->slug) }}" class="kartu-angkat flex gap-3.5 overflow-hidden p-3">
                        <x-figure :src="$related->thumbnail" :alt="'Foto '.$related->title" ratio="aspect-square" class="w-20 shrink-0" />
                        <div class="min-w-0">
                            <p class="line-clamp-2 text-sm font-medium text-ink">{{ $related->title }}</p>
                            <p class="mt-1 text-[12px] text-muted">{{ $related->published_at?->translatedFormat('d M Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>
    @endif
</div>
</div>

@endsection
