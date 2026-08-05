@extends('layouts.app')

@section('title', $post->title)

@section('content')

{{-- HERO --}}
<div style="position:relative; overflow:hidden; min-height:420px; display:flex; align-items:center;">

    @if($post->thumbnail)
    <div style="position:absolute; inset:0;
                background-image:url('{{ Storage::url($post->thumbnail) }}');
                background-size:cover; background-position:center; z-index:0;"></div>
    @else
    <div style="position:absolute; inset:0; background:linear-gradient(135deg,#083344,#0e7490); z-index:0;"></div>
    @endif

    <style>
        #post-show-overlay {
            position:absolute; inset:0; z-index:1;
            background: linear-gradient(105deg,
                rgba(15,23,42,0.97) 0%, rgba(15,23,42,0.93) 25%,
                rgba(15,23,42,0.80) 45%, rgba(15,23,42,0.35) 65%,
                rgba(15,23,42,0.05) 100%);
        }
        #post-show-overlay-bottom {
            position:absolute; bottom:0; left:0; right:0; z-index:1;
            background:linear-gradient(to top, rgba(15,23,42,0.6) 0%, transparent 40%);
        }
    </style>
    <div id="post-show-overlay"></div>
    <div id="post-show-overlay-bottom"></div>

    <div style="position:absolute; inset:0; z-index:2; pointer-events:none;
                background-image:radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px);
                background-size:28px 28px;"></div>

    <div style="position:absolute; top:0; left:0; right:0; height:1px; z-index:3;
                background:linear-gradient(90deg, transparent, rgba(6,182,212,0.5), transparent);"></div>

    <div style="position:relative; z-index:4; width:100%; max-width:1024px;
                margin:0 auto; padding:6rem 1.5rem 5rem;">

        {{-- Breadcrumb --}}
        <div style="display:flex; align-items:center; gap:6px; margin-bottom:1.25rem;
                    font-size:0.75rem; color:rgba(255,255,255,0.35);">
            <a href="{{ route('home') }}"
               style="color:rgba(255,255,255,0.35); text-decoration:none;"
               onmouseover="this.style.color='rgba(255,255,255,0.7)'"
               onmouseout="this.style.color='rgba(255,255,255,0.35)'">Beranda</a>
            <span>›</span>
            <a href="{{ route('berita.index') }}"
               style="color:rgba(255,255,255,0.35); text-decoration:none;"
               onmouseover="this.style.color='rgba(255,255,255,0.7)'"
               onmouseout="this.style.color='rgba(255,255,255,0.35)'">Berita</a>
            @if($post->category)
            <span>›</span>
            <span style="color:rgba(34,211,238,0.7);">{{ $post->category->name }}</span>
            @endif
        </div>

        @if($post->category)
        <div style="display:inline-flex; align-items:center; gap:7px; margin-bottom:1.25rem;
                    padding:0.4rem 1rem; border-radius:999px; font-size:0.7rem; font-weight:800;
                    letter-spacing:0.12em; text-transform:uppercase;
                    background:rgba(6,182,212,0.2); border:1px solid rgba(6,182,212,0.4);
                    color:#22d3ee;">
            {{ $post->category->name }}
        </div>
        @endif

        <h1 style="margin:0 0 1.25rem; font-family:'Plus Jakarta Sans',sans-serif; line-height:1.15;
                    font-weight:900; color:#ffffff; font-size:clamp(1.6rem,4vw,2.75rem); letter-spacing:-0.03em;">
            {{ $post->title }}
        </h1>

        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:1.25rem;
                    font-size:0.8rem; color:rgba(255,255,255,0.5);">
            <span style="display:flex; align-items:center; gap:6px;">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $post->published_at?->format('d M Y') ?? '-' }}
            </span>
            @if($post->author)
            <span style="display:flex; align-items:center; gap:6px;">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $post->author }}
            </span>
            @endif
            <span style="display:flex; align-items:center; gap:6px;">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($post->views) }} views
            </span>
        </div>
    </div>

    <div style="position:absolute; bottom:0; left:0; right:0; z-index:4; pointer-events:none;">
        <svg viewBox="0 0 1440 60" fill="none" preserveAspectRatio="none"
             style="width:100%; display:block; height:60px;">
            <path d="M0 60L1440 60L1440 30C1200 60 960 0 720 20C480 40 240 0 0 30L0 60Z" fill="white"/>
        </svg>
    </div>
</div>

{{-- KONTEN --}}
<div style="background:#fff; padding:3.5rem 0 5rem;">
<div style="max-width:1024px; margin:0 auto; padding:0 1.5rem;">

    <div class="post-content">
        {!! $post->content !!}
    </div>

    {{-- Related Posts --}}
    @if($relatedPosts->count())
    <div style="margin-top:4rem; padding-top:3rem; border-top:1px solid #e5e7eb;">
        <h3 style="font-weight:900; color:#111827; font-size:1.15rem; letter-spacing:-0.02em; margin:0 0 1.5rem;">
            Berita Terkait
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $related)
            <a href="{{ route('berita.show', $related->slug) }}" class="group flex flex-col">
                <div class="relative w-full aspect-[16/10] rounded-2xl overflow-hidden bg-slate-100 mb-3 shadow-sm">
                    @if($related->thumbnail)
                        <img src="{{ Storage::url($related->thumbnail) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-white">
                            <svg class="w-8 h-8 text-primary-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <span class="text-xs text-slate-400 font-medium mb-1">{{ $related->published_at?->format('d M Y') ?? '-' }}</span>
                <h4 class="font-bold text-slate-900 text-sm leading-snug group-hover:text-primary-600 transition-colors line-clamp-2">
                    {{ $related->title }}
                </h4>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <div style="margin-top:3rem;">
        <a href="{{ route('berita.index') }}"
           style="display:inline-flex; align-items:center; gap:6px; padding:0.75rem 1.25rem;
                  border-radius:14px; font-size:0.875rem; font-weight:700;
                  color:#0e7490; text-decoration:none;
                  background:rgba(6,182,212,0.08); border:1px solid rgba(6,182,212,0.2);
                  transition:all .2s;"
           onmouseover="this.style.background='rgba(6,182,212,0.14)'"
           onmouseout="this.style.background='rgba(6,182,212,0.08)'">
            ← Kembali ke semua berita
        </a>
    </div>

</div>
</div>

<style>
.post-content { font-size:1rem; line-height:1.85; color:#374151; }
.post-content h2,.post-content h3 { font-weight:800; color:#111827; letter-spacing:-0.02em; margin:1.5rem 0 0.75rem; }
.post-content h2 { font-size:1.3rem; }
.post-content h3 { font-size:1.1rem; }
.post-content p { margin:0 0 1rem; }
.post-content ul,.post-content ol { padding-left:1.5rem; margin:0 0 1rem; }
.post-content li { margin-bottom:0.4rem; }
.post-content strong { color:#111827; font-weight:700; }
.post-content img { border-radius:16px; margin:1.5rem 0; }
.post-content a { color:#0e7490; text-decoration:underline; }
.post-content blockquote {
    border-left:3px solid #06b6d4; padding:0.75rem 1.25rem;
    background:rgba(6,182,212,0.05); border-radius:0 12px 12px 0;
    margin:1.5rem 0; color:#4b5563; font-style:italic;
}
</style>

@endsection
