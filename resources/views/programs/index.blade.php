@extends('layouts.app')

@section('title', 'Program Keahlian')

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- 1. PREMIUM CINEMATIC HERO — INTEGRATED BENTO CURVE OVERLAP                 --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div class="relative overflow-hidden bg-brand-950 font-sans select-none pt-24 pb-32 md:pb-40 flex items-center z-10">

    {{-- Latar Belakang Hijau Gelap Ponpes Islami Solid dengan Masking Gradasi --}}
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-brand-950 via-brand-900 to-slate-950"></div>

    {{-- Safe Dot Matrix Pattern Overlay Lembut --}}
    <div class="absolute inset-0 pointer-events-none z-10 opacity-30"
         style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ccircle cx=%272%27 cy=%272%27 r=%272%27 fill=%27%23ffffff%27/%3E%3C/svg%3E'); background-repeat: repeat;">
    </div>

    {{-- Huruf Raksasa Backdrop Menyilang Layar Rata Kanan-Kiri ("OUR MAJORS") --}}
    <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 flex justify-center overflow-hidden pointer-events-none select-none">
        <span class="text-[12vw] md:text-[14vw] font-black text-white/[0.02] tracking-widest uppercase leading-none block whitespace-nowrap">
            Our Majors
        </span>
    </div>

    {{-- Ambient Light Soft Aksen Glow Emas & Hijau Terang --}}
    <div class="absolute z-10 pointer-events-none top-4 left-1/4 w-[400px] h-[400px] bg-brand-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute z-10 pointer-events-none bottom-4 right-1/4 w-[350px] h-[350px] bg-accent-500/5 rounded-full blur-[100px]"></div>

    {{-- Container Konten Utama Hero --}}
    <div class="relative z-20 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 text-center space-y-6">

        {{-- Floating Badge Hijau Neon Terang (Future Careers) --}}
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[10px] font-black tracking-[0.2em] uppercase text-emerald-400 bg-emerald-950/60 border border-emerald-500/30 shadow-xl mx-auto">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
            Future Careers
        </div>

        {{-- Typography Judul Bersilangan Warna (Putih + Italic Hijau Toska) --}}
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-black tracking-tight leading-[1.1] text-white">
            Program <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-400 italic font-medium">Keahlian</span>
        </h1>

        {{-- Deskripsi Pendek Pendukung Center --}}
        <p class="text-xs sm:text-sm md:text-base text-slate-300/80 leading-relaxed max-w-2xl mx-auto font-medium drop-shadow-sm">
            Sekolah Kejuruan Al-Amien adalah tempat yang penuh dengan peluang dan inovasi! Jelajahi dunia teknologi dan ciptakan masa depan cerah di bidang pilihanmu.
        </p>

        {{-- Quick Header Stats --}}
        <div class="flex flex-wrap justify-center gap-3 pt-2">
            @php $totalQuota = $programs->sum('quota'); @endphp
            <div class="flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white/5 border border-white/10 shadow-sm text-white text-xs font-bold">
                <span class="text-accent-400 font-black text-sm">{{ $programs->count() }}</span> Bidang Keahlian
            </div>
            <div class="flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white/5 border border-white/10 shadow-sm text-white text-xs font-bold">
                <span class="text-emerald-400 font-black text-sm">{{ $totalQuota }}</span> Total Kuota / Thn
            </div>
        </div>
    </div>

    {{-- Potongan Lengkung Bento Asimetris (Rounded-T) --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none z-30 translate-y-[2px]">
        <svg viewBox="0 0 1440 60" fill="none" preserveAspectRatio="none" class="w-full h-[40px] sm:h-[60px] block">
            <path d="M0 60L1440 60L1440 30C1200 60 960 0 720 20C480 40 240 0 0 30L0 60Z" class="fill-white"/>
        </svg>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- 2. MAIN BENTO GRID ROOM (Hijau Gelap Ponpes & Emas Aksen - Match 100%)       --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div class="bg-white min-h-[60vh] pb-24 font-sans select-none relative overflow-hidden -mt-16 pt-12 z-20">

    {{-- Safe Dot Matrix Background --}}
    <div class="absolute inset-0 pointer-events-none z-0"
         style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ccircle cx=%272%27 cy=%272%27 r=%272%27 fill=%27rgba(5,46,22,0.06)%27/%3E%3C/svg%3E'); background-repeat: repeat;">
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- Section Header Text --}}
        <div class="max-w-2xl mb-12 space-y-3">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl text-[10px] font-black tracking-widest uppercase text-brand-700 bg-brand-50 border border-brand-100">
                // Pilihan masa depan
            </div>
            <h2 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                Program Keahlian <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-700 to-brand-900">Unggulan Sekolah</span>
            </h2>
            <p class="text-slate-400 text-xs sm:text-sm font-medium leading-relaxed">
                Kurikulum komprehensif berbasis industri baku yang diselaraskan langsung dengan kebutuhan nyata dunia usaha dan dunia industri korporasi dunia.
            </p>
        </div>

        @if($programs->count())
            @php
                $first = $programs[0];
                $rest  = $programs->skip(1);
            @endphp

            {{-- ── GRID UTAMA: BENTO TIDAK SIMETRIS ENGINE ── --}}
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8 items-stretch">

                {{-- [KIRI] CARD UTAMA BESAR (Makan 3 Kolom di Desktop) - HIJAU GELAP PONPES SOLID --}}
                <div class="lg:col-span-3 flex flex-col justify-between p-6 sm:p-8 bg-gradient-to-br from-brand-950 via-brand-950 to-slate-950 border border-brand-900/60 rounded-[32px] relative overflow-hidden group shadow-xl shadow-brand-950/10 min-h-[380px] lg:min-h-[460px]">
                    <div class="absolute inset-0 opacity-[0.03] bg-[linear-gradient(to_right,#fff_1px,transparent_1px),linear-gradient(to_bottom,#fff_1px,transparent_1px)] bg-[size:30px_30px] pointer-events-none"></div>

                    {{-- Cover Image Image Melayang Transparan --}}
                    @if($first->cover_image)
                        <div class="absolute inset-0 z-0 opacity-15 scale-100 group-hover:scale-105 transition-transform duration-700 bg-cover bg-center filter brightness-50"
                             style="background-image: url('{{ Storage::url($first->cover_image) }}');"></div>
                    @endif

                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 text-[10px] font-black tracking-wider uppercase text-accent-400 bg-brand-900/80 border border-brand-800/80 rounded-xl shadow-sm">
                                {{ $first->code }}
                            </span>
                            <div class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 group-hover:bg-accent-500 group-hover:text-slate-950 transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-black text-white tracking-tight leading-snug group-hover:text-accent-400 transition-colors duration-300">
                            {{ $first->name }}
                        </h3>
                        @if($first->short_desc)
                            <p class="text-slate-400 text-xs sm:text-sm leading-relaxed max-w-xl line-clamp-3 font-medium">
                                {{ $first->short_desc }}
                            </p>
                        @endif
                    </div>

                    <div class="relative z-10 flex items-center justify-between border-t border-brand-900/60 pt-5 mt-6">
                        <div class="flex items-center gap-2 text-xs font-bold text-brand-400 tracking-wide">
                            <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Kuota: <span class="text-white font-black">{{ $first->quota }}</span> siswa / thn
                        </div>
                        <a href="{{ route('program.show', $first->slug) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-black text-slate-950 bg-gradient-to-r from-accent-400 to-accent-500 shadow-md hover:shadow-gold active:scale-95 transition-all duration-200">
                            Detail jurusan
                        </a>
                    </div>
                </div>

                {{-- [KANAN] KOLOM KANAN JURUSAN SISA (Makan 2 Kolom di Desktop) --}}
                @if($programs->count() >= 2)
                    <div class="lg:col-span-2 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            @foreach($rest->take(2) as $program)
                                <a href="{{ route('program.show', $program->slug) }}" class="flex flex-col justify-between p-5 bg-white border border-slate-100 rounded-2xl group transition-all duration-300 hover:shadow-xl hover:border-brand-200 hover:-translate-y-0.5">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <span class="inline-block px-2.5 py-0.5 text-[9px] font-black tracking-wider text-brand-700 bg-brand-50 border border-brand-100 uppercase rounded-lg mb-2 transition-colors duration-300 group-hover:bg-brand-950 group-hover:text-white group-hover:border-brand-950">
                                                {{ $program->code }}
                                            </span>
                                            <h4 class="text-base font-black text-slate-800 tracking-tight group-hover:text-brand-700 transition-colors duration-200">
                                                {{ $program->name }}
                                            </h4>
                                        </div>
                                        <div class="w-7 h-7 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-brand-950 group-hover:text-white transition-all duration-300 transform group-hover:translate-x-0.5">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="text-[11px] text-slate-400 font-bold mt-4 pt-3 border-t border-slate-50">
                                        Kuota: <span class="text-slate-700 font-black">{{ $program->quota }} siswa</span> / thn
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        {{-- Boks Mini Info Stats Kuota & CTA Konsultasi --}}
                        <div class="grid grid-cols-2 gap-4 mt-auto">
                            <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm flex flex-col justify-center text-left">
                                <div class="text-2xl font-black text-slate-900 tracking-tight leading-none">
                                    {{ $programs->sum('quota') }}
                                </div>
                                <span class="text-[10px] sm:text-xs font-bold text-slate-400 mt-1.5 leading-tight uppercase tracking-wide">
                                    Total kuota<br>tersedia
                                </span>
                            </div>

                            <a href="{{ route('kontak.show') }}" class="p-4 rounded-2xl bg-gradient-to-br from-brand-900 via-brand-950 to-slate-950 shadow-md shadow-brand-950/10 flex flex-col justify-center text-left hover:from-brand-950 hover:to-slate-950 transition-all active:scale-95 duration-200 group border border-brand-800/40">
                                <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center mb-1 text-accent-400 group-hover:animate-pulse">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 3H3a2 2 0 00-2 2v14l4-4h16a2 2 0 002-2V5a2 2 0 00-2-2z"/>
                                    </svg>
                                </div>
                                <span class="text-[11px] font-black text-white leading-tight uppercase tracking-wider">
                                    Konsultasi<br><span class="text-accent-400">Hubungi kami</span>
                                </span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        @else
            {{-- Empty State Content Case --}}
            <div class="text-center py-16 px-4 border-2 border-dashed border-slate-200 rounded-3xl max-w-xl mx-auto bg-white shadow-sm">
                <p class="text-sm font-semibold text-slate-500 mb-2">Belum ada data program keahlian yang diaktifkan.</p>
                <p class="text-xs text-slate-400 mb-4">Tambahkan program studi baru sekolah melalui pengelolaan menu CMS Admin.</p>
            </div>
        @endif

    </div>
</div>

@endsection
