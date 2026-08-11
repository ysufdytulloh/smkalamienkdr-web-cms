@props(['invert' => false, 'link' => true])

{{--
    Gaya lama: lambang, lalu wordmark dan tagline berjajar mendatar dalam satu baris.
    Tagline disembunyikan di layar sempit supaya tidak memaksa navbar melipat.

    $link=false dipakai di brandLogo panel admin (AdminPanelProvider): Filament
    sudah membungkus logo ini dengan <a> miliknya sendiri yang menuju dashboard
    panel. Kalau komponen ini ikut merender <a> lagi, hasilnya <a> bersarang di
    dalam <a> — HTML tidak valid, dan browser mengikuti href kami (route('home'),
    situs publik) bukan href Filament, jadi klik logo malah keluar dari admin.
--}}
@php $tag = $link ? 'a' : 'span'; @endphp
<{{ $tag }} @if($link) href="{{ route('home') }}" @endif class="inline-flex items-center gap-2.5" aria-label="Beranda SMK Al-Amien Kediri">
    <img src="{{ asset('images/logo.png') }}" alt="Logo SMK Al-Amien Kediri" class="h-10 w-10 shrink-0 object-contain">

    <span class="flex items-baseline gap-2.5">
        <span class="font-display text-[17px] font-extrabold uppercase tracking-tight {{ $invert ? 'text-white' : 'text-ink' }}">
            SMK Al-Amien<span class="text-hijau-500">.</span>
        </span>
        <span class="hidden text-[10px] font-semibold uppercase tracking-[0.2em] sm:inline {{ $invert ? 'text-white/45' : 'text-muted' }}">
            Vocational High School
        </span>
    </span>
</{{ $tag }}>
