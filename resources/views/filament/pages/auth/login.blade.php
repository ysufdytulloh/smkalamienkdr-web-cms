<div>
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

*, *::before, *::after { box-sizing: border-box; }
html, body { background: #fff !important; margin: 0; padding: 0; }

.fi-simple-layout  { display:block !important; padding:0 !important; background:transparent !important; min-height:100vh; }
.fi-simple-main    { max-width:100% !important; padding:0 !important; width:100% !important; margin:0 !important; }
.fi-simple-card    { border-radius:0 !important; box-shadow:none !important; border:none !important; padding:0 !important; background:transparent !important; }

/* ── Inputs ─────────────────────────────────── */
.fi-input-wrp {
    border-radius: 0.6rem !important;
    border: 1.5px solid #e5e7eb !important;
    background: #fff !important;
    transition: all 0.2s !important;
}
.fi-input-wrp:focus-within {
    border-color: #06b6d4 !important;
    box-shadow: 0 0 0 3px rgba(6,182,212,0.1) !important;
}
.fi-input {
    background: transparent !important; border: none !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.875rem !important; color: #111827 !important;
    padding: 0.68rem 0.875rem !important; box-shadow: none !important;
}
.fi-input::placeholder { color: #9ca3af !important; }
.fi-input:focus { outline: none !important; box-shadow: none !important; border: none !important; }
.fi-fo-field-wrp { margin-bottom: 1rem !important; }
.fi-fo-field-wrp label, .fi-label {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.78rem !important; font-weight: 600 !important;
    color: #6b7280 !important; margin-bottom: 0.35rem !important; display: block !important;
}

/* ── Button ─────────────────────────────────── */
.fi-btn-color-primary.fi-btn {
    width: 100% !important; justify-content: center !important;
    padding: 0.78rem 1.5rem !important; border-radius: 0.6rem !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.9rem !important; font-weight: 700 !important;
    border: none !important; color: #fff !important; cursor: pointer !important;
    background: linear-gradient(135deg, #06b6d4, #0e7490) !important;
    box-shadow: 0 4px 18px rgba(8,145,178,0.35) !important;
    transition: all 0.25s !important;
}
.fi-btn-color-primary.fi-btn:hover {
    background: linear-gradient(135deg, #0891b2, #155e75) !important;
    box-shadow: 0 6px 26px rgba(8,145,178,0.45) !important;
    transform: translateY(-1px) !important;
}
.fi-btn-color-primary.fi-btn:active { transform: translateY(0) !important; }

/* ── Misc ────────────────────────────────────── */
.fi-checkbox-input:checked { background-color:#06b6d4 !important; border-color:#06b6d4 !important; }
.fi-link { color:#0891b2 !important; font-size:0.78rem !important; font-weight:500 !important; }
.fi-link:hover { color:#0e7490 !important; }
.fi-input-suffix-action { color:#9ca3af !important; }
.fi-input-suffix-action:hover { color:#06b6d4 !important; }
.fi-fo-actions { margin-top: 0 !important; }

@media (max-width: 1023px) { .hide-mobile { display:none !important; } }
</style>

<div style="display:flex; min-height:100vh; font-family:'Plus Jakarta Sans',sans-serif;">

    {{-- KIRI: Foto + teks --}}
    <div class="hide-mobile"
         style="
            width: 48%;
            min-height: 100vh;
            position: relative;
            background-image: url('{{ asset('images/unnamed.webp') }}');
            background-size: cover;
            background-position: center top;
         ">

        {{-- Overlay --}}
        <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.05) 0%,rgba(0,0,0,0) 30%,rgba(0,0,0,0.6) 70%,rgba(0,0,0,0.9) 100%);"></div>

        {{-- Teks bawah --}}
        <div style="position:absolute;bottom:0;left:0;right:0;padding:2.5rem;color:white;z-index:10;">

            <div style="display:flex;align-items:center;gap:0.45rem;margin-bottom:0.85rem;">
                <div style="width:6px;height:6px;background:#22d3ee;border-radius:50%;"></div>
                <span style="font-size:0.68rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;opacity:0.7;">
                    SMK Al-Amien · Kediri
                </span>
            </div>

            <h1 style="font-size:2.1rem;font-weight:800;line-height:1.2;margin:0 0 0.85rem;letter-spacing:-0.5px;">
                Satu Platform<br>untuk Sekolah<br>
                <span style="color:#67e8f9;">Lebih Terkelola.</span>
            </h1>

            <p style="font-size:0.8rem;opacity:0.6;margin:0;line-height:1.6;">
                Yayasan Ponpes Al-Amien, Kediri, Jawa Timur
            </p>
        </div>
    </div>

    {{-- KANAN: Form --}}
    <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:2.5rem 2rem;background:#fff;min-height:100vh;">
        <div style="width:100%;max-width:350px;">

            <div style="margin-bottom:2rem;">
                <div style="width:42px;height:42px;background:linear-gradient(135deg,#06b6d4,#0e7490);border-radius:11px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;box-shadow:0 4px 14px rgba(6,182,212,0.35);">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2 style="font-size:1.5rem;font-weight:800;color:#0f172a;margin:0 0 0.4rem;letter-spacing:-0.4px;">
                    Selamat Datang!
                </h2>
                <p style="font-size:0.83rem;color:#94a3b8;margin:0;line-height:1.6;">
                    Masuk ke panel admin untuk mengelola<br>website &amp; SPMB SMK Al-Amien.
                </p>
            </div>

            <x-filament-panels::form wire:submit="authenticate">
                {{ $this->form }}
                <div style="margin-top:1.25rem;">
                    <x-filament-panels::form.actions
                        :actions="$this->getCachedFormActions()"
                        :full-width="$this->hasFullWidthFormActions()"
                    />
                </div>
            </x-filament-panels::form>

            <div style="height:1px;background:#f1f5f9;margin:1.75rem 0;"></div>

            <div style="text-align:center;">
                <a href="{{ url('/') }}"
                   style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.78rem;color:#94a3b8;text-decoration:none;padding:0.4rem 0.75rem;border-radius:8px;transition:all 0.2s;"
                   onmouseover="this.style.color='#0891b2';this.style.background='rgba(6,182,212,0.06)'"
                   onmouseout="this.style.color='#94a3b8';this.style.background='transparent'">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Website Sekolah
                </a>
                <p style="margin-top:0.85rem;font-size:0.67rem;color:#e2e8f0;">
                    © {{ date('Y') }} SMK Al-Amien Kediri
                </p>
            </div>

        </div>
    </div>

</div>
</div>
