@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ═══════════════════════════════════════════════════ --}}
{{-- HERO — Dark Cinematic                               --}}
{{-- ═══════════════════════════════════════════════════ --}}
<section
    x-data="{
        current: 0,
        slides: @js($sliders->map(fn($s) => [
            'image'    => $s->image ? Storage::url($s->image) : asset('images/unnamed.webp'),
            'title'    => $s->title,
            'subtitle' => $s->subtitle,
            'cta_text' => $s->cta_text,
            'cta_link' => $s->cta_link,
        ])->values()->toArray()),
        get total() { return this.slides.length || 1 },
        timer: null,
        start() {
            if (this.total > 1) {
                this.timer = setInterval(() => {
                    this.current = (this.current + 1) % this.total;
                }, 6000);
            }
        },
        go(i)   { this.current = i; clearInterval(this.timer); this.start(); },
        prev()  { this.go((this.current - 1 + this.total) % this.total); },
        next()  { this.go((this.current + 1) % this.total); },
    }"
    x-init="start()"
    class="relative w-full overflow-hidden bg-slate-950 flex items-center h-[80vh] sm:h-[85vh] min-h-[560px] max-h-[850px] font-sans box-border select-none">

    {{-- ── Background Slides: Dibuat Terang & Jelas Kembali (Tanpa Mix-Blend yang Merusak Warna) ── --}}
    <template x-for="(slide, i) in slides" :key="i">
        <div x-show="current === i"
             x-transition:enter="transition-all duration-1000 ease-out"
             x-transition:enter-start="opacity-0 scale-102 filter blur-sm"
             x-transition:enter-end="opacity-70 scale-100 filter blur-0"
             x-transition:leave="transition-all duration-1000 ease-in"
             x-transition:leave-start="opacity-70 scale-100"
             x-transition:leave-end="opacity-0 scale-98"
             class="absolute inset-0 bg-cover bg-center"
             :style="`background-image: url('${slide.image}');`">
        </div>
    </template>

    @if(!$sliders->count())
    <div class="absolute inset-0 bg-cover bg-center opacity-60" style="background-image: url('{{ asset('images/unnamed.webp') }}');"></div>
    @endif

    {{-- ── KUNCI PERBAIKAN: Menggunakan Lapisan Hitam Transparan Solid Rata (Tanpa Gradasi Kaku) ── --}}
    {{-- Slate-950 dengan tingkat opasitas 65% membuat gambar slider tetap cerah merata di sisi kanan --}}
    <div class="absolute inset-0 z-10 bg-slate-950/65"></div>

    {{-- Subtle Ambient Glow dari Config Colors (Primary & Brand) --}}
    <div class="absolute z-10 pointer-events-none top-12 -left-20 w-[450px] h-[450px] bg-brand-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute z-10 pointer-events-none bottom-10 right-10 w-[350px] h-[350px] bg-primary-500/5 rounded-full blur-[100px]"></div>

    {{-- ── Content Utama ── --}}
    <div class="relative z-30 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 flex flex-col justify-start pt-32 sm:justify-center sm:pt-0 h-full">

        {{-- Badge Pendaftaran Premium (Warna Accent-400 Emas) ── --}}
        <div class="inline-flex items-center gap-2 mb-5 px-3 py-1 rounded-full text-[10px] md:text-xs font-black tracking-[0.15em] uppercase text-accent-400 bg-slate-950/80 border border-slate-800/40 w-max shadow-lg">
            <span class="w-1.5 h-1.5 rounded-full bg-accent-400 animate-pulse"></span>
            Penerimaan Siswa Baru {{ date('Y') }} / {{ date('Y') + 1 }}
        </div>

        {{-- TEXT AREA --}}
        <div class="w-full max-w-2xl flex flex-col justify-start box-border space-y-2">

            {{-- HEADLINE TITLE: Gradasi Teks Vokasi dari Biru Primary ke Hijau Brand --}}
            <h1 x-show="slides[current]?.title"
                x-text="slides[current]?.title"
                class="font-black text-3xl sm:text-4xl md:text-5xl lg:text-6xl tracking-tight leading-[1.08] max-w-full break-words line-clamp-2 text-white drop-shadow-sm">
            </h1>

            {{-- SUBTITLE GRADASI ACCENT: Warna Emas Config --}}
            <p x-show="slides[current]?.subtitle"
               x-text="slides[current]?.subtitle"
               class="font-black mb-4 text-base sm:text-lg md:text-xl lg:text-2xl tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-accent-400 to-accent-600 leading-snug break-words line-clamp-2">
            </p>

            {{-- Deskripsi STATIC --}}
            <p class="text-xs sm:text-sm md:text-base text-slate-300 leading-relaxed max-w-md sm:max-w-lg line-clamp-3 font-medium pt-1 drop-shadow-sm">
                Mencetak lulusan unggul, terampil, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan ke perguruan tinggi.
            </p>
        </div>

        {{-- Action Buttons Group --}}
        <div class="flex flex-wrap gap-3 mt-8 sm:mt-10">
            {{-- TOMBOL UTAMA (FIXED): Warna Emas Solid, Teks Pekat, Glow Shadow dari Config --}}
            <a x-show="slides[current]?.cta_text"
               x-text="slides[current]?.cta_text"
               :href="slides[current]?.cta_link || '#'"
               class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-xs sm:text-sm font-black tracking-wider text-slate-950 bg-gradient-to-r from-accent-400 to-accent-500 hover:from-accent-500 hover:to-accent-600 transition-all duration-300 hover:-translate-y-0.5 active:scale-95 shadow-lg shadow-accent-500/10 hover:shadow-gold">
            </a>

            {{-- Pelajari Profil: Translucent Glassmorphism Kaca --}}
            <a href="{{ route('profil.show', 'sejarah') }}"
               class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-xs sm:text-sm font-black tracking-wider text-white bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-all duration-300 hover:-translate-y-0.5 active:scale-95">
                Pelajari Profil
            </a>
        </div>

        {{-- ── CONTROLLER CONTAINER (PANAH-DOTS SEJAJAR SEIMBANG) ── --}}
        <div class="flex items-center gap-4 mt-12 sm:mt-16 group/controls select-none" x-show="total > 1">

            {{-- Tombol Panah Kiri --}}
            <button @click="prev()"
                    class="w-9 h-9 rounded-xl flex items-center justify-center transition-all duration-200 bg-white/5 border border-white/10 text-slate-400 hover:text-white hover:bg-white/10 active:scale-95 backdrop-blur-sm"
                    aria-label="Previous Slide">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Strip Dots Indikator Tengah — Menggunakan bg-accent-400 --}}
            <div class="flex items-center gap-2">
                <template x-for="(slide, i) in slides" :key="i">
                    <button @click="go(i)"
                            :class="current === i ? 'w-8 bg-accent-400 shadow-md shadow-accent-500/20' : 'w-2 bg-white/20'"
                            class="h-1.5 rounded-full transition-all duration-300 hover:bg-white/40"
                            :aria-label="`Go to slide ${i+1}`">
                    </button>
                </template>
            </div>

            {{-- Tombol Panah Kanan --}}
            <button @click="next()"
                    class="w-9 h-9 rounded-xl flex items-center justify-center transition-all duration-200 bg-white/5 border border-white/10 text-slate-400 hover:text-white hover:bg-white/10 active:scale-95 backdrop-blur-sm"
                    aria-label="Next Slide">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- Wave Bottom Curve Menuju Section Stats Putih Bawah ── --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none z-20">
        <svg viewBox="0 0 1440 60" fill="none" preserveAspectRatio="none" class="w-full h-[40px] sm:h-[60px] block">
            <path d="M0 60L1440 60L1440 30C1200 60 960 0 720 20C480 40 240 0 0 30L0 60Z" class="fill-white"/>
        </svg>
    </div>

</section>


{{-- ═══════════════════════════════════════════════════ --}}
{{-- STATS BAR                                           --}}
{{-- ═══════════════════════════════════════════════════ --}}
@php
    $siswa = $stats['siswa'] ?? 300;
    $guru = $stats['guru'] ?? 0;
    $jurusan = $stats['jurusan'] ?? 0;
    $prestasi = $stats['prestasi'] ?? 0;
@endphp

<section class="bg-white border-b border-slate-100 py-0 box-border select-none">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16">

        {{-- GRID SYSTEM DENGAN GARIS PEMBATAS (GARIS GRID DIKEMBALIKAN) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y divide-x divide-slate-100 border-l border-r border-b border-slate-100 lg:border-none lg:divide-y-0">

            {{-- 1. Siswa Aktif — PILAR EMAS ACCENT --}}
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-3 sm:gap-4 px-4 py-6 sm:py-8 transition-all duration-300 hover:bg-accent-50/30 justify-center lg:justify-start group">
                {{-- Icon Bulat Sempurna — Menggunakan warna emas accent config --}}
                <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center bg-accent-50 border border-accent-200/50 shadow-sm transition-transform duration-300 group-hover:scale-105 group-hover:bg-accent-100">
                    <svg class="w-5 h-5 text-accent-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-baseline justify-center sm:justify-start gap-0.5">
                        <span id="js-siswa" class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 tracking-tight leading-none">0</span>
                        <span class="text-lg sm:text-xl font-black text-accent-500">+</span>
                    </div>
                    <p class="text-[11px] sm:text-xs md:text-sm font-semibold text-slate-400 mt-1 sm:mt-1.5 mb-0 tracking-wider">Siswa Aktif</p>
                </div>
            </div>

            {{-- 2. Tenaga Pengajar — PILAR BIRU/TEAL PRIMARY --}}
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-3 sm:gap-4 px-4 py-6 sm:py-8 transition-all duration-300 hover:bg-primary-50/30 justify-center lg:justify-start group">
                {{-- Icon Bulat Sempurna — Menggunakan warna biru/teal primary config --}}
                <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center bg-primary-50 border border-primary-200/50 shadow-sm transition-transform duration-300 group-hover:scale-105 group-hover:bg-primary-100">
                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-baseline justify-center sm:justify-start gap-0.5">
                        <span id="js-guru" class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 tracking-tight leading-none">0</span>
                        <span class="text-lg sm:text-xl font-black text-primary-500">+</span>
                    </div>
                    <p class="text-[11px] sm:text-xs md:text-sm font-semibold text-slate-400 mt-1 sm:mt-1.5 mb-0 tracking-wider">Tenaga Pengajar</p>
                </div>
            </div>

            {{-- 3. Program Keahlian — PILAR HIJAU BRAND YAYASAN --}}
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-3 sm:gap-4 px-4 py-6 sm:py-8 transition-all duration-300 hover:bg-brand-50/30 justify-center lg:justify-start group">
                {{-- Icon Bulat Sempurna — Menggunakan warna hijau brand config --}}
                <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center bg-brand-50 border border-brand-200/50 shadow-sm transition-transform duration-300 group-hover:scale-105 group-hover:bg-brand-100">
                    <svg class="w-5 h-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-baseline justify-center sm:justify-start gap-0.5">
                        <span id="js-jurusan" class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 tracking-tight leading-none">0</span>
                        <span class="text-lg sm:text-xl font-black text-brand-500">+</span>
                    </div>
                    <p class="text-[11px] sm:text-xs md:text-sm font-semibold text-slate-400 mt-1 sm:mt-1.5 mb-0 tracking-wider">Program Keahlian</p>
                </div>
            </div>

            {{-- 4. Prestasi Diraih — PILAR EMERALD SEGAR --}}
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-3 sm:gap-4 px-4 py-6 sm:py-8 transition-all duration-300 hover:bg-emerald-50/30 justify-center lg:justify-start group">
                {{-- Icon Bulat Sempurna — Menggunakan warna emerald hijau segar --}}
                <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center bg-emerald-50 border border-emerald-200/50 shadow-sm transition-transform duration-300 group-hover:scale-105 group-hover:bg-emerald-100">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-baseline justify-center sm:justify-start gap-0.5">
                        <span id="js-prestasi" class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 tracking-tight leading-none">0</span>
                        <span class="text-lg sm:text-xl font-black text-emerald-500">+</span>
                    </div>
                    <p class="text-[11px] sm:text-xs md:text-sm font-semibold text-slate-400 mt-1 sm:mt-1.5 mb-0 tracking-wider">Prestasi Diraih</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- SCRIPT JAVASCRIPT MURNI --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const targets = {
            "js-siswa": {{ $siswa }},
            "js-guru": {{ $guru }},
            "js-jurusan": {{ $jurusan }},
            "js-prestasi": {{ $prestasi }}
        };

        function runCounter(elementId, targetValue) {
            const el = document.getElementById(elementId);
            if (!el || targetValue <= 0) {
                if(el) el.innerText = "0";
                return;
            }

            let current = 0;
            const duration = 1200;
            const frameRate = 30;
            const totalFrames = duration / frameRate;
            const increment = targetValue / totalFrames;

            const timer = setInterval(() => {
                current += increment;
                if (current >= targetValue) {
                    current = targetValue;
                    clearInterval(timer);
                }
                el.innerText = Math.round(current).toLocaleString('id-ID');
            }, frameRate);
        }

        setTimeout(() => {
            Object.keys(targets).forEach(id => {
                runCounter(id, targets[id]);
            });
        }, 200);
    });
</script>

{{-- ========================================== --}}
{{-- 1. PROGRAM KEAHLIAN (Modern Dark Card Room)--}}
{{-- ========================================== --}}
<section class="py-16 md:py-24 bg-white font-sans box-border select-none relative overflow-hidden">

    {{-- ── KUNCI ANTI GAGAL: Efek Bintik Menggunakan Native Inline Style SVG URL Encoded ── --}}
    {{-- Teknik ini dijamin lolos compiler JIT Tailwind dan langsung keluar 100% di layar --}}
    <div class="absolute inset-0 pointer-events-none z-0"
         style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ccircle cx=%272%27 cy=%272%27 r=%272%27 fill=%27rgba(148, 163, 184, 0.35)%27/%3E%3C/svg%3E'); background-repeat: repeat;">
    </div>

    {{-- Masking Gradasi Halas agar Pola Bintik Memudar Transparan Elegan ke Samping & Bawah --}}
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-white via-transparent to-white opacity-80"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-white via-transparent to-white opacity-80"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- ── HEADER SECTION ── --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-12">
            <div>
                {{-- SINKRON: Menggunakan warna emas brand-600 --}}
                <div class="inline-flex items-center gap-2 mb-3 text-xs font-bold uppercase tracking-widest text-brand-600">
                    <span class="w-4 h-px bg-brand-400"></span>
                    Program Keahlian
                    <span class="w-4 h-px bg-brand-400"></span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-none">
                    Pilih Jurusan<br>
                    <span class="text-brand-600">yang Tepat Untukmu</span>
                </h2>
            </div>
            <a href="{{ url('/program') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-500 hover:text-brand-600 transition-colors flex-shrink-0 group">
                Lihat Semua Jurusan
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- ── CARDS GRID DENGAN STYLE TAILWIND MODERN ── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse($programs as $program)
            <a href="{{ url('/program/' . $program->slug) }}" class="group block rounded-xl overflow-hidden border border-slate-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-brand-200">

                {{-- Cover Image --}}
                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-brand-50 to-white">
                    @if($program->cover_image)
                        <img src="{{ Storage::url($program->cover_image) }}"
                             alt="{{ $program->name }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-transparent"></div>
                    @else
                        {{-- Fallback: Watermark Kode Jurusan Besar --}}
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="font-black text-7xl text-brand-500/10 tracking-tighter select-none">
                                {{ $program->code }}
                            </span>
                        </div>
                    @endif

                    {{-- Code Badge Transparan Premium --}}
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black tracking-wider uppercase text-brand-600 bg-white/80 border border-brand-100 backdrop-blur-md shadow-sm">
                            {{ $program->code }}
                        </span>
                    </div>
                </div>

                {{-- Content Body --}}
                <div class="p-5 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base mb-2 leading-snug transition-colors group-hover:text-brand-600 tracking-tight">
                            {{ $program->name }}
                        </h3>

                        @if($program->short_desc)
                        <p class="text-sm text-slate-400 leading-relaxed mb-5 line-clamp-2">
                            {{ $program->short_desc }}
                        </p>
                        @endif
                    </div>

                    {{-- Footer Info Internal Card --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                            <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Kuota: <span class="font-bold text-slate-600">{{ $program->quota }}</span> / thn
                        </div>

                        <span class="inline-flex items-center gap-1 text-xs font-bold text-brand-500 transition-all group-hover:gap-1.5">
                            Detail
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </a>

            @empty
            {{-- State Kosong Program --}}
            <div class="col-span-1 md:col-span-3 text-center py-16 border-2 border-dashed border-brand-100 bg-brand-50/20 rounded-2xl">
                <svg class="w-12 h-12 mx-auto mb-3 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p class="text-sm font-semibold text-slate-500">Belum ada program keahlian aktif.</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan melalui CMS Admin menu Program</p>
            </div>
            @endforelse
        </div>

        {{-- ── BOTTOM WIDGET INFO & CTA ── --}}
        <div class="mt-12 p-5 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4 bg-brand-50/40 border border-brand-100/60 relative z-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-brand-100/60 text-brand-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Bingung memilih jurusan? Tim konselor kami siap membantu kamu menemukan jurusan yang paling tepat.
                </p>
            </div>
            <a href="{{ route('kontak.show') }}" class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs font-bold px-4 py-2.5 rounded-xl border border-brand-200 text-brand-600 bg-white shadow-sm hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
                Konsultasi Gratis →
            </a>
        </div>

    </div>
</section>

{{-- ========================================== --}}
{{-- 2. BERITA TERBARU                          --}}
{{-- ========================================== --}}
<section class="py-16 md:py-24 bg-slate-50 font-sans box-border select-none relative overflow-hidden">

    {{-- Decorative Glow Latar Belakang (Aksen Emas) --}}
    <div class="absolute top-1/2 -right-40 w-[400px] h-[400px] bg-primary-500/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- ── HEADER SECTION ── --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-12">
            <div>
                <div class="inline-flex items-center gap-2 mb-3 text-xs font-bold uppercase tracking-widest text-primary-600">
                    <span class="w-4 h-px bg-primary-400"></span>
                    Informasi
                    <span class="w-4 h-px bg-primary-400"></span>
                </div>
                <h2 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-none">
                    Berita &amp; Artikel<br>
                    <span class="text-primary-600">Terbaru</span>
                </h2>
            </div>

            @if($posts->count())
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-primary-500 hover:text-primary-600 transition-colors flex-shrink-0 group">
                Semua Berita
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>

        @if($posts->count())
        {{-- ── JIKA ADA DATA: Tampilkan Clean Magazine Row Cards ── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts->take(3) as $post)
            <a href="{{ route('berita.show', $post->slug) }}" class="group flex flex-col justify-between h-full bg-transparent">

                {{-- Image Media Container (Aspect Ratio Modern) --}}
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

                    {{-- Badge Kategori Premium --}}
                    @if($post->category)
                    <div class="absolute bottom-3 left-3 z-10">
                        <span class="inline-block px-2.5 py-1 rounded-xl text-xs font-bold text-white bg-primary-500/90 backdrop-blur-md shadow-sm">
                            {{ $post->category->name }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Meta Info --}}
                <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium mb-2.5">
                    <svg class="w-3.5 h-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $post->published_at?->format('d M Y') ?? '-' }}
                </div>

                {{-- Text Content --}}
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

                {{-- Action Footer Link --}}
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

        @else
        {{-- ── KEMBALI UTUH: Tampilkan Full Skeleton Card Preview Berita ── --}}
        <div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 animate-pulse mb-12">
                @for($i = 0; $i < 3; $i++)
                <div class="flex flex-col h-full bg-transparent">
                    {{-- Skeleton Image --}}
                    <div class="w-full aspect-[16/10] rounded-2xl bg-slate-200 mb-5 relative">
                        <div class="absolute bottom-3 left-3 w-16 h-5 bg-slate-300 rounded-lg"></div>
                    </div>
                    {{-- Skeleton Meta --}}
                    <div class="h-3 bg-slate-200 rounded w-1/4 mb-3"></div>
                    {{-- Skeleton Title --}}
                    <div class="h-5 bg-slate-200 rounded w-full mb-2"></div>
                    <div class="h-5 bg-slate-200 rounded w-3/4 mb-4"></div>
                    {{-- Skeleton Description --}}
                    <div class="h-3 bg-slate-200 rounded w-5/6 mb-1.5"></div>
                    <div class="h-3 bg-slate-200 rounded w-2/3 mb-6"></div>
                    {{-- Skeleton Border Divider + Link --}}
                    <div class="pt-3 border-t border-slate-200/60 flex justify-between">
                        <div class="h-3 bg-slate-200 rounded w-12"></div>
                    </div>
                </div>
                @endfor
            </div>

            {{-- Info Input Berita CMS --}}
            <div class="py-8 px-6 text-center border border-dashed border-slate-200 bg-white/50 rounded-2xl max-w-xl mx-auto">
                <div class="w-12 h-12 rounded-2xl bg-primary-50 border border-primary-100 mx-auto mb-4 flex items-center justify-center text-primary-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-.586-1.414l-4.5-4.5A2 2 0 0014.5 3H5"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-700 text-sm mb-1">Belum ada berita</h3>
                <p class="text-xs text-slate-400 mb-5 max-w-xs mx-auto">
                    Section ini akan menampilkan 3 berita terbaru secara otomatis setelah kamu menambahkan artikel.
                </p>
                <div class="inline-flex flex-col sm:flex-row items-center gap-2 text-xs text-slate-400">
                    <span class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500">1</span> Buka CMS Admin</span>
                    <svg class="w-3 h-3 text-slate-300 rotate-90 sm:rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500">2</span> Berita &amp; Artikel</span>
                    <svg class="w-3 h-3 text-slate-300 rotate-90 sm:rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500">3</span> Buat Artikel &amp; Terbitkan</span>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>


{{-- ========================================== --}}
{{-- 3. AGENDA KEGIATAN                         --}}
{{-- ========================================== --}}
<section class="py-16 md:py-24 bg-white font-sans box-border select-none relative overflow-hidden border-b border-slate-100">

    {{-- ── KUNCI ANTI GAGAL: Efek Bintik Menggunakan Native Inline Style SVG URL Encoded ── --}}
    {{-- Teknik ini dijamin lolos compiler JIT Tailwind dan langsung keluar 100% di layar --}}
    <div class="absolute inset-0 pointer-events-none z-0"
         style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ccircle cx=%272%27 cy=%272%27 r=%272%27 fill=%27rgba(148, 163, 184, 0.35)%27/%3E%3C/svg%3E'); background-repeat: repeat;">
    </div>

    {{-- Masking Gradasi Halus agar Pola Bintik Memudar Transparan Elegan ke Samping & Bawah --}}
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-white via-transparent to-white opacity-80"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-white via-transparent to-white opacity-80"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- ── HEADER SECTION ── --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-12">
            <div>
                {{-- SINKRON: Menggunakan warna emas primary-600 --}}
                <div class="inline-flex items-center gap-2 mb-3 text-xs font-bold uppercase tracking-widest text-primary-600">
                    <span class="w-4 h-px bg-primary-400"></span>
                    Kalender Kegiatan
                    <span class="w-4 h-px bg-primary-400"></span>
                </div>
                <h2 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-none">
                    Agenda &amp;<br>
                    <span class="text-primary-600">Kegiatan Sekolah</span>
                </h2>
            </div>
            @if($agendas->count())
            {{-- Menggunakan Normal Case Sesuai Kesepakatan Rileks --}}
            <a href="#" class="inline-flex items-center gap-1.5 text-sm font-bold text-primary-500 hover:text-primary-600 transition-colors flex-shrink-0 group">
                Semua kegiatan
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>

        @if($agendas->count())
        {{-- ── JIKA ADA DATA: Tampilkan Horizontal Timeline Rows ── --}}
        <div class="space-y-6">
            @foreach($agendas as $agenda)
            <div class="group relative flex flex-col md:flex-row md:items-center justify-between p-6 bg-white border border-slate-100 rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-primary-200 cursor-pointer">

                <div class="flex items-start sm:items-center gap-5 flex-1 min-w-0">
                    {{-- Date Box Emas/Accent Gradient --}}
                    <div class="flex-shrink-0 w-14 h-14 rounded-xl flex flex-col items-center justify-center text-white bg-gradient-to-br from-primary-400 to-primary-600 shadow-md shadow-primary-500/10">
                        <span class="font-black text-xl leading-none">
                            {{ $agenda->start_date->format('d') }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider opacity-90 mt-0.5">
                            {{ $agenda->start_date->format('M') }}
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <span class="text-[10px] font-extrabold tracking-wider text-primary-500 uppercase block mb-1">
                            {{ $agenda->start_date->translatedFormat('d F Y') }}
                            @if($agenda->end_date && $agenda->end_date->format('Y-m-d') !== $agenda->start_date->format('Y-m-d'))
                                — {{ $agenda->end_date->translatedFormat('d F Y') }}
                            @endif
                        </span>
                        <h4 class="font-bold text-slate-800 text-sm sm:text-base leading-snug tracking-tight group-hover:text-primary-600 transition-colors line-clamp-2">
                            {{ $agenda->title }}
                        </h4>

                        @if($agenda->location)
                        <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium mt-2">
                            <svg class="w-3.5 h-3.5 text-slate-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $agenda->location }}
                        </div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-end mt-4 md:mt-0 pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                    {{-- Menggunakan Normal Case Sesuai Kesepakatan Rileks --}}
                    <a href="#" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-primary-500 to-primary-600 shadow-md shadow-primary-500/20 hover:shadow-lg hover:from-primary-600 hover:to-primary-700 transition-all duration-200">
                        Detail acara
                        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

            </div>
            @endforeach
        </div>

        @else
        {{-- ── KEMBALI UTUH: Tampilkan Full Skeleton Card Preview Agenda ── --}}
        <div>
            <div class="space-y-4 animate-pulse mb-10 relative z-10">
                @for($i = 0; $i < 3; $i++)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 border border-slate-100 rounded-2xl bg-slate-50/60" style="opacity: {{ 1 - ($i * 0.25) }}">
                    <div class="flex items-center gap-4 flex-1">
                        {{-- Date Box Skeleton --}}
                        <div class="w-14 h-14 rounded-xl bg-slate-200 flex-shrink-0"></div>
                        {{-- Text Skeleton --}}
                        <div class="flex-1 space-y-2">
                            <div class="h-2.5 bg-slate-200 rounded w-1/5"></div>
                            <div class="h-4 bg-slate-200 rounded w-3/4"></div>
                            <div class="h-3 bg-slate-200 rounded w-2/5"></div>
                        </div>
                    </div>
                    {{-- Button Skeleton --}}
                    <div class="h-8 bg-slate-200 rounded-xl w-20 mt-4 sm:mt-0"></div>
                </div>
                @endfor
            </div>

            {{-- Panduan Input Agenda --}}
            <div class="p-5 rounded-2xl border border-dashed border-slate-200 bg-slate-50/30 text-center max-w-xl mx-auto relative z-10">
                <p class="text-xs text-slate-400 mb-3 font-semibold font-sans">Tambah agenda via CMS</p>
                <div class="inline-flex flex-wrap items-center justify-center gap-1.5 text-xs text-slate-400 font-medium">
                    <span class="px-2.5 py-1 bg-white border border-slate-100 rounded-xl text-slate-500 font-bold shadow-sm">Admin</span>
                    <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span class="px-2.5 py-1 bg-white border border-slate-100 rounded-xl text-slate-500 font-bold shadow-sm">Agenda Kegiatan</span>
                    <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span class="px-2.5 py-1 bg-white border border-slate-100 rounded-xl text-slate-500 font-bold shadow-sm">Buat Agenda</span>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>


{{-- ========================================== --}}
{{-- 4. PRESTASI SISWA                          --}}
{{-- ========================================== --}}
<section class="py-16 md:py-24 bg-slate-50/50 font-sans box-border select-none relative overflow-hidden">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- ── HEADER SECTION ── --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-12">
            <div>
                <div class="inline-flex items-center gap-2 mb-3 text-xs font-bold uppercase tracking-widest text-accent-600">
                    <span class="w-4 h-px bg-accent-400"></span>
                    Kebanggaan Kami
                    <span class="w-4 h-px bg-accent-400"></span>
                </div>
                <h2 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-none">
                    Prestasi &amp;<br>
                    <span class="text-accent-600">Pencapaian Siswa</span>
                </h2>
            </div>
            @if($achievements->count())
            <a href="#" class="inline-flex items-center gap-1.5 text-sm font-bold text-accent-500 hover:text-accent-600 transition-colors flex-shrink-0 group">
                Semua Prestasi
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>

        @php
            $levelConfig = [
                'nasional'   => ['label' => 'Nasional',   'bg' => 'bg-accent-50/70',    'border' => 'border-accent-200/60',    'text' => 'text-accent-700', 'icon_bg' => 'bg-gradient-to-br from-accent-400 to-accent-600 shadow-md shadow-accent-500/10'],
                'provinsi'   => ['label' => 'Provinsi',   'bg' => 'bg-accent-50/40',    'border' => 'border-accent-100/50',    'text' => 'text-accent-600', 'icon_bg' => 'bg-gradient-to-br from-accent-400 to-accent-500 shadow-md shadow-accent-400/10'],
                'kabupaten'  => ['label' => 'Kabupaten',  'bg' => 'bg-amber-50/40',     'border' => 'border-amber-100/50',     'text' => 'text-amber-700',   'icon_bg' => 'bg-gradient-to-br from-amber-400 to-amber-500 shadow-md shadow-amber-500/10'],
                'kota'       => ['label' => 'Kota',       'bg' => 'bg-amber-50/40',     'border' => 'border-amber-100/50',     'text' => 'text-amber-700',   'icon_bg' => 'bg-gradient-to-br from-amber-400 to-amber-500 shadow-md shadow-amber-500/10'],
                'sekolah'    => ['label' => 'Sekolah',    'bg' => 'bg-slate-50/60',     'border' => 'border-slate-200/60',     'text' => 'text-slate-600',   'icon_bg' => 'bg-gradient-to-br from-slate-400 to-slate-500 shadow-md shadow-slate-400/10'],
            ];
        @endphp

        @if($achievements->count())
        {{-- ── JIKA ADA DATA ── --}}
        @php $nationals = $achievements->filter(fn($a) => $a->level === 'nasional'); @endphp
        @if($nationals->count())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
            @foreach($nationals->take(2) as $achievement)
            @php $c = $levelConfig[$achievement->level] ?? $levelConfig['sekolah']; @endphp
            <div class="group flex items-center gap-5 p-5 rounded-2xl border bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl {{ $c['bg'] }} {{ $c['border'] }}">

                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 {{ $c['icon_bg'] }}">
                    <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase text-white {{ $c['icon_bg'] }}">
                            🏆 {{ $c['label'] }}
                        </span>
                        <span class="text-xs text-slate-400 font-medium">{{ $achievement->year }}</span>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm sm:text-base leading-snug group-hover:text-accent-600 transition-colors line-clamp-2">
                        {{ $achievement->title }}
                    </h4>
                    @if($achievement->student_name ?? null)
                    <p class="text-xs text-slate-400 font-medium mt-1">{{ $achievement->student_name }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        @php
            $others = $nationals->count()
                ? $achievements->filter(fn($a) => $a->level !== 'nasional')->take(6)
                : $achievements->take(6);
        @endphp

        @if($others->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($others as $achievement)
            @php $c = $levelConfig[$achievement->level] ?? $levelConfig['sekolah']; @endphp
            <div class="group flex items-start gap-4 p-4 rounded-2xl bg-white border border-slate-100 shadow-sm transition-all duration-200 hover:border-accent-200 hover:shadow-md hover:-translate-y-0.5">

                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 border {{ $c['bg'] }} {{ $c['border'] }}">
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-black tracking-wider uppercase border {{ $c['bg'] }} {{ $c['text'] }} {{ $c['border'] }}">
                            {{ $c['label'] }}
                        </span>
                        <span class="text-xs text-slate-300 font-medium">{{ $achievement->year }}</span>
                    </div>
                    <h4 class="font-bold text-slate-700 text-sm leading-snug group-hover:text-accent-600 transition-colors line-clamp-2">
                        {{ $achievement->title }}
                    </h4>
                    @if($achievement->student_name ?? null)
                    <p class="text-xs text-slate-400 font-medium mt-1 truncate">{{ $achievement->student_name }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        @else
        {{-- ── KEMBALI UTUH: Tampilkan Full Skeleton Card Preview Prestasi ── --}}
        <div>
            {{-- 2 Featured Skeleton Row --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5 animate-pulse">
                @for($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-5 p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-slate-200 flex-shrink-0"></div>
                    <div class="flex-grow space-y-2.5">
                        <div class="h-3.5 bg-slate-200 rounded w-24"></div>
                        <div class="h-4 bg-slate-200 rounded w-full"></div>
                        <div class="h-4 bg-slate-200 rounded w-5/6"></div>
                    </div>
                </div>
                @endfor
            </div>

            {{-- 6 Grid Secondary Skeleton List --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8 animate-pulse">
                @for($i = 0; $i < 6; $i++)
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-slate-100/80 shadow-sm
                            @if($i >= 2 && $i < 4) opacity-70 @elseif($i >= 4) opacity-40 @endif">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 flex-shrink-0 mt-0.5"></div>
                    <div class="flex-grow space-y-2">
                        <div class="h-3 bg-slate-200 rounded w-16"></div>
                        <div class="h-4 bg-slate-200 rounded w-full"></div>
                        <div class="h-4 bg-slate-200 rounded w-3/4"></div>
                    </div>
                </div>
                @endfor
            </div>

            {{-- Panduan Input Administrasi CMS Prestasi --}}
            <div class="text-center py-8 px-5 rounded-2xl border border-dashed border-slate-200 bg-white/50 max-w-xl mx-auto">
                <div class="w-10 h-10 rounded-2xl bg-accent-50 border border-accent-100 mx-auto mb-3 flex items-center justify-center text-accent-500 shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-700 mb-1 text-sm">Belum ada data prestasi</h3>
                <p class="text-xs text-slate-400 mb-5 max-w-xs mx-auto">
                    Tambahkan prestasi siswa via CMS untuk ditampilkan di sini.
                </p>
                <div class="inline-flex flex-wrap items-center justify-center gap-1.5 text-xs text-slate-400 font-medium">
                    <span class="px-2.5 py-1 bg-white border border-slate-100 rounded-xl text-slate-500 font-bold shadow-sm">Admin</span>
                    <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span class="px-2.5 py-1 bg-white border border-slate-100 rounded-xl text-slate-500 font-bold shadow-sm">Prestasi</span>
                    <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span class="px-2.5 py-1 bg-white border border-slate-100 rounded-xl text-slate-500 font-bold shadow-sm">Tambah Prestasi</span>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>

{{-- ========================================== --}}
{{-- 5. MITRA INDUSTRI                          --}}
{{-- ========================================== --}}
<section class="py-20 bg-slate-50 font-sans box-border select-none overflow-hidden relative">
    {{-- Ambient Light Background Dekoratif --}}
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-brand-500/5 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute top-0 left-0 w-96 h-96 bg-primary-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16">

        {{-- ── [KEMBALI UTUH] HEADER SECTION DENGAN STYLING EMAS ACCENT SESUAI KESEPAKATAN ── --}}
        <div class="text-center mb-16">
            {{-- Badge Atas menggunakan accent-600 dari config --}}
            <div class="inline-flex items-center gap-2 mb-3 text-xs font-bold uppercase tracking-widest text-accent-600">
                <span class="w-4 h-px bg-accent-400"></span>
                Kerjasama &amp; Kemitraan
                <span class="w-4 h-px bg-accent-400"></span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-none">
                Mitra <span class="text-accent-600">Industri</span>
            </h2>
            <p class="mt-3 text-sm text-slate-400 max-w-md mx-auto leading-relaxed font-medium">
                Lulusan kami siap diserap industri melalui kemitraan
                dengan perusahaan terpercaya.
            </p>
        </div>

        {{-- ── LAYOUT UTAMA SPLIT PANEL (KIRI INFO, KANAN ENGINE MARQUEE ALPINE) ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

            {{-- [KIRI] PANEL INFORMASI UTAMA (Warna Hijau Brand Yayasan) --}}
            <div class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-brand-900 via-brand-950 to-slate-950 p-8 flex flex-col justify-between border border-brand-800 relative overflow-hidden shadow-xl shadow-brand-950/20 group">
                <div class="absolute inset-0 opacity-[0.015] bg-[linear-gradient(to_right,#fff_1px,transparent_1px),linear-gradient(to_bottom,#fff_1px,transparent_1px)] bg-[size:30px_30px] pointer-events-none"></div>
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-brand-400/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="space-y-4 relative z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl text-[10px] font-black tracking-widest uppercase text-accent-400 bg-accent-950/40 border border-accent-800/40">
                        // OFFICIAL PARTNERS
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-[1.15]">
                        Jaringan<br>Industri <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent-400 to-amber-300">Global.</span>
                    </h2>
                    <p class="text-xs text-slate-400 leading-relaxed font-medium">
                        Kami menghubungkan bakat siswa dengan kebutuhan nyata di industri teknologi dan otomotif dunia melalui integrasi sistem link &amp; match.
                    </p>
                </div>

                <div class="pt-8 relative z-10">
                    <a href="{{ route('kontak.show') }}" class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-xs font-black uppercase tracking-wider text-slate-950 bg-gradient-to-r from-accent-400 to-accent-500 shadow-lg shadow-accent-500/10 hover:shadow-gold transition-all duration-300 hover:-translate-y-0.5 active:scale-95">
                        Ajukan Kemitraan
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- [KANAN] PANEL RUNNING MARQUEE (Sleek Dark Card Engine Powered by Alpine.js) --}}
            <div class="lg:col-span-8 rounded-3xl bg-slate-900 border border-slate-800 shadow-xl flex flex-col justify-center py-12 overflow-hidden relative">

                {{-- Label Header Internal Kanan --}}
                <div class="px-8 mb-8 border-l-2 border-accent-500 flex items-center justify-between">
                    <span class="text-xs font-black tracking-widest text-slate-200 uppercase">Mitra Dunia Usaha &amp; Industri</span>
                </div>

                {{-- Transparency Masking Edge (Efek Blur Kanan-Kiri) --}}
                <div class="absolute inset-y-0 left-0 w-20 bg-gradient-to-r from-slate-900 to-transparent z-20 pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 w-20 bg-gradient-to-l from-slate-900 to-transparent z-20 pointer-events-none"></div>

                @if($partners->count())
                {{-- ALPINE COMPONENT RUNNING MOTOR ENGINE --}}
                <div class="space-y-6 relative z-10 w-full"
                     x-data="{
                        speed: 0.5,
                        initMarquee(el, direction) {
                            let content = el.firstElementChild;
                            el.appendChild(content.cloneNode(true));

                            let position = direction === 'left' ? 0 : -content.offsetWidth;
                            const step = () => {
                                if (direction === 'left') {
                                    position -= this.speed;
                                    if (Math.abs(position) >= content.offsetWidth) position = 0;
                                } else {
                                    position += this.speed;
                                    if (position >= 0) position = -content.offsetWidth;
                                }
                                el.style.transform = `translateX(${position}px)`;
                                requestAnimationFrame(step);
                            };
                            requestAnimationFrame(step);
                        }
                     }">

                    {{-- ROW 1: Bergerak ke Kiri (Hover Stop Halus) --}}
                    <div class="overflow-hidden w-full" @mouseenter="speed = 0" @mouseleave="speed = 0.5">
                        <div class="flex items-center gap-4 w-max" x-init="initMarquee($el, 'left')">
                            <div class="flex items-center gap-4 flex-shrink-0">
                                @foreach($partners as $partner)
                                <a href="{{ $partner->url ?? '#' }}" target="{{ $partner->url ? '_blank' : '_self' }}" rel="noopener" class="flex items-center justify-center w-44 h-16 px-4 rounded-2xl border border-slate-800 bg-slate-950/40 backdrop-blur-sm transition-all duration-300 hover:border-accent-500/50 hover:bg-slate-950 group/item shadow-inner">
                                    @if($partner->logo)
                                        <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-7 max-w-full object-contain filter grayscale opacity-40 group-hover/item:grayscale-0 group-hover/item:opacity-100 transition-all duration-300">
                                    @else
                                        <span class="text-xs font-bold text-slate-500 group-hover/item:text-accent-400 transition-colors text-center leading-tight truncate px-1">
                                            {{ $partner->name }}
                                        </span>
                                    @endif
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- ROW 2: Bergerak ke Kanan Berlawanan Arah (Hover Stop Halus) --}}
                    <div class="overflow-hidden w-full" @mouseenter="speed = 0" @mouseleave="speed = 0.5">
                        <div class="flex items-center gap-4 w-max" x-init="initMarquee($el, 'right')">
                            <div class="flex items-center gap-4 flex-shrink-0">
                                @foreach($partners->reverse() as $partner)
                                <a href="{{ $partner->url ?? '#' }}" target="{{ $partner->url ? '_blank' : '_self' }}" rel="noopener" class="flex items-center justify-center w-44 h-16 px-4 rounded-2xl border border-slate-800 bg-slate-950/40 backdrop-blur-sm transition-all duration-300 hover:border-accent-500/50 hover:bg-slate-950 group/item shadow-inner">
                                    @if($partner->logo)
                                        <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-7 max-w-full object-contain filter grayscale opacity-40 group-hover/item:grayscale-0 group-hover/item:opacity-100 transition-all duration-300">
                                    @else
                                        <span class="text-xs font-bold text-slate-500 group-hover/item:text-accent-400 transition-colors text-center leading-tight truncate px-1">
                                            {{ $partner->name }}
                                        </span>
                                    @endif
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
                @else
                {{-- ── KONDISI DATA KOSONG: FULL SKELETON PREVIEW RUNNING TERJAGA UTUH ── --}}
                <div class="space-y-4 relative z-10 opacity-20 w-full"
                     x-data="{ position: 0 }"
                     x-init="setInterval(() => { position -= 0.5; if(Math.abs(position) >= 400) position = 0; $el.firstElementChild.style.transform = `translateX(${position}px)`; }, 16)">
                    <div class="overflow-hidden w-full">
                        <div class="flex items-center gap-4 w-max">
                            <div class="flex items-center gap-4 flex-shrink-0">
                                @for($i = 0; $i < 8; $i++)
                                <div class="w-44 h-16 rounded-2xl border border-slate-800 bg-slate-950/60 flex items-center justify-center p-4">
                                    <div class="bg-slate-800 rounded animate-pulse" style="width: {{ 50 + ($i * 9 % 50) }}px; height: 10px;"></div>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panduan Administrasi Input CMS --}}
                <div class="px-6 mt-6 w-full relative z-10">
                    <div class="p-4 bg-slate-950/50 border border-slate-800/80 rounded-2xl text-center max-w-md mx-auto">
                        <p class="text-[11px] text-slate-400 font-semibold mb-2">Buka CMS Admin → Mitra Industri → Tambah Mitra</p>
                        <div class="inline-flex items-center gap-1.5 text-[10px] text-accent-400 font-bold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-accent-500 animate-ping"></span> Waiting For CMS Input
                        </div>
                    </div>
                </div>
                @endif
            </div>

        </div>

    </div>
</section>


{{-- ========================================== --}}
{{-- 6. CTA SPMB                                --}}
{{-- ========================================== --}}
<section class="py-20 md:py-28 bg-slate-950 font-sans box-border select-none relative overflow-hidden border-b border-slate-800/80">

    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-accent-500/10 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute -bottom-20 right-1/4 w-[350px] h-[350px] bg-accent-500/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        <div class="w-full bg-gradient-to-br from-brand-950 via-brand-950 to-slate-950 rounded-3xl p-6 sm:p-10 md:p-16 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] relative overflow-hidden group">
            <div class="absolute inset-0 pointer-events-none opacity-[0.015] bg-[linear-gradient(to_right,#fff_1px,transparent_1px),linear-gradient(to_bottom,#fff_1px,transparent_1px)] bg-[size:40px_40px] [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center relative z-10">

                <div class="lg:col-span-7 space-y-6">
                    @if($activeYear && $activeYear->spmb_open)
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold tracking-wider uppercase text-emerald-400 bg-emerald-950/40 border border-emerald-800/60 shadow-sm shadow-emerald-950/50">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Pendaftaran Sedang Dibuka
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold tracking-wider uppercase text-accent-400 bg-accent-950/40 border border-accent-800/60 shadow-sm shadow-amber-950/50">
                            <span class="w-2 h-2 rounded-full bg-accent-400 animate-pulse"></span>
                            Segera Dibuka {{ date('Y') }}/{{ date('Y')+1 }}
                        </div>
                    @endif

                    <h2 class="font-black text-white text-3xl sm:text-4xl md:text-5xl lg:text-6xl tracking-tight leading-[1.1]">
                        Bergabunglah<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent-400 to-accent-300">
                            Bersama Kami
                        </span><br>
                        Sekarang!
                    </h2>

                    <p class="text-sm sm:text-base text-slate-400 leading-relaxed max-w-xl">
                        Daftarkan dirimu dan raih masa depan cerah bersama
                        ribuan alumni SMK Al-Amien yang sukses di berbagai bidang.
                    </p>

                    <div class="flex flex-wrap gap-3 pt-2">
                        @if($activeYear && $activeYear->spmb_open)
                        <a href="{{ route('spmb.create') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-accent-500 to-accent-600 hover:from-accent-600 hover:to-accent-700 shadow-md shadow-accent-500/20 transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Daftar Sekarang
                        </a>
                        @endif

                        <a href="{{ route('spmb.index') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl text-sm font-bold text-slate-300 bg-slate-900 border border-slate-800 hover:bg-slate-800/80 hover:text-white transition-all duration-200 hover:-translate-y-0.5">
                            Info SPMB
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>

                        <a href="{{ route('kontak.show') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl text-sm font-bold text-slate-500 hover:text-slate-400 transition-colors">
                            Hubungi Kami
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2 p-5 rounded-2xl bg-slate-950/60 border border-slate-800/80 flex items-center gap-4 shadow-sm">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 bg-accent-950/60 border border-accent-900 text-accent-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-600">Tahun Ajaran</p>
                            <p class="font-extrabold text-white text-base mt-0.5 tracking-tight">
                                {{ $activeYear ? $activeYear->name : date('Y').'/'.(date('Y')+1) }}
                            </p>
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800/80 shadow-sm flex flex-col justify-between">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center bg-emerald-950/60 border border-emerald-900/60 text-emerald-400 mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-200 mb-0.5">Syarat Mudah</p>
                            <p class="text-[11px] text-slate-500 leading-snug">Lulusan SMP/MTs sederajat</p>
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800/80 shadow-sm flex flex-col justify-between">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center bg-accent-950/60 border border-accent-900/60 text-accent-400 mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-200 mb-0.5">Pendaftaran</p>
                            <p class="text-[11px] text-slate-500 leading-snug">Online & gratis biaya</p>
                        </div>
                    </div>

                    <div class="sm:col-span-2 p-5 rounded-2xl bg-accent-950/20 border border-accent-900/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
                        <div>
                            <p class="text-xs font-bold text-slate-200 mb-0.5">Sudah mendaftar?</p>
                            <p class="text-[11px] text-slate-400">Cek status pendaftaran kamu di sini</p>
                        </div>
                        <a href="{{ route('spmb.check') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-accent-400 bg-slate-900 border border-accent-800 hover:bg-accent-900/60 transition-all active:scale-95 duration-200 shadow-sm">
                            Cek Status
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
