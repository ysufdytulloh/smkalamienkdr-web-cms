@extends('layouts.app')

@section('content')

{{-- ═════════════════════════════════════ HERO ═════════════════════════════════════ --}}
{{-- Foto gedung jadi latar penuh selebar layar, bukan gambar di kolom kanan. --}}
<header class="relative isolate overflow-hidden text-white">
    <div class="absolute inset-0 -z-10">
        <img src="{{ asset('images/gedung-sekolah.webp') }}"
             alt="Gedung SMK Al-Amien Kediri"
             class="h-full w-full object-cover">
        {{-- Dua lapis gelap: mendatar untuk kolom teks, menurun untuk dasar --}}
        <div class="absolute inset-0 bg-gradient-to-r from-hutan-800/95 via-hutan-800/75 to-hutan-800/35"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-hutan-900/85 via-transparent to-hutan-800/45"></div>
    </div>

    {{-- Titik-titik kuning --}}
    <svg class="pointer-events-none absolute bottom-[10%] right-[5%] hidden h-20 w-[150px] opacity-40 lg:block" viewBox="0 0 150 80" aria-hidden="true">
        <g fill="#FFC93C">
            @foreach([8, 32, 56] as $y)
                @foreach([6, 30, 54, 78] as $x)
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="2.5"/>
                @endforeach
            @endforeach
        </g>
    </svg>

    <div class="relative mx-auto flex min-h-[560px] max-w-container flex-col justify-center px-5 py-20 sm:px-8 lg:min-h-[640px] lg:py-28">
        <div class="max-w-2xl">
            @if($activeYear?->spmb_open)
                <x-tag variant="terang">Pendaftaran {{ $activeYear->name }} dibuka</x-tag>
            @else
                <x-tag variant="terang">SMK Al-Amien Kediri</x-tag>
            @endif

            <h1 class="mt-5 text-[2.15rem] font-extrabold leading-[1.12] text-white sm:text-5xl lg:text-[3.4rem]">
                Belajar, Berlatih, dan Siap Kerja Bersama
                <x-coret>SMK Al-Amien</x-coret>
            </h1>

            <p class="mt-5 max-w-lg text-[15.5px] leading-relaxed text-white/80">
                Kompetensi keahlian dengan praktik langsung, sertifikasi kompetensi,
                dan kerja sama nyata bersama mitra industri di Kediri.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-btn :href="route('spmb.index')" variant="kuning">Daftar SPMB &nearr;</x-btn>
                <x-btn :href="route('program.index')" variant="ghost">Lihat jurusan</x-btn>
            </div>
        </div>
    </div>
</header>

{{-- ═══════════════════════════════ PITA STATISTIK ═══════════════════════════════ --}}
@php
    // Empat kolom tetap. Nilai yang belum ada diisi tanda pisah, bukan
    // disembunyikan — pita yang jumlah kolomnya berubah-ubah terlihat rusak.
    $pita = [
        [$stats['jurusan'] ?: '—', 'Kompetensi keahlian'],
        [$partners->count() ?: '—', 'Mitra industri'],
        [$activeYear?->name ?: '—', 'Tahun ajaran'],
        ['Kediri', 'Rejomulyo, Kota Kediri'],
    ];
@endphp
<section class="bg-hutan-600 text-white" aria-label="Ringkasan sekolah">
    <div class="mx-auto grid max-w-container grid-cols-2 sm:grid-cols-4">
        @foreach($pita as $i => [$nilai, $label])
            <div class="border-white/10 px-5 py-6 text-center {{ $i > 0 ? 'border-l' : '' }} {{ $i === 2 ? 'border-l-0 sm:border-l' : '' }}">
                <p class="angka font-display text-[1.7rem] font-extrabold leading-none">{{ $nilai }}</p>
                <p class="mt-2 text-[12.5px] text-white/60">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ═══════════════════════════════ KEUNGGULAN ═══════════════════════════════ --}}
{{--
    Gumpalan kuning sengaja ditaruh di tepi paling atas: tepat di bawah pita
    statistik dulu terlihat sebagai pita putih kosong pada pandangan pertama.
    Padding atas juga dipangkas supaya judul segera terbaca tanpa menggulir.
--}}
<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="420px" posisi="left:-120px;top:-140px" />
    <x-blob warna="hijau" ukuran="400px" posisi="right:-120px;bottom:-60px" />

    <div class="section !pt-12 lg:!pt-16">
        <x-section-head tag="Keunggulan" description="Keterampilan teknis dan pembinaan akhlak berjalan bersama.">
            <x-slot:title>Mengapa Memilih <x-coret>SMK Al-Amien</x-coret></x-slot:title>
        </x-section-head>

        <div class="mt-11 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                ['#E7F1FF', '#255F9E', 'kunci',   'Praktik Sejak Awal', 'Siswa masuk bengkel dan laboratorium sejak kelas sepuluh, bukan menunggu tahun terakhir.'],
                ['#FFF4DC', '#9A6D0B', 'gedung',  'Terhubung Industri', 'Praktik kerja lapangan dan penyerapan lulusan lewat mitra usaha di Kediri.'],
                ['#FDEAF2', '#A83864', 'kitab',   'Akhlak Pesantren', 'Pembinaan karakter di bawah naungan Yayasan Pondok Pesantren Al-Amien.'],
                ['#E9F7EF', '#12583E', 'lencana', 'Sertifikasi Diakui', 'Uji kompetensi keahlian dengan penguji langsung dari mitra industri.'],
                ['#F0EBFF', '#5B3FBB', 'uang',    'Biaya Terjangkau', 'Pendidikan kejuruan yang dapat dijangkau keluarga di sekitar Kediri.'],
                ['#FFEDE6', '#B84E2C', 'orang',   'Pendampingan Kerja', 'Bimbingan berlanjut sampai lulusan bekerja atau melanjutkan kuliah.'],
            ] as [$warna, $tinta, $ikon, $judul, $isi])
                <x-card hover padded class="!p-7">
                    <span class="flex items-center justify-center rounded-2xl" style="background:{{ $warna }};color:{{ $tinta }};width:3.25rem;height:3.25rem">
                        <x-ikon :nama="$ikon" ukuran="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-[1.05rem]">{{ $judul }}</h3>
                    <p class="mt-2 text-[13.5px] leading-relaxed text-muted">{{ $isi }}</p>
                </x-card>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════ TENTANG ═══════════════════════════════ --}}
<section class="zona">
    <x-blob warna="kuning" ukuran="320px" posisi="right:-90px;top:20px" />

    <div class="section grid grid-cols-1 items-center gap-12 lg:grid-cols-[0.95fr_1.05fr]">
        <div class="relative pb-9">
            <div class="w-[78%] overflow-hidden rounded-card">
                <img src="{{ asset('images/gedung-sekolah.webp') }}" alt="Gedung SMK Al-Amien Kediri" class="aspect-[4/3.4] w-full object-cover">
            </div>
            <div class="absolute bottom-0 right-0 w-[56%] overflow-hidden rounded-card border-[6px] border-white bg-mint-300">
                <img src="{{ asset('images/tentang-kami.jpg') }}" alt="Kegiatan MPLS SMK Al-Amien Kediri" class="aspect-[4/3] w-full object-cover">
            </div>
            <div class="absolute -bottom-1 left-[8%] rounded-2xl bg-hutan-600 px-5 py-4 shadow-float">
                <p class="angka font-display text-[1.5rem] font-extrabold leading-none text-kuning-500">{{ $stats['jurusan'] }}</p>
                <p class="mt-1 text-[11.5px] leading-tight text-white/70">Kompetensi<br>keahlian</p>
            </div>
        </div>

        <div>
            <x-tag>Tentang kami</x-tag>
            <h2 class="mt-4 text-2xl sm:text-[2.15rem]">
                Sekolah Kejuruan di Lingkungan <x-coret>Pesantren</x-coret>
            </h2>
            <p class="mt-5 text-[15px] leading-relaxed text-muted">
                SMK Al-Amien Kediri berada di bawah naungan Yayasan Pondok Pesantren Al-Amien,
                memadukan pendidikan keterampilan teknis dengan pembinaan akhlak dan nilai-nilai keislaman.
            </p>

            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach(['Praktik sejak kelas sepuluh', 'Kurikulum berbasis industri', 'Sertifikasi kompetensi', 'Pendampingan sampai kerja'] as $poin)
                    <div class="flex items-start gap-2.5 text-sm">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-hijau-500 text-[11px] text-white" aria-hidden="true">&check;</span>
                        {{ $poin }}
                    </div>
                @endforeach
            </div>

            <x-btn :href="route('profil.show', 'sejarah')" class="mt-7">Profil sekolah &nearr;</x-btn>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════ JURUSAN ═══════════════════════════════ --}}
<section class="zona bg-mint-50">
    <x-blob warna="hijau" ukuran="380px" posisi="left:-110px;bottom:-80px" />

    <div class="section">
        <x-section-head tag="Kompetensi keahlian" description="Kurikulum berbasis industri, praktik langsung sejak kelas sepuluh.">
            <x-slot:title>Program <x-coret>Keahlian</x-coret> Kami</x-slot:title>
        </x-section-head>

        <div class="mt-11 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($programs as $program)
                <a href="{{ route('program.show', $program->slug) }}" class="kartu-angkat group flex flex-col overflow-hidden">
                    <x-figure :src="$program->cover_image" :alt="'Foto '.$program->name" :label="$program->code" class="rounded-none" />
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-[1.1rem] transition-colors group-hover:text-hijau-500">{{ $program->name }}</h3>
                        @if($program->short_desc)
                            <p class="mt-2 line-clamp-2 flex-1 text-[13.5px] leading-relaxed text-muted">{{ $program->short_desc }}</p>
                        @else
                            <div class="flex-1"></div>
                        @endif
                        <div class="mt-5 flex items-center justify-between border-t border-line pt-4">
                            <span class="text-[13.5px] text-muted">Kuota <b class="font-display font-extrabold text-hutan-600">{{ $program->quota }}</b> siswa</span>
                            <span class="btn-hijau btn-sm">Detail</span>
                        </div>
                    </div>
                </a>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-3" title="Belum ada jurusan aktif" description="Data jurusan akan tampil di sini setelah admin menambahkannya." />
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════ KONTAK SINGKAT + MITRA ═══════════════════════ --}}
@php
    $email = \App\Models\SiteSetting::get('email');
    $phone = \App\Models\SiteSetting::get('phone');
    $address = \App\Models\SiteSetting::get('address');

    // Ikon, label, isi, dan tautan tiap butir kontak. Butir kosong dibuang supaya
    // baris tidak menyisakan lubang saat admin belum mengisi salah satunya.
    // Alamat menuju halaman kontak yang memuat peta, jadi ketiganya sama-sama tautan.
    $kontak = collect([
        ['lokasi', 'Alamat sekolah', $address, route('kontak.show')],
        ['telepon', 'Telepon', $phone, 'tel:'.preg_replace('/\D/', '', (string) $phone)],
        ['surel', 'Email kami', $email, 'mailto:'.$email],
    ])->filter(fn ($b) => filled($b[2]))->values();
@endphp

@if($kontak->isNotEmpty() || $partners->isNotEmpty())
<section class="zona">
    {{--
        Strip kontak dulu berdiri sebagai blok sendiri, sehingga jarak ke bagian mitra
        menumpuk (padding bawahnya sendiri + padding atas section mitra) dan menyisakan
        pita putih kosong. Sekarang keduanya berbagi satu section dan hanya dipisah
        gap yang sama dengan jarak antar panel mitra.
    --}}
    <div class="section space-y-5">

        @if($kontak->isNotEmpty())
            <div class="zona rounded-card bg-gradient-to-br from-hutan-500 via-hutan-600 to-hutan-800 p-6 text-white sm:p-8">
                <div class="blob bg-kuning-500/[0.16]" style="width:300px;height:300px;right:-100px;top:-120px" aria-hidden="true"></div>
                <div class="blob bg-hijau-400/[0.14]" style="width:260px;height:260px;left:-90px;bottom:-120px" aria-hidden="true"></div>

                {{--
                    Grid, bukan flex-wrap + justify-center: saat membungkus, tiap baris
                    dipusatkan sendiri sehingga tepi kiri ikonnya tampak meleset.
                --}}
                <div class="relative z-10 grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2 lg:grid-cols-3 lg:divide-x lg:divide-white/15">
                    @foreach($kontak as $i => [$ikon, $label, $isi, $tautan])
                        <a href="{{ $tautan }}" class="group flex items-start gap-3.5 {{ $i > 0 ? 'lg:pl-8' : '' }}">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/[0.13] transition-colors group-hover:bg-kuning-500 group-hover:text-hutan-800" aria-hidden="true">
                                <x-ikon :nama="$ikon" ukuran="h-5 w-5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[11.5px] uppercase tracking-wider text-white/55">{{ $label }}</span>
                                <span class="mt-0.5 block font-display text-[15px] font-bold leading-snug transition-colors group-hover:text-kuning-500">{{ $isi }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if($partners->isNotEmpty())
        {{--
            Dua panel: kiri hijau berisi keterangan, kanan gelap berisi dua baris
            berjalan berlawanan arah. Kartu polos di atas latar putih sebelumnya
            terasa hambar; panel gelap memberi kontras sekaligus membuat nama mitra
            menonjol.
        --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[0.82fr_1.18fr]">

            <div class="zona flex flex-col justify-center rounded-card bg-gradient-to-br from-hutan-500 via-hutan-600 to-hutan-800 p-8 text-white sm:p-10">
                <div class="blob bg-kuning-500/[0.18]" style="width:280px;height:280px;right:-90px;top:-90px" aria-hidden="true"></div>

                <div class="relative z-10">
                    <x-tag variant="terang">Kerja sama</x-tag>
                    <h2 class="mt-4 text-2xl text-white sm:text-[1.9rem]">
                        Jaringan <x-coret>Industri</x-coret> Kami
                    </h2>
                    <p class="mt-4 max-w-xs text-[14.5px] leading-relaxed text-white/70">
                        Tempat siswa menjalani praktik kerja lapangan, sekaligus pintu masuk
                        penyerapan lulusan di dunia usaha.
                    </p>
                    <x-btn :href="route('kontak.show')" variant="kuning" sm class="mt-7">Ajak kerja sama &nearr;</x-btn>
                </div>
            </div>

            <div class="zona flex flex-col justify-center gap-4 rounded-card bg-hutan-900 p-5 sm:p-7">
                <div class="blob bg-hijau-400/[0.16]" style="width:300px;height:300px;left:-100px;bottom:-110px" aria-hidden="true"></div>

                <x-marquee class="relative z-10">
                    @foreach($partners as $partner)
                        <span class="flex min-h-[86px] w-[228px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.06] px-5 text-center font-display text-[15px] font-bold italic text-white/90">
                            {{ $partner->name }}
                        </span>
                    @endforeach
                </x-marquee>

                @if($partners->count() > 2)
                    <x-marquee balik durasi="52s" class="relative z-10">
                        @foreach($partners->reverse() as $partner)
                            <span class="flex min-h-[86px] w-[228px] shrink-0 items-center justify-center rounded-2xl border border-white/[0.07] bg-white/[0.03] px-5 text-center font-display text-[15px] font-bold italic text-white/55">
                                {{ $partner->name }}
                            </span>
                        @endforeach
                    </x-marquee>
                @endif
            </div>
        </div>
        @endif

    </div>
</section>
@endif

{{-- ═══════════════════════════════ BERITA ═══════════════════════════════ --}}
<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />

    <div class="section">
        <x-section-head tag="Informasi">
            <x-slot:title>Berita dan <x-coret>Kegiatan</x-coret></x-slot:title>
        </x-section-head>

        <div class="mt-11 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <a href="{{ route('berita.show', $post->slug) }}" class="kartu-angkat group overflow-hidden">
                    <x-figure :src="$post->thumbnail" :alt="'Foto '.$post->title" class="rounded-none" />
                    <div class="p-6">
                        <time class="text-[12.5px] text-muted">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
                        <h3 class="mt-2 line-clamp-2 text-base transition-colors group-hover:text-hijau-500">{{ $post->title }}</h3>
                        <span class="btn-teks mt-3.5">Baca selengkapnya &rarr;</span>
                    </div>
                </a>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-3" title="Belum ada berita" description="Berita dan kegiatan akan tampil di sini setelah admin menambahkannya." />
            @endforelse
        </div>

        @if($agendas->isNotEmpty())
            <div class="mt-14">
                <x-section-head tag="Kalender kegiatan" align="left" class="!max-w-none">
                    <x-slot:title>Agenda <x-coret>Terdekat</x-coret></x-slot:title>
                </x-section-head>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach($agendas as $agenda)
                        <div class="flex items-start gap-4 rounded-card border border-line bg-white p-5">
                            <div class="shrink-0 rounded-xl bg-mint-100 px-3.5 py-2.5 text-center">
                                <p class="angka font-display text-lg font-extrabold leading-none text-hutan-600">{{ $agenda->start_date->format('d') }}</p>
                                <p class="mt-1 text-[10.5px] uppercase text-muted">{{ $agenda->start_date->translatedFormat('M') }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="font-display text-[15px] font-bold text-ink">{{ $agenda->title }}</p>
                                @if($agenda->location)
                                    <p class="mt-1 text-[13px] text-muted">{{ $agenda->location }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════ ALUMNI ═══════════════════════════════ --}}
@if($alumni->isNotEmpty())
<section class="zona">
    <x-blob warna="hijau" ukuran="360px" posisi="left:-110px;top:60px" />

    <div class="section !pb-0">
        <x-section-head tag="Alumni" description="Lulusan yang kini bekerja dan melanjutkan pendidikan.">
            <x-slot:title>Ke Mana <x-coret>Lulusan</x-coret> Kami Melangkah</x-slot:title>
        </x-section-head>
    </div>

    {{-- Di luar .section supaya baris berjalan bisa selebar layar penuh --}}
    <div class="mt-11 pb-14 lg:pb-24">
        <x-marquee durasi="58s">
            @foreach($alumni as $person)
                <article class="flex w-[300px] shrink-0 flex-col rounded-card border border-line bg-white p-6">
                    <div class="flex items-center gap-3">
                        @if($person->photo)
                            <img src="{{ asset('storage/'.$person->photo) }}" alt="Foto {{ $person->name }}" class="h-11 w-11 shrink-0 rounded-full object-cover">
                        @else
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-mint-200 font-display text-sm font-extrabold text-hutan-600" aria-hidden="true">
                                {{ Str::upper(Str::substr($person->name, 0, 1)) }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate font-display font-bold text-ink">{{ $person->name }}</p>
                            <p class="text-[12.5px] text-muted">
                                Angkatan {{ $person->graduation_year }}
                                @if($person->program?->code) &middot; {{ $person->program->code }} @endif
                            </p>
                        </div>
                    </div>

                    @if($person->current_job)
                        <p class="mt-4 text-sm font-medium text-hijau-500">{{ $person->current_job }}</p>
                        @if($person->company)
                            <p class="text-[13px] text-muted">{{ $person->company }}</p>
                        @endif
                    @endif

                    @if($person->testimonial)
                        <p class="mt-3 line-clamp-3 text-[13.5px] italic leading-relaxed text-muted">&ldquo;{{ $person->testimonial }}&rdquo;</p>
                    @endif
                </article>
            @endforeach
        </x-marquee>

        <div class="mt-10 text-center">
            <x-btn :href="route('alumni.index')" variant="out" sm>Lihat semua alumni</x-btn>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════ PRESTASI ═══════════════════════════════ --}}
@if($achievements->isNotEmpty())
<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="360px" posisi="right:-100px;bottom:-60px" />
    <x-blob warna="hijau" ukuran="300px" posisi="left:-90px;top:0px" />

    <div class="section">
        <x-section-head tag="Prestasi">
            <x-slot:title>Catatan <x-coret>Pencapaian</x-coret> Siswa</x-slot:title>
        </x-section-head>

        <div class="mx-auto mt-11 max-w-3xl divide-y divide-line rounded-card border border-line bg-white">
            @foreach($achievements as $achievement)
                <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-4">
                        <x-figure :src="$achievement->image" :alt="$achievement->title" ratio="aspect-square" class="w-16 shrink-0" />
                        <div>
                            <span class="angka font-display text-xs font-extrabold text-hutan-600">{{ $achievement->year }}</span>
                            <p class="font-medium text-ink">{{ $achievement->title }}</p>
                            @if($achievement->student_name)
                                <p class="text-sm text-muted">{{ $achievement->student_name }}</p>
                            @endif
                        </div>
                    </div>
                    <x-tag class="self-start sm:self-auto">{{ ucfirst($achievement->level) }}</x-tag>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════ CTA ═══════════════════════════════ --}}
{{-- pt: memberi jeda putih supaya latar bergradasi section sebelumnya tidak
     menempel langsung ke tepi atas kartu ajakan. --}}
<div class="mx-auto max-w-container px-5 pb-16 pt-16 sm:px-8 lg:pb-24 lg:pt-24">
    <div class="zona rounded-card bg-gradient-to-br from-hutan-500 via-hutan-600 to-hutan-800 text-white">
        <div class="pointer-events-none absolute right-[-4%] top-1/2 hidden aspect-square w-[340px] -translate-y-1/2 rounded-full bg-kuning-500/[0.12] lg:block" aria-hidden="true"></div>

        <div class="relative grid grid-cols-1 items-center gap-8 p-8 sm:p-12 lg:grid-cols-[1.18fr_0.82fr]">
            <div>
                <x-tag variant="terang">Penerimaan siswa baru</x-tag>
                <h2 class="mt-4 text-2xl text-white sm:text-[2.25rem]">
                    @if($activeYear?->spmb_open)
                        Siap Bergabung Tahun Ini?
                    @else
                        Pantau Jadwal Pendaftaran Berikutnya
                    @endif
                </h2>
                <p class="mt-4 max-w-md text-[15px] leading-relaxed text-white/70">
                    Isi formulir secara daring, unggah berkas, dan kartu peserta terbit otomatis
                    untuk dibawa saat verifikasi.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    @if($activeYear?->spmb_open)
                        <x-btn :href="route('spmb.create')" variant="kuning">Daftar sekarang &nearr;</x-btn>
                    @else
                        <x-btn :href="route('spmb.index')" variant="kuning">Lihat info SPMB</x-btn>
                    @endif
                    <x-btn :href="route('spmb.check')" variant="ghost">Cek status</x-btn>
                </div>
            </div>

            <div class="hidden lg:block">
                <x-peserta-card
                    nama="Nama Peserta"
                    jurusan="Pilih Jurusan"
                    :tahunAjaran="$activeYear?->name"
                    class="ml-auto"
                />
            </div>
        </div>
    </div>
</div>

@endsection
