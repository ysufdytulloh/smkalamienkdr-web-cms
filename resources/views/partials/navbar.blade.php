@php
    $programs = \App\Models\Program::where('is_active', true)->orderBy('order')->get();
    $navLinks = [
        ['label' => 'Beranda',   'route' => 'home'],
        ['label' => 'Berita',    'route' => 'berita.index'],
        ['label' => 'Galeri',    'route' => 'galeri.index'],
        ['label' => 'Info SPMB', 'route' => 'spmb.index'],
        ['label' => 'Kontak',    'route' => 'kontak.show'],
    ];
@endphp

<div x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 40 })"
     @window:resize.debounce.100ms="if (window.innerWidth >= 1024) open = false">

    {{-- ── 1. EFEK BLUR PENUTUP WEB (BACKDROP OVERLAY) ── --}}
    <div x-show="open"
         @click="open = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-950/40 backdrop-blur-md z-40 lg:hidden"
         style="display: none;">
    </div>

    <header class="fixed top-0 left-0 right-0 z-50 px-4 pt-4 font-sans box-border">

        {{-- ── FLOATING NAV BAR PREMIUM CLASS ── --}}
        <nav :class="scrolled
                        ? 'bg-slate-950/75 backdrop-blur-md shadow-xl shadow-black/40 ring-1 ring-white/10'
                        : 'bg-slate-950/40 backdrop-blur-sm ring-1 ring-white/5'"
             class="mx-auto max-w-7xl rounded-2xl transition-all duration-500 px-5 h-14 flex items-center justify-between border-b border-white/[0.03]">

            {{-- ── LEFT: Logo & Brand (Full Tailwind Integration) ── --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0 group">
                @if(file_exists(public_path('images/ugoiki.png')))
                <img src="{{ asset('images/ugoiki.png') }}" alt="Logo SMK Al-Amien" class="w-8 h-8 object-contain flex-shrink-0 transition-transform duration-300 group-hover:scale-105 group-hover:rotate-3">
                @endif

                <div class="flex flex-col leading-none">
                    <span class="font-black text-sm tracking-tight text-accent-400 uppercase leading-none group-hover:text-accent-300 transition-colors duration-200">
                        SMK AL-AMIEN<span class="text-primary-400 font-extrabold transition-colors duration-300 group-hover:text-accent-400">.</span>
                    </span>
                    <span class="text-[7px] font-black text-slate-400 tracking-widest uppercase mt-1">
                        Vocational High School
                    </span>
                </div>
            </a>

            {{-- ── RIGHT: Desktop Menu (Micro Interaction Enabled) ── --}}
            <div class="hidden lg:flex items-center gap-1">
                {{-- 1. Beranda Desktop --}}
                @unless(request()->routeIs('home'))
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/[0.06] active:scale-95 transition-all duration-200">
                    Beranda
                </a>
                @endunless

                {{-- 2. Profil Dropdown Desktop --}}
                <div class="relative" x-data="{ openDropdown: false }">
                    <button @click="openDropdown = !openDropdown" @click.outside="openDropdown = false" class="flex items-center gap-1 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/[0.06] active:scale-95 transition-all duration-200">
                        Profil
                        <svg class="w-3 h-3 text-slate-500 transition-transform duration-300" :class="openDropdown ? 'rotate-180 text-accent-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openDropdown"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         class="absolute top-full right-0 mt-2 w-56 bg-slate-950/90 backdrop-blur-xl rounded-2xl shadow-2xl shadow-black/60 ring-1 ring-white/10 p-1.5 z-50 border border-white/[0.04]"
                         style="transform-origin: top right; display: none;">
                        @foreach([['Sejarah Sekolah','sejarah'],['Visi & Misi','visi-misi'],['Sambutan Kepala Sekolah','sambutan'],['Struktur Organisasi','struktur-organisasi'],['Akreditasi','akreditasi']] as [$label, $slug])
                        <a href="{{ route('profil.show', $slug) }}" class="block px-4 py-2.5 text-xs font-bold tracking-wide rounded-xl text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-primary-500/10 hover:to-transparent border border-transparent hover:border-primary-500/20 transition-all duration-200">
                            {{ $label }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Program Dropdown Desktop --}}
                <div class="relative" x-data="{ openDropdown: false }">
                    <button @click="openDropdown = !openDropdown" @click.outside="openDropdown = false" class="flex items-center gap-1 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/[0.06] active:scale-95 transition-all duration-200">
                        Program
                        <svg class="w-3 h-3 text-slate-500 transition-transform duration-300" :class="openDropdown ? 'rotate-180 text-accent-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openDropdown"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         class="absolute top-full right-0 mt-2 w-64 bg-slate-950/90 backdrop-blur-xl rounded-2xl shadow-2xl shadow-black/60 ring-1 ring-white/10 p-1.5 z-50 border border-white/[0.04]"
                         style="transform-origin: top right; display: none;">
                        @foreach($programs as $program)
                        <a href="{{ url('/program/' . $program->slug) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-gradient-to-r hover:from-primary-500/10 hover:to-transparent border border-transparent hover:border-primary-500/20 transition-all duration-200 group/item">
                            <div class="w-8 h-8 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center flex-shrink-0 shadow-inner group-hover/item:border-primary-500/30 transition-colors">
                                <span class="text-[10px] font-black text-accent-400 tracking-tighter group-hover/item:text-accent-300">{{ $program->code }}</span>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs font-black text-slate-300 group-hover/item:text-white transition-colors leading-tight truncate">{{ $program->code }}</p>
                                <p class="text-[10px] text-slate-500 leading-tight mt-0.5 truncate font-medium">{{ $program->name }}</p>
                            </div>
                        </a>
                        @endforeach
                        <div class="border-t border-white/[0.06] mt-1.5 pt-1.5 px-1">
                            <a href="{{ url('/program') }}" class="block px-3 py-2 text-[10px] font-black tracking-wider uppercase rounded-xl transition-colors text-accent-400 hover:text-accent-300 hover:bg-accent-500/5 text-center">Lihat Semua Program →</a>
                        </div>
                    </div>
                </div>

                {{-- Links Desktop Sisa --}}
                @foreach($navLinks as $link)
                    @if($link['label'] !== 'Beranda')
                        @unless(request()->routeIs($link['route']))
                        <a href="{{ route($link['route']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/[0.06] active:scale-95 transition-all duration-200">
                            {{ $link['label'] }}
                        </a>
                        @endunless
                    @endif
                @endforeach
            </div>

            {{-- ── Mobile Hamburger Button ── --}}
            <button @click="open = !open" class="lg:hidden p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-all focus:outline-none">
                <svg x-show="!open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>

        {{-- ── MOBILE MENU CONTAINER (GLASS MORPHISM SLIDE DOWN) ── --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 -translate-y-4 scale-[0.98]"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-4 scale-[0.98]"
             class="lg:hidden mx-auto max-w-7xl mt-2 bg-slate-950/90 backdrop-blur-xl rounded-2xl shadow-2xl ring-1 ring-white/10 overflow-hidden border border-white/[0.04]"
             style="display: none;">

            <div class="p-2 space-y-0.5">
                {{-- 1. Mobile Beranda --}}
                @unless(request()->routeIs('home'))
                <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/5 transition-colors">Beranda</a>
                @endunless

                {{-- 2. Mobile Profil Accordion --}}
                <div x-data="{ profilOpen: false }">
                    <button @click="profilOpen = !profilOpen" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                        Profil Sekolah
                        <svg class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="profilOpen ? 'rotate-180 text-accent-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="profilOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="ml-4 mt-0.5 space-y-0.5 border-l border-white/10 pl-2"
                         style="display: none;">
                        @foreach([['Sejarah Sekolah','sejarah'],['Visi & Misi','visi-misi'],['Sambutan','sambutan'],['Struktur Organisasi','struktur-organisasi'],['Akreditasi','akreditasi']] as [$label, $slug])
                        <a href="{{ route('profil.show', $slug) }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white hover:bg-white/5 transition-colors">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Mobile Program Accordion --}}
                <div x-data="{ programOpen: false }">
                    <button @click="programOpen = !programOpen" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                        Program Keahlian
                        <svg class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="programOpen ? 'rotate-180 text-accent-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="programOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="ml-4 mt-0.5 space-y-0.5 border-l border-white/10 pl-2"
                         style="display: none;">
                        @foreach($programs as $program)
                        <a href="{{ url('/program/' . $program->slug) }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                            <span class="font-black text-primary-400">{{ $program->code }}</span> — {{ $program->name }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Links Mobile Sisa (Berita, Galeri, SPMB, Kontak) --}}
                @foreach([['Berita','berita.index'], ['Galeri','galeri.index'], ['Info SPMB','spmb.index'], ['Kontak','kontak.show']] as [$label,$route])
                    @unless(request()->routeIs($route))
                    <a href="{{ route($route) }}" class="block px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white hover:bg-white/5 transition-colors">{{ $label }}</a>
                    @endunless
                @endforeach
            </div>
        </div>
    </header>
</div>
