@php
    $programs = \App\Models\Program::where('is_active', true)->orderBy('order')->get();
@endphp

{{-- KEMBALI KE HITAM SOLID PEKAT (Gak Pake Transparan Aneh-Aneh, Dijamin Bersih) --}}
<footer class="bg-slate-950 text-slate-400 relative overflow-hidden box-border select-none border-t border-white/[0.03] font-sans">

    {{-- Sorotan Cahaya Lembut Tipis di Latar Belakang --}}
    <div class="absolute top-0 left-1/4 w-96 h-96 rounded-full opacity-10 bg-gradient-to-br from-brand-500 to-transparent blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-80 h-80 rounded-full opacity-5 bg-gradient-to-tl from-primary-400 to-transparent blur-3xl pointer-events-none"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 pt-16 pb-10">
        {{-- Responsive Grid System Footer --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-10">

            {{-- ── Kolom 1: Brand ────────────────── --}}
            <div class="lg:col-span-2">
                {{-- Logo + Teks brand --}}
                <div class="flex items-center gap-3 mb-5">
                    @if(file_exists(public_path('images/ugoiki.png')))
                    <img src="{{ asset('images/ugoiki.png') }}"
                         alt="Logo SMK Al-Amien"
                         class="w-12 h-12 object-contain flex-shrink-0 transition-transform duration-300 hover:scale-105">
                    @endif

                    <div class="flex flex-col leading-none">
                        <span class="font-black text-lg tracking-tight text-accent-400 uppercase leading-none">
                            SMK AL-AMIEN<span class="text-accent-500">.</span>
                        </span>
                        <span class="text-[7px] font-bold text-slate-400 tracking-widest uppercase mt-1">
                            Vocational High School
                        </span>
                    </div>
                </div>

                <p class="text-sm text-slate-500 leading-relaxed max-w-xs font-medium">
                    Sekolah kejuruan unggulan di bawah naungan Yayasan Ponpes Al-Amien Kediri.
                    Membentuk generasi yang cerdas, berakhlak, dan siap kerja.
                </p>
            </div>

            {{-- ── Kolom 2: Kesiswaan (KONTEN ASLI) ── --}}
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-5 border-l-2 border-brand-500 pl-2">Kesiswaan</h4>
                <ul class="space-y-3">
                    @foreach([
                        ['Ekstrakurikuler', '#'],
                        ['Prestasi Siswa',  route('berita.index')],
                        ['Alumni Kami',     '#'],
                        ['Beasiswa',        '#'],
                        ['BK / Konseling',  '#'],
                        ['OSIS',            '#'],
                    ] as [$label, $url])
                    <li>
                        <a href="{{ $url }}"
                           class="text-sm text-slate-500 hover:text-primary-400 transition-colors flex items-center gap-1.5 group">
                            <span class="w-0 group-hover:w-3 h-px bg-primary-500 transition-all duration-300 flex-shrink-0"></span>
                            {{ $label }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- ── Kolom 3: Fasilitas & Info (KONTEN ASLI) ── --}}
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-5 border-l-2 border-brand-500 pl-2">Fasilitas &amp; Info</h4>
                <ul class="space-y-3">
                    @foreach([
                        ['Fasilitas Sekolah', '#'],
                        ['Perpustakaan',      '#'],
                        ['Lab Komputer',      '#'],
                        ['Kantin & Koperasi', '#'],
                        ['Agenda Kegiatan',   '#'],
                        ['Pengumuman',        '#'],
                    ] as [$label, $url])
                    <li>
                        <a href="{{ $url }}"
                           class="text-sm text-slate-500 hover:text-primary-400 transition-colors flex items-center gap-1.5 group">
                            <span class="w-0 group-hover:w-3 h-px bg-primary-500 transition-all duration-300 flex-shrink-0"></span>
                            {{ $label }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- ── Kolom 4: SPMB (KONTEN ASLI) ── --}}
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-5 border-l-2 border-brand-500 pl-2">SPMB / Pendaftaran</h4>
                <ul class="space-y-3">
                    @foreach([
                        ['Info SPMB',          route('spmb.index')],
                        ['Daftar Online',       route('spmb.create')],
                        ['Cek Status',          route('spmb.check')],
                        ['Syarat Pendaftaran',  route('spmb.index')],
                        ['Jadwal SPMB',         route('spmb.index')],
                        ['Download Formulir',   '#'],
                    ] as [$label, $url])
                    <li>
                        <a href="{{ $url }}"
                           class="text-sm text-slate-500 hover:text-primary-400 transition-colors flex items-center gap-1.5 group">
                            <span class="w-0 group-hover:w-3 h-px bg-primary-500 transition-all duration-300 flex-shrink-0"></span>
                            {{ $label }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- ── Kolom 5: Kontak (KONTEN ASLI) ── --}}
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-5 border-l-2 border-brand-500 pl-2">Hubungi Kami</h4>
                <ul class="space-y-4">

                    {{-- Lokasi --}}
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center flex-shrink-0 mt-0.5 shadow-inner">
                            <svg class="w-3.5 h-3.5 text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-600 uppercase tracking-wider mb-0.5 font-bold">Lokasi Utama</p>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">
                                Jl. Ngasinan Raya, Rejomulyo,<br>
                                Kec. Kota, Kota Kediri,<br>
                                Jawa Timur 64129
                            </p>
                        </div>
                    </li>

                    {{-- Telepon --}}
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <svg class="w-3.5 h-3.5 text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-600 uppercase tracking-wider mb-0.5 font-bold">Telepon</p>
                            <a href="tel:03547418131" class="text-xs text-slate-400 hover:text-primary-400 transition-colors font-medium">
                                (0354) 7418131
                            </a>
                        </div>
                    </li>

                    {{-- Email --}}
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <svg class="w-3.5 h-3.5 text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-600 uppercase tracking-wider mb-0.5 font-bold">Email Resmi</p>
                            <a href="mailto:smkalamien.kdr@gmail.com" class="text-xs text-slate-400 hover:text-primary-400 transition-colors font-medium block truncate max-w-[130px] sm:max-w-none">
                                smkalamien.kdr@gmail.com
                            </a>
                        </div>
                    </li>

                </ul>
            </div>

        </div>
    </div>

    {{-- ── WATERMARK BACKGROUND & BOTTOM SUBFOOTER ── --}}
    <div class="relative overflow-hidden border-t border-white/[0.03] bg-slate-950">
        <div class="select-none pointer-events-none absolute inset-0 flex items-center justify-center overflow-hidden z-0">
            <p class="text-[10vw] font-black whitespace-nowrap leading-none tracking-tighter text-slate-800/30 uppercase">
                SMK AL-AMIEN
            </p>
        </div>

        {{-- Sub-Footer Bottom Bar --}}
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-16 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-slate-600 text-center sm:text-left font-medium">
                © {{ date('Y') }} SMK Al-Amien Kediri · Yayasan Ponpes Al-Amien · All rights reserved.
            </p>
            <div class="flex items-center gap-4 text-xs font-bold text-slate-600">
                <a class="hover:text-slate-400 cursor-pointer transition-colors">Kebijakan Privasi</a>
                <span class="text-slate-800">·</span>
                <a class="hover:text-slate-400 cursor-pointer transition-colors">Syarat &amp; Ketentuan</a>
                <span class="text-slate-800">·</span>
                <a href="{{ url('/admin') }}" class="text-slate-500 hover:text-accent-400 hover:font-bold transition-colors">Admin</a>
            </div>
        </div>
    </div>

</footer>
