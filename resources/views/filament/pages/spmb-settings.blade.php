<x-filament-panels::page>

<style>
    /* ── Animations ── */
    .spmb-enter       { animation: spmbIn 0.45s cubic-bezier(0.16,1,0.3,1) both; }
    .spmb-enter-delay { animation: spmbIn 0.45s cubic-bezier(0.16,1,0.3,1) 0.12s both; }
    @keyframes spmbIn {
        from { opacity:0; transform:translateY(14px); }
        to   { opacity:1; transform:translateY(0); }
    }

    /* ── Shine button ── */
    .spmb-btn-shine { position:relative; overflow:hidden; }
    .spmb-btn-shine::after {
        content:''; position:absolute; top:-50%; left:-65%;
        width:40%; height:200%;
        background:rgba(255,255,255,0.13);
        transform:skewX(-15deg);
        transition:left 0.55s ease;
    }
    .spmb-btn-shine:hover::after { left:125%; }

    /* ── Blobs & rings (all CSS to bypass JIT) ── */
    .spmb-blob-a {
        position:absolute; top:-3.5rem; right:-3.5rem;
        width:16rem; height:16rem; border-radius:9999px;
        background:rgba(255,255,255,0.06); filter:blur(48px);
        pointer-events:none;
    }
    .spmb-blob-b {
        position:absolute; bottom:-1rem; left:-1rem;
        width:12rem; height:12rem; border-radius:9999px;
        background:rgba(103,232,249,0.1); filter:blur(56px);
        pointer-events:none;
    }
    .spmb-ring-a {
        position:absolute; bottom:-5.5rem; right:-5.5rem;
        width:20rem; height:20rem; border-radius:9999px;
        border:1px solid rgba(255,255,255,0.06);
        pointer-events:none;
    }
    .spmb-ring-b {
        position:absolute; bottom:-2.5rem; right:-2.5rem;
        width:13rem; height:13rem; border-radius:9999px;
        border:1px solid rgba(255,255,255,0.05);
        pointer-events:none;
    }

    /* ── Icon badge (frosted glass) ── */
    .spmb-icon-badge {
        display:inline-flex; align-items:center; justify-content:center;
        width:3.25rem; height:3.25rem; border-radius:1rem;
        background:rgba(255,255,255,0.18);
        border:1px solid rgba(255,255,255,0.25);
        box-shadow:inset 0 1px 0 rgba(255,255,255,0.15), 0 2px 8px rgba(0,0,0,0.1);
        flex-shrink:0;
    }

    /* ── Step number circle ── */
    .spmb-step-num {
        flex-shrink:0; width:2rem; height:2rem; border-radius:9999px;
        background:rgba(255,255,255,0.22);
        border:1px solid rgba(255,255,255,0.3);
        display:flex; align-items:center; justify-content:center;
        font-size:0.75rem; font-weight:700; color:white;
        box-shadow:inset 0 1px 0 rgba(255,255,255,0.2);
    }

    /* ── Side card ── */
    .spmb-side-card {
        background:#ffffff;
        border:1px solid rgba(0,0,0,0.07);
        border-radius:1.5rem;
        box-shadow:0 1px 4px rgba(0,0,0,0.05);
        display:flex; flex-direction:column; overflow:hidden;
    }
    .dark .spmb-side-card {
        background:rgb(17,24,39);
        border-color:rgba(255,255,255,0.08);
    }

    /* ── Gradient accent bar (top of side card) ── */
    .spmb-accent-bar {
        height:4px; flex-shrink:0;
        background:linear-gradient(90deg, #06b6d4, #0284c7, #6366f1);
    }

    /* ── Lock icon wrapper ── */
    .spmb-lock-wrap {
        width:2.75rem; height:2.75rem; flex-shrink:0;
        border-radius:0.75rem;
        background:rgb(243,244,246);
        border:1px solid rgb(229,231,235);
        display:flex; align-items:center; justify-content:center;
    }
    .dark .spmb-lock-wrap {
        background:rgba(255,255,255,0.05);
        border-color:rgba(255,255,255,0.1);
    }

    /* ── Warning badge ── */
    .spmb-warn {
        display:inline-flex; align-items:center; gap:0.25rem;
        font-size:0.7rem; font-weight:600; color:#d97706;
    }
    .dark .spmb-warn { color:#fbbf24; }

    /* ── Typography ── */
    .spmb-card-title { font-size:0.875rem; font-weight:700; margin:0; color:#111827; }
    .spmb-card-body  { font-size:0.75rem; color:#6b7280; line-height:1.65; margin:0; }
    .dark .spmb-card-title { color:#f9fafb; }
    .dark .spmb-card-body  { color:#9ca3af; }

    /* ── Buttons ── */
    .spmb-btn-primary {
        display:inline-flex; align-items:center; justify-content:center;
        gap:0.5rem; width:100%; padding:0.75rem 1rem;
        border-radius:0.75rem; border:none; cursor:pointer;
        font-size:0.875rem; font-weight:600; color:#ffffff;
        background:linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
        box-shadow:0 2px 10px rgba(8,145,178,0.3);
        transition:transform 0.2s, box-shadow 0.2s;
        text-decoration:none;
    }
    .spmb-btn-primary:hover { transform:translateY(-1px); box-shadow:0 4px 18px rgba(8,145,178,0.38); }
    .spmb-btn-primary:active { transform:translateY(0); }

    .spmb-btn-secondary {
        display:inline-flex; align-items:center; justify-content:center;
        gap:0.5rem; width:100%; padding:0.75rem 1rem;
        border-radius:0.75rem; cursor:pointer;
        font-size:0.875rem; font-weight:600;
        color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;
        transition:background 0.15s;
        text-decoration:none;
    }
    .spmb-btn-secondary:hover { background:#f3f4f6; }
    .dark .spmb-btn-secondary {
        color:#d1d5db; background:rgba(255,255,255,0.04); border-color:rgba(255,255,255,0.1);
    }
    .dark .spmb-btn-secondary:hover { background:rgba(255,255,255,0.08); }
</style>

@if (! $this->hasActiveYear)

    <div class="spmb-enter"
         style="display:grid; grid-template-columns:2fr 1fr; gap:1.25rem; align-items:stretch;">

        {{-- ▌ HERO CARD ──────────────────────────────────────────── --}}
        <div style="position:relative; overflow:hidden; border-radius:1.5rem; padding:2rem;
                    color:white; box-shadow:0 20px 40px rgba(8,100,140,0.25);
                    background:linear-gradient(140deg, #0ea5c9 0%, #0e7490 40%, #0c4a6e 100%);">

            {{-- Decorative layers --}}
            <div class="spmb-blob-a"></div>
            <div class="spmb-blob-b"></div>
            <div class="spmb-ring-a"></div>
            <div class="spmb-ring-b"></div>

            {{-- ✦ Inner content — flex column, top expands, steps pin to bottom --}}
            <div style="position:relative; z-index:10;
                        display:flex; flex-direction:column;
                        height:100%; min-height:260px;">

                {{-- TOP SECTION — grows to fill available space --}}
                <div style="flex:1; display:flex; flex-direction:column; gap:1.1rem;">

                    {{-- Frosted glass icon --}}
                    <div class="spmb-icon-badge">
                        <x-heroicon-o-academic-cap style="width:1.6rem; height:1.6rem; color:rgb(207,250,254);"/>
                    </div>

                    {{-- Eyebrow --}}
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="display:block; width:1.25rem; height:1px; background:rgba(165,243,252,0.5);"></span>
                        <span style="font-size:0.65rem; font-weight:700; letter-spacing:0.12em;
                                     color:rgba(207,250,254,0.8); text-transform:uppercase;">
                            Setup Diperlukan
                        </span>
                    </div>

                    {{-- Heading --}}
                    <div>
                        <h3 style="font-size:1.45rem; font-weight:800; line-height:1.3; color:#ffffff; margin:0;">
                            Konfigurasi Tahun Ajaran
                        </h3>
                        <h3 style="font-size:1.45rem; font-weight:800; line-height:1.3; color:rgb(165,243,252); margin:0;">
                            Belum Aktif
                        </h3>
                    </div>

                    {{-- Description --}}
                    <p style="font-size:0.875rem; line-height:1.65; color:rgba(207,250,254,0.75); max-width:30rem; margin:0;">
                        Sistem mendeteksi belum ada Tahun Ajaran yang diaktifkan.
                        Formulir SPMB dikunci otomatis untuk keamanan data.
                    </p>

                </div>
                {{-- END TOP SECTION --}}

                {{-- BOTTOM SECTION — steps, always pinned to bottom --}}
                <div style="padding-top:1.25rem;
                            margin-top:1.5rem;
                            border-top:1px solid rgba(255,255,255,0.12);
                            display:grid; grid-template-columns:1fr 1fr; gap:1rem;">

                    <div style="display:flex; gap:0.75rem; align-items:flex-start;">
                        <div class="spmb-step-num">1</div>
                        <div>
                            <p style="font-size:0.8rem; font-weight:600; color:white; margin:0;">Buka Master Data</p>
                            <p style="font-size:0.7rem; color:rgba(165,243,252,0.65); margin:0.2rem 0 0;">Navigasi ke modul Tahun Ajaran</p>
                        </div>
                    </div>

                    <div style="display:flex; gap:0.75rem; align-items:flex-start;">
                        <div class="spmb-step-num">2</div>
                        <div>
                            <p style="font-size:0.8rem; font-weight:600; color:white; margin:0;">Aktifkan Status</p>
                            <p style="font-size:0.7rem; color:rgba(165,243,252,0.65); margin:0.2rem 0 0;">Set minimal satu tahun aktif</p>
                        </div>
                    </div>

                </div>
                {{-- END BOTTOM SECTION --}}

            </div>
        </div>

        {{-- ▌ SIDE CARD ──────────────────────────────────────────── --}}
        <div class="spmb-side-card spmb-enter-delay">

            {{-- Gradient accent bar --}}
            <div class="spmb-accent-bar"></div>

            <div style="display:flex; flex-direction:column; flex:1;
                        justify-content:space-between; gap:1.5rem; padding:1.75rem;">

                {{-- Info --}}
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; gap:0.75rem; align-items:flex-start;">
                        <div class="spmb-lock-wrap">
                            <x-heroicon-o-lock-closed style="width:1.1rem; height:1.1rem; color:#6b7280;"/>
                        </div>
                        <div>
                            <p class="spmb-card-title">Akses Menu Terkunci</p>
                            <p class="spmb-warn" style="margin-top:0.25rem;">
                                <x-heroicon-m-exclamation-triangle style="width:0.7rem; height:0.7rem;"/>
                                Perlu konfigurasi
                            </p>
                        </div>
                    </div>
                    <p class="spmb-card-body">
                        Formulir input SPMB otomatis disembunyikan demi keamanan data
                        hingga Tahun Ajaran aktif berhasil dikonfigurasi.
                    </p>
                </div>

                {{-- CTA Buttons --}}
                <div style="display:flex; flex-direction:column; gap:0.625rem;">
                    <a href="{{ \App\Filament\Resources\AcademicYearResource::getUrl('create') }}"
                       class="spmb-btn-primary spmb-btn-shine">
                        <x-heroicon-m-plus style="width:1rem; height:1rem;"/>
                        Buat Tahun Ajaran Baru
                    </a>
                    <a href="{{ \App\Filament\Resources\AcademicYearResource::getUrl('index') }}"
                       class="spmb-btn-secondary">
                        <x-heroicon-m-arrow-top-right-on-square style="width:0.9rem; height:0.9rem;"/>
                        Buka Master Data
                    </a>
                </div>

            </div>
        </div>

    </div>

@else

    <div class="spmb-enter" style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Form header --}}
        <div style="display:flex; align-items:center; gap:0.75rem; padding:0 0.25rem;">
            <div style="width:2.5rem; height:2.5rem; flex-shrink:0;
                        border-radius:0.75rem;
                        background:linear-gradient(135deg,#0891b2,#0e7490);
                        box-shadow:0 2px 10px rgba(8,145,178,0.28);
                        display:flex; align-items:center; justify-content:center;">
                <x-heroicon-o-cog-6-tooth style="width:1.2rem; height:1.2rem; color:white;"/>
            </div>
            <div>
                <h2 class="spmb-card-title" style="font-size:1rem;">Pengaturan SPMB</h2>
                <p class="spmb-card-body" style="margin-top:0.1rem;">Konfigurasi formulir penerimaan siswa baru</p>
            </div>
        </div>

        <x-filament-panels::form wire:submit="save">
            <div class="spmb-side-card"
                 style="position:relative; overflow:hidden; padding:1.5rem; border-radius:1.5rem;">
                <div style="position:absolute; top:0; left:0; right:0; height:3px;
                            background:linear-gradient(90deg,#06b6d4,#0284c7);"></div>
                {{ $this->form }}
            </div>
            <div style="margin-top:0.5rem;">
                <x-filament::button
                    type="submit" size="lg"
                    class="spmb-btn-shine !rounded-xl !px-8 !font-semibold"
                    style="background:linear-gradient(135deg,#0891b2,#0e7490) !important">
                    Simpan Pengaturan
                </x-filament::button>
            </div>
        </x-filament-panels::form>

    </div>

@endif

</x-filament-panels::page>
