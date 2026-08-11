{{--
    Coretan garis bawah kuning pada kata kunci judul.
    Pakai: <x-coret>Keahlian</x-coret> di dalam <h1>/<h2>.
    SVG memanjang mengikuti lebar kata, jadi aman untuk kata sepanjang apa pun.
--}}
<span {{ $attributes->class(['relative inline-block whitespace-nowrap']) }}>
    {{ $slot }}
    <svg viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true"
         class="pointer-events-none absolute inset-x-0 -bottom-[0.22em] h-[0.34em] w-full overflow-visible">
        <path d="M3 8 C 50 2, 150 12, 197 5" fill="none" stroke="#FFC93C" stroke-width="7" stroke-linecap="round"/>
    </svg>
</span>
