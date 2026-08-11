@php
// Warna hex tetap (bukan var(--primary-500) dkk Filament) — sengaja, supaya
// kotak ikon berwarna pastel SOLID kelihatan jelas, bukan versi 10% opacity
// yang nyaris putih. Ini pemetaan visual saja, tidak mengganti nama status.
$colorMap = [
    'primary' => ['bg' => '#DBEAFE', 'bgDark' => 'rgba(37,99,235,0.18)', 'icon' => '#2563EB'],
    'warning' => ['bg' => '#FEF3C7', 'bgDark' => 'rgba(217,119,6,0.18)', 'icon' => '#D97706'],
    'info'    => ['bg' => '#EDE9FE', 'bgDark' => 'rgba(124,58,237,0.18)', 'icon' => '#7C3AED'],
    'success' => ['bg' => '#D1FAE5', 'bgDark' => 'rgba(5,150,105,0.18)', 'icon' => '#059669'],
    'danger'  => ['bg' => '#FEE2E2', 'bgDark' => 'rgba(220,38,38,0.18)', 'icon' => '#DC2626'],
];
$stats = $this->getStatsData();
@endphp

<style>
    /* Maksimal 3 kolom, TITIK — sebelumnya ada tingkat 5 kolom untuk layar
       sangat lebar dan itu yang bikin kartu kembali sempit di layar pemilik
       sistem. 3 kolom (baris 3+2 untuk 5 kartu) selalu punya ruang napas
       berapa pun lebar layarnya, tidak pernah mepet lagi. */
    .spmb-stat-grid {
        display:grid;
        grid-template-columns:repeat(2, 1fr);
        gap:1.25rem;
    }
    @media (min-width:900px) { .spmb-stat-grid { grid-template-columns:repeat(3, 1fr); } }

    .spmb-stat-card {
        position:relative; border-radius:0.875rem;
        background:#ffffff; border:1px solid rgba(0,0,0,0.07);
        box-shadow:0 1px 3px rgba(0,0,0,0.05);
        padding:1.375rem 1.5rem 1.5rem;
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

    /* Angka polos gelap (bukan ikut warna kategori) — sama seperti referensi:
       warnanya cukup dibawa oleh kotak ikon, angka tetap netral supaya tegas. */
    .spmb-stat-num  { font-size:1.75rem; font-weight:800; line-height:1; margin:0; color:#111827; }
    .dark .spmb-stat-num { color:#f9fafb; }
    .spmb-stat-lbl  { font-size:0.85rem; font-weight:600; color:#374151; margin:0.85rem 0 0; }
    .dark .spmb-stat-lbl  { color:#e2e8f0; }
    .spmb-stat-desc { font-size:0.72rem; color:#94a3b8; margin:0.2rem 0 0; line-height:1.35; }
    .dark .spmb-stat-desc { color:#64748b; }

    /* Dark mode kotak ikon: bg per-kategori dikirim lewat custom property
       (--bg-dark, di-set inline per kartu) supaya tidak perlu <style> kedua
       per kartu — Livewire cuma boleh satu elemen akar per komponen widget. */
    .dark .spmb-stat-icon { background:var(--bg-dark) !important; }
</style>

<div class="spmb-stat-grid">
    @foreach ($stats as $stat)
    @php $c = $colorMap[$stat['color']]; @endphp

    <div class="spmb-stat-card">

        {{-- Kotak ikon pastel solid + angka gelap sejajar, gaya kartu ringkasan
             umum (bukan garis aksen di atas seperti revisi sebelumnya). --}}
        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
            <div class="spmb-stat-icon" style="width:2.5rem; height:2.5rem; flex-shrink:0; border-radius:0.65rem;
                        background:{{ $c['bg'] }}; --bg-dark:{{ $c['bgDark'] }}; display:flex; align-items:center; justify-content:center;">
                <x-dynamic-component :component="$stat['icon']"
                    style="width:1.25rem; height:1.25rem; color:{{ $c['icon'] }};"/>
            </div>

            <p class="spmb-stat-num">{{ number_format($stat['value']) }}</p>
        </div>

        <p class="spmb-stat-lbl">{{ $stat['label'] }}</p>
        <p class="spmb-stat-desc">{{ $stat['description'] }}</p>

    </div>
    @endforeach
</div>
