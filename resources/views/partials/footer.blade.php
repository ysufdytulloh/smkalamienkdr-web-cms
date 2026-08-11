@php
    $footerGroups = [
        'Akademik' => [
            ['label' => 'Jurusan', 'route' => 'program.index'],
            ['label' => 'Guru', 'route' => 'teachers.index'],
            ['label' => 'Fasilitas', 'route' => 'facilities.index'],
            ['label' => 'Ekstrakurikuler', 'route' => 'extracurriculars.index'],
            ['label' => 'Prestasi', 'route' => 'achievements.index'],
            ['label' => 'Alumni', 'route' => 'alumni.index'],
        ],
        'Informasi' => [
            ['label' => 'Berita', 'route' => 'berita.index'],
            ['label' => 'Agenda', 'route' => 'agendas.index'],
            ['label' => 'Pengumuman', 'route' => 'announcements.index'],
            ['label' => 'Galeri', 'route' => 'galeri.index'],
            ['label' => 'Unduhan', 'route' => 'downloads.index'],
            ['label' => 'Kontak', 'route' => 'kontak.show'],
        ],
        'SPMB' => [
            ['label' => 'Info Pendaftaran', 'route' => 'spmb.index'],
            ['label' => 'Daftar Online', 'route' => 'spmb.create'],
            ['label' => 'Cek Status', 'route' => 'spmb.check'],
        ],
    ];
    $footerUrl = fn (array $item) => Route::has($item['route']) ? route($item['route'], $item['params'] ?? []) : null;

    $address   = \App\Models\SiteSetting::get('address');
    $phone     = \App\Models\SiteSetting::get('phone');
    $email     = \App\Models\SiteSetting::get('email');
    $instagram = \App\Models\SiteSetting::get('instagram_url');
@endphp

<footer class="zona bg-gradient-to-br from-hutan-600 via-hutan-800 to-hutan-900 text-white">
    {{-- Gumpalan gradasi: satu kuning hangat di kiri atas, satu hijau di kanan bawah --}}
    <div class="blob bg-kuning-500/[0.16]" style="width:460px;height:460px;left:-150px;top:-160px" aria-hidden="true"></div>
    <div class="blob bg-hijau-400/[0.14]" style="width:420px;height:420px;right:-140px;bottom:-140px" aria-hidden="true"></div>

    {{-- Garis kuning tipis penanda batas atas --}}
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-kuning-500/50 to-transparent" aria-hidden="true"></div>

    {{-- Titik-titik samar --}}
    <svg class="pointer-events-none absolute right-[6%] top-16 hidden h-20 w-[150px] opacity-[0.18] lg:block" viewBox="0 0 150 80" aria-hidden="true">
        <g fill="#FFC93C">
            @foreach([8, 32, 56] as $y)
                @foreach([6, 30, 54, 78] as $x)
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="2.5"/>
                @endforeach
            @endforeach
        </g>
    </svg>

    <div class="relative z-10 mx-auto max-w-container px-5 py-16 sm:px-8">
        <div class="grid grid-cols-2 gap-10 sm:grid-cols-3 lg:grid-cols-5">

            <div class="col-span-2">
                <x-logo invert />
                <p class="mt-5 max-w-xs text-sm leading-relaxed text-white/60">
                    Sekolah menengah kejuruan di bawah naungan Yayasan Pondok Pesantren Al-Amien Kediri.
                    Keterampilan teknis dan pembinaan akhlak berjalan bersama.
                </p>
            </div>

            @foreach($footerGroups as $group => $items)
                <div>
                    <p class="text-[13px] font-bold text-kuning-500">{{ $group }}</p>
                    <ul class="mt-4 space-y-2.5">
                        @foreach($items as $item)
                            @if($url = $footerUrl($item))
                                <li>
                                    <a href="{{ $url }}" class="text-sm text-white/60 transition-colors hover:text-kuning-500">
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        @if($address || $phone || $email || $instagram)
            <div class="mt-14 grid grid-cols-1 gap-6 border-t border-white/10 pt-8 sm:grid-cols-2 lg:grid-cols-4">
                @if($address)
                    <div>
                        <p class="text-[12px] font-semibold text-white/40">Alamat</p>
                        <p class="mt-1.5 text-sm text-white/70">{{ $address }}</p>
                    </div>
                @endif
                @if($phone)
                    <div>
                        <p class="text-[12px] font-semibold text-white/40">Telepon</p>
                        <a href="tel:{{ preg_replace('/\D/', '', $phone) }}" class="mt-1.5 block text-sm text-white/70 hover:text-kuning-500">{{ $phone }}</a>
                    </div>
                @endif
                @if($email)
                    <div>
                        <p class="text-[12px] font-semibold text-white/40">Email</p>
                        <a href="mailto:{{ $email }}" class="mt-1.5 block break-all text-sm text-white/70 hover:text-kuning-500">{{ $email }}</a>
                    </div>
                @endif
                @if($instagram)
                    <div>
                        <p class="text-[12px] font-semibold text-white/40">Instagram</p>
                        <a href="{{ $instagram }}" target="_blank" rel="noopener" class="mt-1.5 block text-sm text-white/70 hover:text-kuning-500">@smkalamienkediri</a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <div class="relative z-10 border-t border-white/10 bg-hutan-900/40">
        <div class="mx-auto flex max-w-container flex-col items-center justify-between gap-3 px-5 py-5 text-xs text-white/40 sm:flex-row sm:px-8">
            <p>&copy; {{ date('Y') }} SMK Al-Amien Kediri &middot; Yayasan Pondok Pesantren Al-Amien</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('kebijakan-privasi') }}" class="hover:text-kuning-500">Kebijakan Privasi</a>
                <a href="{{ url('/admin') }}" class="hover:text-kuning-500">Masuk Admin</a>
            </div>
        </div>
    </div>
</footer>
