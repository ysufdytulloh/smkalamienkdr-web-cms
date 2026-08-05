@php
$colorMap = [
    'primary' => ['bar' => 'linear-gradient(90deg, rgb(var(--primary-400)), rgb(var(--primary-600)))', 'iconBg' => 'rgb(var(--primary-600) / 0.1)', 'icon' => 'rgb(var(--primary-600))'],
    'warning' => ['bar' => 'linear-gradient(90deg, rgb(var(--warning-400)), rgb(var(--warning-500)))', 'iconBg' => 'rgb(var(--warning-500) / 0.1)', 'icon' => 'rgb(var(--warning-500))'],
    'info'    => ['bar' => 'linear-gradient(90deg, rgb(var(--info-400)),    rgb(var(--info-600)))',    'iconBg' => 'rgb(var(--info-600) / 0.1)',    'icon' => 'rgb(var(--info-600))'],
    'success' => ['bar' => 'linear-gradient(90deg, rgb(var(--success-400)), rgb(var(--success-600)))', 'iconBg' => 'rgb(var(--success-600) / 0.1)', 'icon' => 'rgb(var(--success-600))'],
    'danger'  => ['bar' => 'linear-gradient(90deg, rgb(var(--danger-400)),  rgb(var(--danger-500)))',  'iconBg' => 'rgb(var(--danger-500) / 0.1)',  'icon' => 'rgb(var(--danger-500))'],
];
$stats = $this->getStatsData();
@endphp

<style>
    .spmb-stat-card {
        position:relative; overflow:hidden; border-radius:0.875rem;
        background:#ffffff; border:1px solid rgba(0,0,0,0.07);
        box-shadow:0 1px 3px rgba(0,0,0,0.05);
        padding:1rem 1rem 1.1rem;
        transition:transform 0.18s ease, box-shadow 0.18s ease;
        animation:statIn 0.4s cubic-bezier(0.16,1,0.3,1) both;
    }
    .spmb-stat-card:hover { transform:translateY(-2px); box-shadow:0 6px 16px rgba(0,0,0,0.08); }
    .dark .spmb-stat-card { background:rgb(17,24,39); border-color:rgba(255,255,255,0.08); box-shadow:none; }

    @keyframes statIn {
        from { opacity:0; transform:translateY(10px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .spmb-stat-card:nth-child(1) { animation-delay:0s; }
    .spmb-stat-card:nth-child(2) { animation-delay:0.07s; }
    .spmb-stat-card:nth-child(3) { animation-delay:0.14s; }
    .spmb-stat-card:nth-child(4) { animation-delay:0.21s; }
    .spmb-stat-card:nth-child(5) { animation-delay:0.28s; }

    .spmb-stat-num  { font-size:1.75rem; font-weight:800; line-height:1; margin:0; }
    .spmb-stat-lbl  { font-size:0.75rem; font-weight:600; color:#374151; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .dark .spmb-stat-lbl  { color:#e2e8f0; }
    .spmb-stat-desc { font-size:0.68rem; color:#94a3b8; margin:0.15rem 0 0; line-height:1.4; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .dark .spmb-stat-desc { color:#64748b; }
</style>

<div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:0.875rem;">
    @foreach ($stats as $stat)
    @php $c = $colorMap[$stat['color']]; @endphp

    <div class="spmb-stat-card">

        {{-- Top bar --}}
        <div style="position:absolute; top:0; left:0; right:0; height:3px; background:{{ $c['bar'] }};"></div>

        {{-- Icon + Number (satu baris) --}}
        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; margin-top:0.25rem;">
            <div style="width:2.1rem; height:2.1rem; flex-shrink:0; border-radius:0.6rem;
                        background:{{ $c['iconBg'] }}; display:flex; align-items:center; justify-content:center;">
                <x-dynamic-component :component="$stat['icon']"
                    style="width:1.1rem; height:1.1rem; color:{{ $c['icon'] }};"/>
            </div>

            {{-- Pewarnaan angka otomatis dari icon color map --}}
            <p class="spmb-stat-num" style="color: {{ $c['icon'] }};">{{ number_format($stat['value']) }}</p>
        </div>

        {{-- Label + Desc --}}
        <div style="margin-top:0.75rem;">
            <p class="spmb-stat-lbl">{{ $stat['label'] }}</p>
            <p class="spmb-stat-desc">{{ $stat['description'] }}</p>
        </div>

    </div>
    @endforeach
</div>
