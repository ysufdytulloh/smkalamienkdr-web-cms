@extends('layouts.app')

@section('title', 'Berita & Artikel')

@section('content')

{{-- ═══════════════════════════════════════════════════════ --}}
{{-- HERO --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="relative overflow-hidden bg-brand-950 font-sans select-none pt-24 pb-32 md:pb-40 flex items-center z-10">

    <div class="absolute inset-0 z-0 bg-gradient-to-br from-brand-950 via-brand-900 to-slate-950"></div>

    <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 flex justify-center overflow-hidden pointer-events-none select-none">
        <span class="text-[12vw] md:text-[14vw] font-black text-white/[0.02] tracking-widest uppercase leading-none block whitespace-nowrap">
            Berita
        </span>
    </div>

    <div class="absolute z-10 pointer-events-none top-4 left-1/4 w-[400px] h-[400px] bg-primary-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute z-10 pointer-events-none bottom-4 right-1/4 w-[350px] h-[350px] bg-accent-500/5 rounded-full blur-[100px]"></div>

    <div class="relative z-20 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 text-center space-y-6">

        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[10px] font-black tracking-[0.2em] uppercase text-primary-400 bg-primary-950/60 border border-primary-500/30 shadow-xl mx-auto">
            <span class="w-1.5 h-1.5 rounded-full bg-primary-400 animate-ping"></span>
            Informasi Sekolah
        </div>

        <h1 class="text-4xl sm:text-5xl md:text-6xl font-black tracking-tight leading-[1.1] text-white">
            Berita &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 via-teal-300 to-primary-400 italic font-medium">Artikel</span>
        </h1>

        <p class="text-xs sm:text-sm md:text-base text-slate-300/80 leading-relaxed max-w-2xl mx-auto font-medium drop-shadow-sm">
            Ikuti kabar terbaru, kegiatan, dan pencapaian SMK Al-Amien Kediri.
        </p>
    </div>

    <div class="absolute bottom-0 left-0 right-0 pointer-events-none z-30 translate-y-[2px]">
        <svg viewBox="0 0 1440 60" fill="none" preserveAspectRatio="none" class="w-full h-[40px] sm:h-[60px] block">
            <path d="M0 60L1440 60L1440 30C1200 60 960 0 720 20C480 40 240 0 0 30L0 60Z" class="fill-white"/>
        </svg>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{-- LIST + FILTER --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="bg-white min-h-[60vh] pb-24 font-sans select-none relative overflow-hidden -mt-16 pt-12 z-20">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- Filter Kategori --}}
        @if($categories->count())
        <div class="flex flex-wrap items-center gap-2.5 mb-12">
            <a href="{{ route('berita.index') }}"
               class="px-4 py-2 rounded-xl text-xs font-bold tracking-wide transition-all duration-200
                      {{ request('kategori') ? 'bg-slate-50 text-slate-500 border border-slate-100 hover:bg-slate-100' : 'bg-brand-950 text-white shadow-md' }}">
                Semua
            </a>
            @foreach($categories as $category)
            <a href="{{ route('berita.index', ['kategori' => $category->slug]) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold tracking-wide transition-all duration-200
                      {{ request('kategori') === $category->slug ? 'bg-brand-950 text-white shadow-md' : 'bg-slate-50 text-slate-500 border border-slate-100 hover:bg-slate-100' }}">
                {{ $category->name }}
                <span class="opacity-60">({{ $category->posts_count }})</span>
            </a>
            @endforeach
        </div>
        @endif

        @if($posts->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <a href="{{ route('berita.show', $post->slug) }}" class="group flex flex-col justify-between h-full bg-transparent">

                <div class="relative w-full aspect-[16/10] rounded-2xl overflow-hidden bg-slate-100 mb-5 shadow-sm">
                    @if($post->thumbnail)
                        <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-500 ease-out">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-white">
                            <svg class="w-10 h-10 text-primary-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1"/>
                            </svg>
                        </div>
                    @endif

                    @if($post->category)
                    <div class="absolute bottom-3 left-3 z-10">
                        <span class="inline-block px-2.5 py-1 rounded-xl text-xs font-bold text-white bg-primary-500/90 backdrop-blur-md shadow-sm">
                            {{ $post->category->name }}
                        </span>
                    </div>
                    @endif
                </div>

                <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium mb-2.5">
                    <svg class="w-3.5 h-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $post->published_at?->format('d M Y') ?? '-' }}
                </div>

                <div class="flex-grow mb-4">
                    <h3 class="font-bold text-slate-900 leading-snug mb-2 tracking-tight group-hover:text-primary-600 transition-colors duration-200 line-clamp-2">
                        {{ $post->title }}
                    </h3>

                    @if($post->excerpt)
                    <p class="text-sm text-slate-400 leading-relaxed line-clamp-2">
                        {{ $post->excerpt }}
                    </p>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-200/60 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1 text-xs font-bold text-primary-500 transition-all group-hover:gap-1.5">
                        Baca
                        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-14">
            {{ $posts->withQueryString()->links() }}
        </div>

        @else
        <div class="text-center py-16 px-4 border-2 border-dashed border-slate-200 rounded-3xl max-w-xl mx-auto bg-white shadow-sm">
            <p class="text-sm font-semibold text-slate-500 mb-2">Belum ada berita yang diterbitkan.</p>
            <p class="text-xs text-slate-400 mb-4">Tambahkan berita baru melalui pengelolaan menu CMS Admin.</p>
        </div>
        @endif

    </div>
</div>

@endsection
