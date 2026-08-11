@php
    // Route::has() menjaga tautan yang route-nya belum terdaftar tetap tersembunyi,
    // bukan melempar error.
    $navGroups = [
        // Menu Profil mengikuti isi tabel pages (lihat Page::profilNav()), bukan daftar
        // tetap di kode — halaman profil baru yang dibuat admin langsung muncul di sini.
        'Profil' => collect(\App\Models\Page::profilNav())
            ->map(fn ($p) => ['label' => $p['title'], 'route' => 'profil.show', 'params' => ['slug' => $p['slug']]])
            ->all(),
        'Akademik' => [
            ['label' => 'Jurusan', 'route' => 'program.index'],
            ['label' => 'Guru', 'route' => 'teachers.index'],
            ['label' => 'Fasilitas', 'route' => 'facilities.index'],
            ['label' => 'Ekstrakurikuler', 'route' => 'extracurriculars.index'],
        ],
        'Informasi' => [
            ['label' => 'Berita', 'route' => 'berita.index'],
            ['label' => 'Agenda', 'route' => 'agendas.index'],
            ['label' => 'Pengumuman', 'route' => 'announcements.index'],
            ['label' => 'Galeri', 'route' => 'galeri.index'],
            ['label' => 'Prestasi', 'route' => 'achievements.index'],
            ['label' => 'Alumni', 'route' => 'alumni.index'],
            ['label' => 'Unduhan', 'route' => 'downloads.index'],
        ],
    ];

    $navUrl = fn (array $item) => Route::has($item['route']) ? route($item['route'], $item['params'] ?? []) : null;
@endphp

{{--
    scrolled dihitung sejak awal, bukan dimulai dari false: peramban kerap memulihkan
    posisi gulir saat halaman dimuat ulang, dan nilai awal false membuat bayangan
    navbar baru muncul setelah pengguna menggulir lagi.
--}}
<div x-data="{ open: false, scrolled: window.scrollY > 24 }"
     @scroll.window.passive="scrolled = window.scrollY > 24"
     @resize.window.debounce.100ms="if (window.innerWidth >= 1024) open = false">

    {{-- Overlay saat menu ponsel terbuka --}}
    <div x-show="open" x-cloak @click="open = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-hutan-900/30 backdrop-blur-sm lg:hidden"></div>

    {{--
        Latar putih penuh, bukan bg-white/70 + backdrop-blur. Navbar tidak pernah
        menumpuk hero saat diam (main sudah diberi pt-16), jadi transparansi tidak
        memberi apa pun — tapi begitu digulir, judul dan foto di baliknya masih
        terbaca menembus logo dan terlihat kotor. Bayangan tipis muncul saat digulir
        untuk memberi pemisah dengan konten di bawahnya.
    --}}
    <header :class="scrolled ? 'shadow-card border-line' : 'border-transparent'"
            class="fixed inset-x-0 top-0 z-50 border-b bg-white transition-shadow duration-300">
        <nav class="mx-auto flex h-16 max-w-container items-center justify-between px-5 sm:px-8">

            <x-logo />

            {{-- Menu desktop --}}
            <div class="hidden lg:flex lg:items-center lg:gap-1">
                <a href="{{ route('home') }}"
                   class="rounded-pill px-4 py-2 text-[14px] font-semibold transition-colors {{ request()->routeIs('home') ? 'text-hijau-500' : 'text-ink hover:text-hijau-500' }}">
                    Beranda
                </a>

                @foreach($navGroups as $group => $items)
                    @continue(empty($items))
                    <div class="relative" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                        <button @click="menuOpen = !menuOpen"
                                class="flex items-center gap-1.5 rounded-pill px-4 py-2 text-[14px] font-semibold text-ink transition-colors hover:text-hijau-500">
                            {{ $group }}
                            <svg class="h-3 w-3 transition-transform duration-200" :class="menuOpen && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="menuOpen" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="absolute left-0 top-full mt-2 w-60 rounded-card border border-line bg-white p-2 shadow-lift">
                            @foreach($items as $item)
                                @if($url = $navUrl($item))
                                    <a href="{{ $url }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-mint-50 hover:text-hijau-500">
                                        {{ $item['label'] }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <a href="{{ route('kontak.show') }}"
                   class="rounded-pill px-4 py-2 text-[14px] font-semibold transition-colors {{ request()->routeIs('kontak.show') ? 'text-hijau-500' : 'text-ink hover:text-hijau-500' }}">
                    Kontak
                </a>
            </div>

            {{-- Ajakan utama + tombol menu ponsel --}}
            <div class="flex items-center gap-2">
                <a href="{{ route('spmb.index') }}" class="btn-kuning btn-sm hidden sm:inline-flex">
                    Daftar SPMB
                </a>
                <button @click="open = !open" class="rounded-xl p-2 text-ink hover:bg-mint-50 lg:hidden" aria-label="Buka menu">
                    <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Menu ponsel --}}
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="border-t border-line bg-white lg:hidden">
            <div class="max-h-[75vh] space-y-1 overflow-y-auto px-5 py-4">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-mint-50">Beranda</a>

                @foreach($navGroups as $group => $items)
                    @continue(empty($items))
                    <div x-data="{ groupOpen: false }">
                        <button @click="groupOpen = !groupOpen" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-mint-50">
                            {{ $group }}
                            <svg class="h-4 w-4 transition-transform duration-200" :class="groupOpen && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="groupOpen" x-cloak class="ml-3 space-y-0.5 border-l border-line pl-3">
                            @foreach($items as $item)
                                @if($url = $navUrl($item))
                                    <a href="{{ $url }}" class="block rounded-xl px-3 py-2 text-sm text-muted hover:bg-mint-50 hover:text-hijau-500">
                                        {{ $item['label'] }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <a href="{{ route('kontak.show') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-mint-50">Kontak</a>
                <a href="{{ route('spmb.index') }}" class="btn-kuning mt-3 w-full">Daftar SPMB</a>
            </div>
        </div>
    </header>
</div>
