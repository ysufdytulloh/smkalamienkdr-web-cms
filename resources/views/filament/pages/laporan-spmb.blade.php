<x-filament-panels::page>

<style>
    .lr-enter       { animation: lrIn 0.4s cubic-bezier(0.16,1,0.3,1) both; }
    .lr-enter-delay { animation: lrIn 0.4s cubic-bezier(0.16,1,0.3,1) 0.1s both; }
    @keyframes lrIn {
        from { opacity:0; transform:translateY(12px); }
        to   { opacity:1; transform:translateY(0); }
    }

    .lr-card {
        background:#ffffff; border:1px solid rgba(0,0,0,0.07);
        border-radius:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,0.05); overflow:hidden;
    }
    .dark .lr-card { background:rgb(17,24,39); border-color:rgba(255,255,255,0.08); box-shadow:none; }

    .lr-card-title { font-size:0.9rem; font-weight:700; color:#111827; margin:0; }
    .dark .lr-card-title { color:#f9fafb; }
    .lr-label { font-size:0.8rem; color:#6b7280; }
    .dark .lr-label { color:#9ca3af; }

    .lr-track {
        flex:1; height:8px; border-radius:9999px; background:rgba(0,0,0,0.06); overflow:hidden;
    }
    .dark .lr-track { background:rgba(255,255,255,0.08); }

    .lr-filter-bar {
        background:#ffffff; border:1px solid rgba(0,0,0,0.07);
        border-radius:1rem; box-shadow:0 1px 3px rgba(0,0,0,0.05);
        padding:0.875rem 1.25rem; display:flex; align-items:center; gap:1rem;
    }
    .dark .lr-filter-bar { background:rgb(17,24,39); border-color:rgba(255,255,255,0.08); }

    .lr-select {
        padding:0.45rem 2rem 0.45rem 0.75rem;
        border-radius:0.6rem; font-size:0.8rem; font-weight:500;
        border:1px solid rgba(0,0,0,0.12);
        background:#f9fafb url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") no-repeat right 0.5rem center / 1.1rem;
        -webkit-appearance:none; appearance:none; color:#374151;
        transition:border-color 0.15s, box-shadow 0.15s; cursor:pointer;
    }
    .lr-select:focus {
        outline:none; border-color:rgb(var(--primary-500));
        box-shadow:0 0 0 3px rgb(var(--primary-500) / 0.15);
    }
    .dark .lr-select { background:rgb(30,41,59); border-color:rgba(255,255,255,0.1); color:#e2e8f0; }

    .lr-code-badge {
        display:inline-flex; align-items:center; justify-content:center;
        min-width:3rem; padding:0.2rem 0.5rem; border-radius:0.4rem;
        font-size:0.7rem; font-weight:700;
        background:rgb(var(--primary-50)); color:rgb(var(--primary-700));
        border:1px solid rgb(var(--primary-100));
    }
    .dark .lr-code-badge {
        background:rgb(var(--primary-950)); border-color:rgb(var(--primary-800));
        color:rgb(var(--primary-300));
    }

    .lr-fill-primary { background:linear-gradient(90deg, rgb(var(--primary-400)), rgb(var(--primary-600))); }
    .lr-fill-blue    { background:linear-gradient(90deg, #60a5fa, #3b82f6); }
    .lr-fill-pink    { background:linear-gradient(90deg, #f472b6, #ec4899); }

    .lr-empty {
        display:flex; flex-direction:column; align-items:center;
        padding:2rem 1rem; gap:0.5rem; text-align:center;
    }
    .lr-empty-icon {
        width:2.5rem; height:2.5rem; border-radius:0.75rem;
        background:rgba(0,0,0,0.04); display:flex; align-items:center; justify-content:center;
    }
    .dark .lr-empty-icon { background:rgba(255,255,255,0.05); }
</style>

{{-- ═══ STATS WIDGET — full width karena di luar header widget grid ═══ --}}
<div class="lr-enter">
    {{-- 🌟 PERBAIKAN: Melempar selectedYearId awal dengan proteksi null jika nilainya kosong "" 🌟 --}}
    @livewire(\App\Filament\Widgets\SpmbStatsOverview::class, ['selectedYearId' => $selectedYearId ?: null],key($selectedYearId)),
</div>

{{-- ═══ FILTER BAR ═══ --}}
<div class="lr-filter-bar lr-enter-delay">
    <div style="display:flex; align-items:center; gap:0.6rem; flex-shrink:0;">
        <div style="width:2rem; height:2rem; border-radius:0.5rem; flex-shrink:0;
                    background:linear-gradient(135deg, rgb(var(--primary-500)), rgb(var(--primary-700)));
                    display:flex; align-items:center; justify-content:center;">
            <x-heroicon-o-funnel style="width:1rem; height:1rem; color:white;"/>
        </div>
        <span class="lr-label" style="font-size:0.8rem; font-weight:600; white-space:nowrap;">
            Filter Tahun Ajaran
        </span>
    </div>

    <div style="width:1px; height:1.5rem; background:rgba(0,0,0,0.08); flex-shrink:0;"></div>

    <select wire:model.live="selectedYearId" class="lr-select">
        <option value="">Semua Tahun</option>
        @foreach ($this->getAcademicYears() as $year)
            <option value="{{ $year->id }}">
                {{ $year->name }}{{ $year->is_active ? ' — Aktif' : '' }}
            </option>
        @endforeach
    </select>

    @if ($selectedYearId)
        <div style="display:flex; align-items:center; gap:0.35rem; margin-left:auto;">
            <div style="width:6px; height:6px; border-radius:9999px;
                        background:rgb(var(--success-500));
                        box-shadow:0 0 0 3px rgb(var(--success-500) / 0.2);"></div>
            <span style="font-size:0.7rem; color:rgb(var(--success-600)); font-weight:500;">
                Filter aktif
            </span>
        </div>
    @endif
</div>

@php $stats = $this->getStats() @endphp

{{-- ═══ CHART CARDS ═══ --}}
<div class="lr-enter-delay"
     style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-top:0.25rem;">

    {{-- ▌ Per Jurusan --}}
    <div class="lr-card">
        <div style="height:3px; background:linear-gradient(90deg, rgb(var(--primary-400)), rgb(var(--primary-600)), rgb(var(--primary-800)));"></div>
        <div style="padding:1.5rem;">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.25rem;">
                <div style="width:2rem; height:2rem; border-radius:0.6rem; flex-shrink:0;
                            background:rgb(var(--primary-600) / 0.1);
                            display:flex; align-items:center; justify-content:center;">
                    <x-heroicon-o-building-library style="width:1.1rem; height:1.1rem; color:rgb(var(--primary-600));"/>
                </div>
                <h3 class="lr-card-title">Pendaftar per Jurusan</h3>
            </div>
            <div style="display:flex; flex-direction:column; gap:0.875rem;">
                @forelse ($stats['perProgram'] as $program)
                @php $pct = $program->quota > 0 ? min(100, ($program->registrants_count / $program->quota) * 100) : 0; @endphp
                <div style="display:flex; flex-direction:column; gap:0.35rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; align-items:center; gap:0.5rem;">
                            <span class="lr-code-badge">{{ $program->code }}</span>
                            <span class="lr-label" style="font-size:0.75rem;">{{ $program->name ?? $program->code }}</span>
                        </div>
                        <span style="font-size:0.75rem; font-weight:600; color:rgb(var(--primary-600));">
                            {{ $program->registrants_count }} / {{ $program->quota }}
                        </span>
                    </div>
                    <div class="lr-track">
                        <div class="lr-fill-primary" style="width:{{ $pct }}%; height:100%; border-radius:9999px; transition:width 0.6s ease;"></div>
                    </div>
                </div>
                @empty
                <div class="lr-empty">
                    <div class="lr-empty-icon">
                        <x-heroicon-o-building-library style="width:1.2rem; height:1.2rem; color:#9ca3af;"/>
                    </div>
                    <p style="font-size:0.8rem; color:#9ca3af; margin:0;">Belum ada data jurusan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ▌ Per Jenis Kelamin --}}
    <div class="lr-card">
        <div style="height:3px; background:linear-gradient(90deg, #60a5fa, #ec4899);"></div>
        <div style="padding:1.5rem;">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.25rem;">
                <div style="width:2rem; height:2rem; border-radius:0.6rem; flex-shrink:0;
                            background:rgba(236,72,153,0.1);
                            display:flex; align-items:center; justify-content:center;">
                    <x-heroicon-o-user-group style="width:1.1rem; height:1.1rem; color:#ec4899;"/>
                </div>
                <h3 class="lr-card-title">Pendaftar per Jenis Kelamin</h3>
            </div>
            @php $total = max($stats['total'], 1); @endphp
            <div style="display:flex; flex-direction:column; gap:1.25rem;">
                @php $pctL = round(($stats['perGender']['L'] / $total) * 100, 1); @endphp
                <div style="display:flex; flex-direction:column; gap:0.4rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; align-items:center; gap:0.5rem;">
                            <div style="width:0.5rem; height:0.5rem; border-radius:9999px; background:#3b82f6;"></div>
                            <span class="lr-label">Laki-laki</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem;">
                            <span style="font-size:0.75rem; color:#94a3b8;">{{ $pctL }}%</span>
                            <span style="font-size:0.875rem; font-weight:700; color:#3b82f6; min-width:1.5rem; text-align:right;">{{ $stats['perGender']['L'] }}</span>
                        </div>
                    </div>
                    <div class="lr-track">
                        <div class="lr-fill-blue" style="width:{{ $pctL }}%; height:100%; border-radius:9999px; transition:width 0.6s ease;"></div>
                    </div>
                </div>
                @php $pctP = round(($stats['perGender']['P'] / $total) * 100, 1); @endphp
                <div style="display:flex; flex-direction:column; gap:0.4rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; align-items:center; gap:0.5rem;">
                            <div style="width:0.5rem; height:0.5rem; border-radius:9999px; background:#ec4899;"></div>
                            <span class="lr-label">Perempuan</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem;">
                            <span style="font-size:0.75rem; color:#94a3b8;">{{ $pctP }}%</span>
                            <span style="font-size:0.875rem; font-weight:700; color:#ec4899; min-width:1.5rem; text-align:right;">{{ $stats['perGender']['P'] }}</span>
                        </div>
                    </div>
                    <div class="lr-track">
                        <div class="lr-fill-pink" style="width:{{ $pctP }}%; height:100%; border-radius:9999px; transition:width 0.6s ease;"></div>
                    </div>
                </div>
                <div style="padding-top:1rem; border-top:1px solid rgba(0,0,0,0.06); display:flex; justify-content:space-between; align-items:center;">
                    <span class="lr-label" style="font-size:0.75rem;">Total keseluruhan</span>
                    <span class="lr-card-title" style="font-size:1rem;">{{ $stats['total'] }}</span>
                </div>
            </div>
        </div>
    </div>

</div>

</x-filament-panels::page>
