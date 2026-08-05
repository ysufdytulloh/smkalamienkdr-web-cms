@extends('layouts.app')
@section('title', $program->name)
@section('content')

@php
$colorMap = [
    'TKJ' => ['gradient'=>'linear-gradient(135deg,#06b6d4,#0e7490)','light'=>'rgba(6,182,212,0.08)','border'=>'rgba(6,182,212,0.2)','text'=>'#0e7490','shadow'=>'rgba(6,182,212,0.3)','badge_bg'=>'rgba(6,182,212,0.2)','badge_border'=>'rgba(6,182,212,0.4)','badge_text'=>'#22d3ee','bar'=>'#06b6d4'],
    'TKR' => ['gradient'=>'linear-gradient(135deg,#10b981,#059669)','light'=>'rgba(16,185,129,0.08)','border'=>'rgba(16,185,129,0.2)','text'=>'#065f46','shadow'=>'rgba(16,185,129,0.3)','badge_bg'=>'rgba(16,185,129,0.2)','badge_border'=>'rgba(16,185,129,0.4)','badge_text'=>'#34d399','bar'=>'#10b981'],
    'TSM' => ['gradient'=>'linear-gradient(135deg,#f59e0b,#d97706)','light'=>'rgba(245,158,11,0.08)','border'=>'rgba(245,158,11,0.2)','text'=>'#92400e','shadow'=>'rgba(245,158,11,0.3)','badge_bg'=>'rgba(245,158,11,0.2)','badge_border'=>'rgba(245,158,11,0.4)','badge_text'=>'#fbbf24','bar'=>'#f59e0b'],
];
$c = $colorMap[$program->code] ?? $colorMap['TKJ'];
@endphp

{{-- HERO — sama seperti profil --}}
<div style="position:relative; overflow:hidden; min-height:420px; display:flex; align-items:center;">

    {{-- Background: foto cover jurusan atau gedung --}}
    @if($program->cover_image)
    <div style="position:absolute; inset:0;
                background-image:url('{{ Storage::url($program->cover_image) }}');
                background-size:cover; background-position:center; z-index:0;"></div>
    @else
    <div style="position:absolute; inset:0;
                background-image:url('{{ asset('images/unnamed.webp') }}');
                background-size:cover; background-position:center; z-index:0;"></div>
    @endif

    <style>
        #program-show-overlay {
            position:absolute; inset:0; z-index:1;
            background: linear-gradient(105deg,
                rgba(15,23,42,0.97) 0%, rgba(15,23,42,0.93) 25%,
                rgba(15,23,42,0.80) 45%, rgba(15,23,42,0.35) 65%,
                rgba(15,23,42,0.05) 100%);
        }
        #program-show-overlay-bottom {
            position:absolute; bottom:0; left:0; right:0; z-index:1;
            background:linear-gradient(to top, rgba(15,23,42,0.6) 0%, transparent 40%);
        }
    </style>
    <div id="program-show-overlay"></div>
    <div id="program-show-overlay-bottom"></div>

    <div style="position:absolute; inset:0; z-index:2; pointer-events:none;
                background-image:radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px);
                background-size:28px 28px;"></div>

    <div style="position:absolute; top:10%; left:-8%; width:450px; height:450px; border-radius:50%;
                background:radial-gradient(circle, rgba(6,182,212,0.08) 0%, transparent 65%);
                filter:blur(40px); z-index:2; pointer-events:none;"></div>

    <div style="position:absolute; top:0; left:0; right:0; height:1px; z-index:3;
                background:linear-gradient(90deg, transparent, rgba(6,182,212,0.5), transparent);"></div>

    <div style="position:relative; z-index:4; width:100%; max-width:1280px;
                margin:0 auto; padding:6rem 1.5rem 5rem;">
        <div style="max-width:55%;" class="program-show-hero">

            {{-- Breadcrumb --}}
            <div style="display:flex; align-items:center; gap:6px; margin-bottom:1.25rem;
                        font-size:0.75rem; color:rgba(255,255,255,0.35);">
                <a href="{{ route('home') }}"
                   style="color:rgba(255,255,255,0.35); text-decoration:none;"
                   onmouseover="this.style.color='rgba(255,255,255,0.7)'"
                   onmouseout="this.style.color='rgba(255,255,255,0.35)'">Beranda</a>
                <span>›</span>
                <a href="{{ route('program.index') }}"
                   style="color:rgba(255,255,255,0.35); text-decoration:none;"
                   onmouseover="this.style.color='rgba(255,255,255,0.7)'"
                   onmouseout="this.style.color='rgba(255,255,255,0.35)'">Program</a>
                <span>›</span>
                <span style="color:rgba(34,211,238,0.7);">{{ $program->code }}</span>
            </div>

            {{-- Badge --}}
            <div style="display:inline-flex; align-items:center; gap:7px; margin-bottom:1.25rem;
                        padding:0.4rem 1rem; border-radius:999px; font-size:0.7rem; font-weight:800;
                        letter-spacing:0.12em; text-transform:uppercase;
                        background:{{ $c['badge_bg'] }}; border:1px solid {{ $c['badge_border'] }};
                        color:{{ $c['badge_text'] }};">
                {{ $program->code }}
            </div>

            {{-- Heading --}}
            <h1 style="margin:0 0 1rem; font-family:'Plus Jakarta Sans',sans-serif; line-height:1.05;">
                <span style="display:block; font-weight:900; color:#ffffff;
                             font-size:clamp(1.8rem,4.5vw,3.5rem); letter-spacing:-0.04em;">
                    {{ $program->name }}
                </span>
            </h1>

            @if($program->short_desc)
            <p style="font-size:clamp(0.85rem,1.8vw,1rem); color:rgba(255,255,255,0.5);
                      max-width:480px; line-height:1.7; margin:0 0 2rem;">
                {{ $program->short_desc }}
            </p>
            @endif

            {{-- CTA --}}
            <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">
                <a href="{{ route('spmb.create') }}"
                   style="display:inline-flex; align-items:center; gap:6px; padding:0.75rem 1.5rem;
                          border-radius:14px; font-size:0.875rem; font-weight:700; color:#fff;
                          text-decoration:none; background:{{ $c['gradient'] }};
                          box-shadow:0 4px 16px {{ $c['shadow'] }}; transition:transform .2s;"
                   onmouseover="this.style.transform='translateY(-2px)'"
                   onmouseout="this.style.transform=''">
                    Daftar Jurusan Ini
                </a>
                <a href="{{ route('kontak.show') }}"
                   style="display:inline-flex; align-items:center; gap:6px; padding:0.75rem 1.25rem;
                          border-radius:14px; font-size:0.875rem; font-weight:600;
                          color:rgba(255,255,255,0.8); text-decoration:none;
                          background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.15);
                          transition:all .2s;"
                   onmouseover="this.style.background='rgba(255,255,255,0.12)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.07)'">
                    Tanya Info
                </a>
            </div>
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
<div style="max-width:1280px; margin:0 auto; padding:0 1.5rem;">

    <div style="display:grid; grid-template-columns:2fr 1fr; gap:3rem; align-items:start;"
         class="program-content-grid">

        {{-- KIRI: Deskripsi + Prospek --}}
        <div>

            {{-- Tentang Program --}}
            @if($program->description)
            <div style="margin-bottom:3rem;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:1.5rem;">
                    <div style="width:4px; height:28px; border-radius:2px; background:{{ $c['gradient'] }};"></div>
                    <h2 style="font-weight:900; color:#111827; font-size:1.3rem;
                               letter-spacing:-0.02em; margin:0;">
                        Tentang Program
                    </h2>
                </div>
                <div class="program-content">
                    {!! $program->description !!}
                </div>
            </div>
            @endif

            {{-- Prospek Kerja --}}
            @if($program->prospek_kerja)
            <div>
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:1.5rem;">
                    <div style="width:4px; height:28px; border-radius:2px; background:{{ $c['gradient'] }};"></div>
                    <h2 style="font-weight:900; color:#111827; font-size:1.3rem;
                               letter-spacing:-0.02em; margin:0;">
                        Prospek Karier
                    </h2>
                </div>
                <div class="program-content">
                    {!! $program->prospek_kerja !!}
                </div>
            </div>
            @endif

            {{-- Empty state --}}
            @if(!$program->description && !$program->prospek_kerja)
            <div style="padding:3rem 2rem; border:2px dashed #e5e7eb; border-radius:20px; text-align:center;">
                <div style="width:52px; height:52px; border-radius:16px; margin:0 auto 1rem;
                            background:{{ $c['light'] }}; display:flex; align-items:center; justify-content:center;">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="{{ $c['text'] }}" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p style="font-weight:600; color:#6b7280; margin:0 0 0.5rem;">Konten belum diisi</p>
                <p style="font-size:0.85rem; color:#9ca3af; margin:0 0 1.25rem;">
                    Tambahkan deskripsi dan prospek kerja via CMS Admin
                </p>
                <a href="{{ url('/admin/programs') }}" target="_blank"
                   style="display:inline-flex; padding:0.6rem 1.25rem; border-radius:12px;
                          font-size:0.85rem; font-weight:700; color:#fff; text-decoration:none;
                          background:{{ $c['gradient'] }};">
                    Edit di CMS →
                </a>
            </div>
            @endif
        </div>

        {{-- KANAN: Info + Jurusan lain --}}
        <div>

            {{-- Info card --}}
            <div style="padding:1.5rem; border-radius:20px; margin-bottom:1.5rem;
                        background:{{ $c['light'] }}; border:1px solid {{ $c['border'] }};">

                <h3 style="font-weight:800; color:#111827; font-size:0.9rem;
                           text-transform:uppercase; letter-spacing:0.06em; margin:0 0 1.25rem;
                           color:#9ca3af;">
                    Info Program
                </h3>

                <div style="display:flex; flex-direction:column; gap:0;">

                    <div style="display:flex; justify-content:space-between; align-items:center;
                                padding:0.875rem 0; border-bottom:1px solid {{ $c['border'] }};">
                        <span style="font-size:0.825rem; color:#6b7280;">Kode</span>
                        <span style="font-size:0.9rem; font-weight:800; color:{{ $c['text'] }};">
                            {{ $program->code }}
                        </span>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center;
                                padding:0.875rem 0; border-bottom:1px solid {{ $c['border'] }};">
                        <span style="font-size:0.825rem; color:#6b7280;">Kuota/Tahun</span>
                        <span style="font-size:0.9rem; font-weight:800; color:#111827;">
                            {{ $program->quota }} Siswa
                        </span>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center;
                                padding:0.875rem 0;">
                        <span style="font-size:0.825rem; color:#6b7280;">Status</span>
                        <span style="display:inline-flex; align-items:center; gap:5px;
                                     font-size:0.8rem; font-weight:700; padding:3px 10px;
                                     border-radius:999px; background:rgba(16,185,129,0.1); color:#059669;">
                            <span style="width:5px; height:5px; border-radius:50%; background:#10b981;"></span>
                            Aktif
                        </span>
                    </div>
                </div>

                <a href="{{ route('spmb.create') }}"
                   style="display:flex; align-items:center; justify-content:center; gap:6px;
                          margin-top:1.25rem; padding:0.875rem; border-radius:14px;
                          font-size:0.875rem; font-weight:700; color:#fff; text-decoration:none;
                          background:{{ $c['gradient'] }};
                          box-shadow:0 4px 14px {{ $c['shadow'] }}; transition:transform .2s;"
                   onmouseover="this.style.transform='translateY(-1px)'"
                   onmouseout="this.style.transform=''">
                    Daftar Sekarang →
                </a>
            </div>

            {{-- Jurusan lain --}}
            @if($otherPrograms->count())
            <div>
                <h3 style="font-weight:700; font-size:0.72rem; text-transform:uppercase;
                           letter-spacing:0.1em; color:#9ca3af; margin:0 0 0.875rem;">
                    Program Lainnya
                </h3>
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach($otherPrograms as $other)
                    @php $oc = $colorMap[$other->code] ?? $colorMap['TKJ']; @endphp
                    <a href="{{ route('program.show', $other->slug) }}"
                       style="display:flex; align-items:center; gap:0.875rem; padding:0.875rem 1rem;
                              border-radius:14px; background:#f8fafc; border:1px solid #f1f5f9;
                              text-decoration:none; transition:all .2s;"
                       onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#e5e7eb'"
                       onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#f1f5f9'">
                        <span style="width:40px; height:40px; border-radius:12px; flex-shrink:0;
                                     background:{{ $oc['light'] }}; border:1px solid {{ $oc['border'] }};
                                     display:flex; align-items:center; justify-content:center;
                                     font-size:0.6rem; font-weight:800; color:{{ $oc['text'] }};">
                            {{ $other->code }}
                        </span>
                        <div style="flex:1; min-width:0;">
                            <p style="font-size:0.8rem; font-weight:700; color:#111827; margin:0 0 2px;">
                                {{ $other->code }}
                            </p>
                            <p style="font-size:0.75rem; color:#9ca3af; margin:0;
                                      white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ Str::limit($other->name, 26) }}
                            </p>
                        </div>
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                             stroke="#d1d5db" stroke-width="2.5" style="flex-shrink:0;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
</div>

<style>
.program-content { font-size:1rem; line-height:1.85; color:#374151; }
.program-content h2,.program-content h3 { font-weight:800; color:#111827; letter-spacing:-0.02em; margin:1.5rem 0 0.75rem; }
.program-content h2 { font-size:1.3rem; }
.program-content h3 { font-size:1.1rem; }
.program-content p { margin:0 0 1rem; }
.program-content ul,.program-content ol { padding-left:1.5rem; margin:0 0 1rem; }
.program-content li { margin-bottom:0.4rem; }
.program-content strong { color:#111827; font-weight:700; }
.program-content blockquote {
    border-left:3px solid #06b6d4; padding:0.75rem 1.25rem;
    background:rgba(6,182,212,0.05); border-radius:0 12px 12px 0;
    margin:1.5rem 0; color:#4b5563; font-style:italic;
}
@media(max-width:768px) {
    .program-show-hero { max-width:100% !important; }
    .program-content-grid { grid-template-columns:1fr !important; }
}
</style>

@endsection
