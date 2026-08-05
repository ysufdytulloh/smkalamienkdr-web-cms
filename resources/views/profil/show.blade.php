@extends('layouts.app')

@section('title', $page->title)

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- 1. HERO PROFILE SECTION (Clean Black Transparent Overlay + Bento Bottom Curve) --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div class="relative overflow-hidden min-h-[440px] flex items-center bg-slate-950 select-none font-sans rounded-b-[32px] md:rounded-b-[40px] border-b border-white/[0.03] z-10 shadow-xl">

    {{-- Background Frame: Foto Gedung Sekolah --}}
    <div class="absolute inset-0 bg-cover bg-center opacity-85 z-0"
         style="background-image: url('{{ asset('images/unnamed.webp') }}');">
    </div>

    {{-- Overlay Lapisan Hitam Transparan Solid Rata --}}
    <div class="absolute inset-0 z-10 bg-slate-950/75"></div>

    {{-- Ambient Light Soft Glow Mengikuti Identitas Config (Primary & Brand) --}}
    <div class="absolute z-10 pointer-events-none top-8 -left-20 w-[450px] h-[450px] bg-brand-500/5 rounded-full blur-[120px]"></div>
    <div class="absolute z-10 pointer-events-none bottom-4 right-1/4 w-[350px] h-[350px] bg-primary-500/5 rounded-full blur-[100px]"></div>

    {{-- Cinematic Header Line Accent --}}
    <div class="absolute top-0 left-0 right-0 h-px z-20 bg-gradient-to-r from-transparent via-primary-500/30 to-transparent"></div>

    {{-- Content Layout Box --}}
    <div class="relative z-30 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 py-20">
        <div class="w-full max-w-2xl flex flex-col justify-start">

            {{-- Breadcrumb Navigation --}}
            <div class="flex items-center gap-1.5 mb-5 text-[11px] font-bold tracking-wider uppercase text-slate-400">
                <a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition-colors">
                    Beranda
                </a>
                <span class="text-slate-600">/</span>
                <span class="text-primary-400 font-extrabold">Profil sekolah</span>
            </div>

            {{-- Badge Penanda Konten Premium Emas Accent --}}
            <div class="inline-flex items-center gap-2 mb-4 px-3 py-1 rounded-full text-[10px] font-black tracking-[0.15em] uppercase text-accent-400 bg-slate-950/80 border border-slate-800/40 w-max shadow-xl">
                <span class="w-1.5 h-1.5 rounded-full bg-accent-400 animate-pulse"></span>
                Tentang kami
            </div>

            {{-- Title Header: Cinematic Typography --}}
            <h1 class="font-black text-3xl sm:text-4xl md:text-5xl lg:text-6xl tracking-tight leading-[1.1] mb-4 text-white">
                Profil<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent-400 via-amber-400 to-accent-500">SMK Al-Amien</span>
            </h1>

            <p class="text-xs sm:text-sm md:text-base text-slate-300 leading-relaxed max-w-lg mb-8 font-medium drop-shadow-sm">
                Mengenal lebih dekat sejarah, visi, dan misi kami dalam membangun generasi vokasi yang unggul, terampil, dan berakhlak mulia di Kota Kediri.
            </p>

            {{-- ── NAVIGASI TAB UTAMA: Jaminan Utuh, Anti-Potong, Responsive Sempurna ── --}}
            {{-- ── NAVIGASI TAB UTAMA: Ramping & Ringkas - Garansi Anti-Potong Hubungan Layar ── --}}
            <div class="w-full overflow-x-auto overflow-y-hidden [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                <div class="flex flex-row items-center gap-1.5 pb-2 w-max max-w-full">
                    @foreach($profileNav as $nav)
                    <a href="{{ route('profil.show', $nav['slug']) }}"
                       class="inline-flex items-center px-2.5 py-2 rounded-xl text-[11px] font-black transition-all duration-200 shadow-sm border whitespace-nowrap flex-shrink-0
                              {{ $page->slug === $nav['slug']
                                 ? 'bg-accent-500 border-accent-400 text-slate-950 shadow-gold'
                                 : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        {{ $nav['title'] }}
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- 2. MAIN CONTENT ROOM (Light Mode + Safe Dot Matrix Pattern Background)    --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div class="bg-white min-h-[60vh] py-24 font-sans select-none relative overflow-hidden -mt-8 pt-16 z-0">

    {{-- Pattern Bintik-Bintik Halus (Dot Matrix) Lolos Validasi Compiler Safe --}}
    <div class="absolute inset-0 pointer-events-none z-0"
         style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ccircle cx=%272%27 cy=%272%27 r=%272%27 fill=%27rgba(148, 163, 184, 0.35)%27/%3E%3C/svg%3E'); background-repeat: repeat;">
    </div>
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-white via-transparent to-white opacity-80"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 relative z-10">

        {{-- ── 2.1 COMPONENT SECTION: SEJARAH (CONCEPT: THE MILESTONE NARRATIVE GRID) ── --}}
        @if($page->slug === 'sejarah')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            {{-- SEBELAH KIRI (4 Kolom): Header Judul Struktural & Efek Sticky --}}
            <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="space-y-3 border-l-4 border-brand-600 pl-5">
                    <div class="inline-flex items-center gap-2 text-[10px] font-black tracking-widest uppercase text-brand-700">
                        // Masa ke masa
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-[1.15]">
                        Jejak Langkah<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-brand-700 to-accent-600">
                            Perjuangan.
                        </span>
                    </h2>
                </div>

                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-medium pl-6">
                    Melihat kembali lini masa dan tonggak sejarah pendirian SMK Al-Amien Kediri dalam melahirkan generasi vokasi unggulan.
                </p>

                {{-- Mini Frame Foto Sejarah Melayang --}}
                <div class="pl-6 pt-2 hidden lg:block">
                    <div class="relative rounded-2xl overflow-hidden aspect-[16/10] bg-slate-900 border border-slate-100 shadow-md">
                        @if(isset($page->cover_image) && $page->cover_image)
                            <img src="{{ Storage::url($page->cover_image) }}" alt="Cover Sejarah" class="w-full h-full object-cover">
                        @else
                            <img src="{{ asset('images/unnamed.webp') }}" alt="Default Cover" class="w-full h-full object-cover filter brightness-90">
                        @endif
                    </div>
                </div>
            </div>

            {{-- SEBELAH KANAN (8 Kolom): Alur Histori Naratif Bersih --}}
            <div class="lg:col-span-8">
                @if(isset($page->content) && $page->content)
                <div class="relative pl-2">
                    <div class="profil-content text-slate-600 prose prose-slate max-w-none font-medium text-justify leading-relaxed">
                        {!! $page->content !!}
                    </div>
                </div>
                @else
                {{-- TAMPILAN TIMELINE AUTOMATIC (Jika konten CMS kosong) --}}
                <div class="relative border-l-2 border-slate-100 pl-8 space-y-8 ml-4">

                    {{-- Node 1 --}}
                    <div class="relative group/node">
                        <div class="absolute left-[-41px] top-1 w-5 h-5 rounded-full bg-white border-4 border-brand-600 group-hover/node:bg-brand-600 transition-colors shadow-sm z-10 flex items-center justify-center"></div>
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 transition-all duration-300 group-hover/node:bg-white group-hover/node:shadow-md group-hover/node:border-brand-200">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase bg-brand-50 text-brand-700 border border-brand-100 mb-2">
                                Tahun 2005
                            </span>
                            <h3 class="font-black text-slate-900 text-base mb-1.5 tracking-tight">Awal Mula Pendirian</h3>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium">SMK Al-Amien resmi didirikan di bawah naungan Yayasan Pondok Pesantren Al-Amien Kota Kediri, mengusung misi integrasi keahlian praktis dan nilai-nilai akhlakul karimah.</p>
                        </div>
                    </div>

                    {{-- Node 2 --}}
                    <div class="relative group/node">
                        <div class="absolute left-[-41px] top-1 w-5 h-5 rounded-full bg-white border-4 border-primary-500 group-hover/node:bg-primary-500 transition-colors shadow-sm z-10 flex items-center justify-center"></div>
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 transition-all duration-300 group-hover/node:bg-white group-hover/node:shadow-md group-hover/node:border-primary-200">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase bg-primary-50 text-primary-600 border border-primary-100 mb-2">
                                Tahun 2008
                            </span>
                            <h3 class="font-black text-slate-900 text-base mb-1.5 tracking-tight">Akreditasi & Pengakuan Resmi</h3>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium">Menerima sertifikasi akreditasi resmi dari Badan Akreditasi Nasional (BAN-SM), mengukuhkan posisi sekolah sebagai penyalur pendidikan vokasi yang sah dan bermutu.</p>
                        </div>
                    </div>

                    {{-- Node 3 --}}
                    <div class="relative group/node">
                        <div class="absolute left-[-41px] top-1 w-5 h-5 rounded-full bg-white border-4 border-accent-500 group-hover/node:bg-accent-500 transition-colors shadow-sm z-10 flex items-center justify-center"></div>
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 transition-all duration-300 group-hover/node:bg-white group-hover/node:shadow-md group-hover/node:border-accent-200">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase bg-accent-50 text-accent-700 border border-accent-100 mb-2">
                                Tahun 2015
                            </span>
                            <h3 class="font-black text-slate-900 text-base mb-1.5 tracking-tight">Ekspansi Laboratorium Kejuruan</h3>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium">Melakukan perombakan besar pada sarana prasarana dengan membangun laboratorium komputer teknik dan bengkel otomotif modern standar industri baku.</p>
                        </div>
                    </div>

                    {{-- Node 4 --}}
                    <div class="relative group/node">
                        <div class="absolute left-[-41px] top-1 w-5 h-5 rounded-full bg-white border-4 border-emerald-500 group-hover/node:bg-emerald-500 transition-colors shadow-sm z-10 flex items-center justify-center"></div>
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 transition-all duration-300 group-hover/node:bg-white group-hover/node:shadow-md group-hover/node:border-emerald-200">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase bg-emerald-50 text-emerald-600 border border-emerald-100 mb-2">
                                Era Digital — Sekarang
                            </span>
                            <h3 class="font-black text-slate-900 text-base mb-1.5 tracking-tight">Transformasi Link & Match Global</h3>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium">Menerapkan sistem pembelajaran berbasis digital penuh, mempererat kerjasama penyaluran kerja (*link and match*) bersama dunia industri korporasi internasional.</p>
                        </div>
                    </div>

                </div>
                @endif
            </div>
        </div>

        {{-- ── 2.2 COMPONENT SECTION: VISI MISI CARDS (BENTO) ── --}}
        @elseif($page->slug === 'visi-misi')
        <div class="space-y-12">
            <div class="text-center space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl text-[10px] font-black tracking-widest uppercase text-primary-700 bg-primary-50 border border-primary-100">
                    // Arah & tujuan
                </div>
                <h2 class="font-black text-slate-900 text-3xl tracking-tight">Visi & <span class="text-primary-600">Misi</span></h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                {{-- KIRI BENTO: Kotak Visi --}}
                <div class="lg:col-span-5 bg-brand-950 rounded-[36px] p-8 lg:p-10 flex flex-col justify-center relative overflow-hidden group shadow-2xl shadow-brand-950/20">
                    <div class="absolute inset-0 opacity-[0.03] bg-[linear-gradient(to_right,#fff_1px,transparent_1px),linear-gradient(to_bottom,#fff_1px,transparent_1px)] bg-[size:30px_30px] pointer-events-none"></div>
                    <div class="relative z-10 space-y-5">
                        <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center text-accent-400 shadow-inner">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-white tracking-tight">Visi kami</h3>
                        <div class="text-base sm:text-lg text-slate-200 font-bold italic leading-relaxed border-l-4 border-accent-400 pl-4 text-justify prose-invert">
                            @if(isset($page->content) && $page->content)
                                {!! $page->content !!}
                            @else
                                "Terwujudnya SMK Al-Amien Kediri sebagai lembaga vokasi di lingkungan pondok pesantren yang menghasilkan lulusan unggul, profesional, berdaya saing global, serta berakhlakul karimah."
                            @endif
                        </div>
                    </div>
                    <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-accent-500/10 rounded-full blur-3xl pointer-events-none"></div>
                </div>

                {{-- KANAN BENTO: Kotak Misi --}}
                <div class="lg:col-span-7 bg-white rounded-[36px] border border-slate-100 p-8 lg:p-10 shadow-xl shadow-slate-200/40 flex flex-col justify-center">
                    <h3 class="text-xl lg:text-2xl font-black text-slate-900 tracking-tight mb-6">Misi sekolah</h3>
                    <div class="grid grid-cols-1 gap-5">
                        @php
                            $fallbackMisi = [
                                'Menyelenggarakan sistem diklat kejuruan berbasis industri yang adaptif dan inklusif.',
                                'Menanamkan nilai akhlak karimah melalui integrasi kultur pondok pesantren.',
                                'Memperluas bursa kerja nasional lewat integrasi sistem link & match.',
                                'Mengembangkan sarana prasarana laboratorium praktikum penunjang kompetensi IPTEK.'
                            ];
                        @endphp
                        @foreach($fallbackMisi as $misi)
                        <div class="flex items-start gap-3.5 group/misi">
                            <div class="w-6 h-6 rounded-lg bg-emerald-50 border border-emerald-100 flex flex-shrink-0 items-center justify-center text-emerald-500 group-hover/misi:bg-emerald-500 group-hover/misi:text-white transition-all duration-300 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 font-bold leading-relaxed group-hover/misi:text-slate-900 transition-colors">
                                {{ $misi }}
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ── 2.3 COMPONENT SECTION: SAMBUTAN KEPALA SEKOLAH ── --}}
        @elseif($page->slug === 'sambutan')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-4">
                @if(isset($page->cover_image) && $page->cover_image)
                <div class="overflow-hidden rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 aspect-[3/4]">
                    <img src="{{ Storage::url($page->cover_image) }}" alt="Kepala Sekolah" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-full aspect-[3/4] rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 flex flex-col items-center justify-center p-6 gap-3 text-center">
                    <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <p class="text-xs font-bold text-slate-400">Unggah foto resmi pimpinan via CMS</p>
                </div>
                @endif
                <div class="p-5 bg-slate-50 border border-slate-100 rounded-2xl text-center space-y-1">
                    <h4 class="font-black text-slate-900 text-sm">Kepala Sekolah</h4>
                    <p class="text-xs font-extrabold text-primary-600">SMK Al-Amien Kediri</p>
                </div>
            </div>
            <div class="lg:col-span-8 space-y-6">
                <div class="space-y-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-primary-600">Sambutan resmi</p>
                    <h2 class="font-black text-slate-900 text-2xl tracking-tight">Pimpinan Lembaga</h2>
                </div>
                <div class="p-5 rounded-2xl border-l-4 border-primary-500 bg-gradient-to-br from-primary-50/30 via-white to-white">
                    <p class="text-xs sm:text-sm md:text-base text-slate-700 font-bold italic leading-relaxed">
                        "Pendidikan vokasi bukan sekadar melatih keahlian mekanis teknis, melainkan membentuk karakter integritas yang mandiri, adaptif, serta berakhlak mulia di era global."
                    </p>
                </div>
                @if(isset($page->content) && $page->content)
                <div class="profil-content text-slate-600 prose prose-slate max-w-none">
                    {!! $page->content !!}
                </div>
                @endif
            </div>
        </div>

        {{-- ── 2.4 COMPONENT SECTION: STRUKTUR ORGANISASI ── --}}
        @elseif($page->slug === 'struktur-organisasi')
        <div class="w-full max-w-5xl mx-auto space-y-10">
            <div class="text-center space-y-1">
                <h2 class="font-black text-slate-900 text-2xl tracking-tight">Struktur Organisasi</h2>
                <p class="text-xs sm:text-sm text-slate-400 font-medium">Bagan komando dan manajemen operasional internal SMK Al-Amien Kediri</p>
            </div>
            @if(isset($page->cover_image) && $page->cover_image)
            <div class="rounded-3xl overflow-hidden border border-slate-100 shadow-xl max-w-full">
                <img src="{{ Storage::url($page->cover_image) }}" alt="Struktur Organisasi" class="w-full h-auto">
            </div>
            @endif
            @if(isset($page->content) && $page->content)
            <div class="profil-content prose prose-slate max-w-none text-slate-600 pt-4">
                {!! $page->content !!}
            </div>
            @endif
        </div>

        {{-- ── 2.5 COMPONENT SECTION: STATUS AKREDITASI ── --}}
        @elseif($page->slug === 'akreditasi')
        <div class="w-full max-w-3xl space-y-10">
            <div class="space-y-1">
                <h2 class="font-black text-slate-900 text-2xl tracking-tight">Akreditasi Sekolah</h2>
                <p class="text-xs sm:text-sm text-slate-400 font-medium">Pernyataan status mutu resmi dari Badan Akreditasi Nasional Sekolah/Madrasah (BAN-SM)</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center p-6 rounded-3xl border border-accent-200 bg-gradient-to-br from-accent-50/40 via-white to-white shadow-sm">
                <div class="sm:col-span-3 flex justify-center">
                    <div class="w-24 h-24 rounded-full flex flex-col items-center justify-center text-white bg-gradient-to-br from-accent-400 to-accent-600 shadow-lg shadow-accent-500/20 flex-shrink-0">
                        <span class="font-black text-4xl leading-none">A</span>
                        <span class="text-[9px] font-black uppercase tracking-wider opacity-90 mt-0.5">Unggul</span>
                    </div>
                </div>
                <div class="sm:col-span-9 space-y-2 text-center sm:text-left">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100 uppercase">
                        <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Terakreditasi resmi
                    </div>
                    <h3 class="font-black text-slate-900 text-lg tracking-tight">Peringkat Akreditasi A (Sangat Baik)</h3>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach([
                    ['Lembaga penguji', 'BAN-SM', 'text-primary-500'],
                    ['Status kelayakan', 'Aktif Operasional', 'text-emerald-500'],
                    ['Masa berlaku sertifikat', '2024 — 2029', 'text-accent-500']
                ] as $info)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center space-y-1">
                    <p class="text-[9px] font-black uppercase tracking-wider text-slate-400">{{ $info[0] }}</p>
                    <p class="text-sm font-black text-slate-800 tracking-tight {{ $info[2] }}">{{ $info[1] }}</p>
                </div>
                @endforeach
            </div>
            @if(isset($page->cover_image) && $page->cover_image)
            <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-md">
                <img src="{{ Storage::url($page->cover_image) }}" alt="Sertifikat Akreditasi" class="w-full h-auto">
            </div>
            @endif
        </div>
        @endif

        {{-- ── 2.6 PAGINATION BUTTONS ── --}}
        @php
            $currentIndex = collect($profileNav)->search(fn($n) => $n['slug'] === $page->slug);
            $prev = $currentIndex > 0 ? $profileNav[$currentIndex - 1] : null;
            $next = $currentIndex < count($profileNav) - 1 ? $profileNav[$currentIndex + 1] : null;
        @endphp
        <div class="flex items-center justify-between gap-4 mt-16 pt-8 border-t border-slate-100 relative z-10">
            @if($prev)
            <a href="{{ route('profil.show', $prev['slug']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-black text-slate-500 bg-slate-50 border border-slate-200 shadow-sm hover:border-primary-500/30 hover:text-primary-600 hover:bg-white active:scale-95 transition-all duration-200">
                ← {{ $prev['title'] }}
            </a>
            @else
            <div></div>
            @endif

            @if($next)
            <a href="{{ route('profil.show', $next['slug']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-black text-slate-500 bg-slate-50 border border-slate-200 shadow-sm hover:border-primary-500/30 hover:text-primary-600 hover:bg-white active:scale-95 transition-all duration-200">
                {{ $next['title'] }} →
            </a>
            @endif
        </div>

    </div>
</div>

<style>
.profil-content h1, .profil-content h2, .profil-content h3 { font-weight: 900; color: #0f172a; tracking: -0.02em; margin-top: 1.5rem; margin-bottom: 0.75rem; }
.profil-content h1 { font-size: 1.5rem; }
.profil-content h2 { font-size: 1.25rem; }
.profil-content h3 { font-size: 1.1rem; }
.profil-content p { margin-bottom: 1rem; font-size: 0.875rem; font-weight: 500; line-height: 1.7; color: #475569; }
.profil-content ul, .profil-content ol { padding-left: 1.25rem; margin-bottom: 1rem; font-size: 0.875rem; font-weight: 500; color: #475569; list-style-type: disc; }
.profil-content li { margin-bottom: 0.35rem; }
.profil-content img { max-width: 100%; border-radius: 1rem; margin: 1rem 0; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
</style>

@endsection
