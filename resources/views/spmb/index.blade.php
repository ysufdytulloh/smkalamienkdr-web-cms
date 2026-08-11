@extends('layouts.app')

@section('content')

<x-page-header
    :tag="$activeYear?->spmb_open ? 'Pendaftaran dibuka' : 'Pendaftaran ditutup'"
    description="Isi formulir, unggah berkas, dan dapatkan kartu peserta dalam hitungan menit."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'SPMB']]"
>
    <x-slot:title>Penerimaan <x-coret>Siswa Baru</x-coret> {{ $activeYear?->name }}</x-slot:title>

    {{--
        Tombol daftar selalu dirender. Sebelumnya tombol ini disembunyikan saat
        pendaftaran tutup, sehingga halaman terlihat seperti kehilangan fungsinya —
        pengunjung tidak punya petunjuk apa pun. Sekarang keadaan tertutup
        dinyatakan terang-terangan, bukan dengan menghilangkan tombol.
    --}}
    <x-slot:aksi>
        @if($activeYear?->spmb_open)
            <x-btn :href="route('spmb.create')" variant="kuning" class="w-full justify-center sm:w-auto">Daftar sekarang &nearr;</x-btn>
        @else
            <span class="btn-kuning pointer-events-none w-full justify-center opacity-45 sm:w-auto" aria-disabled="true">Daftar sekarang</span>
        @endif
        <x-btn :href="route('spmb.check')" variant="ghost" class="w-full justify-center sm:w-auto">Cek status pendaftaran</x-btn>

        @unless($activeYear?->spmb_open)
            <p class="text-[13.5px] text-white/65 sm:w-full">Pendaftaran sedang ditutup. Pantau jadwal gelombang di bawah.</p>
        @endunless
    </x-slot:aksi>
</x-page-header>

{{-- ── Gelombang ── --}}
@if($activeYear && $activeYear->registrationWaves->isNotEmpty())
<section class="zona">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:20px" />

    <div class="section">
        <x-section-head tag="Jadwal">
            <x-slot:title>Gelombang <x-coret>Pendaftaran</x-coret></x-slot:title>
        </x-section-head>

        {{--
            Kolom mengikuti jumlah gelombang. Dipaksa tiga kolom, dua gelombang akan
            menyisakan sepertiga lebar kosong di kanan. Kelas ditulis utuh, bukan
            dirangkai, supaya terbaca pemindai kelas Tailwind.
        --}}
        <div class="mx-auto mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 {{ match (min($activeYear->registrationWaves->count(), 3)) {
            1 => 'max-w-md sm:grid-cols-1',
            2 => 'max-w-3xl',
            default => 'lg:grid-cols-3',
        } }}">
            @foreach($activeYear->registrationWaves as $wave)
                {{-- Gelombang yang sedang berjalan diberi latar mint supaya langsung terbaca
                     mana yang relevan, bukan sekadar dibedakan oleh label kecil. --}}
                <x-card class="{{ $wave->is_active ? '!border-mint-300 !bg-mint-100' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-display font-bold text-ink">{{ $wave->name }}</p>
                        @if($wave->is_active)<x-tag>Aktif</x-tag>@endif
                    </div>
                    <p class="mt-2.5 text-[13.5px] text-muted">
                        {{ $wave->start_date->translatedFormat('d M Y') }} &ndash; {{ $wave->end_date->translatedFormat('d M Y') }}
                    </p>
                    <p class="mt-3 text-sm">Kuota <b class="font-display text-hutan-600">{{ $wave->quota }}</b> siswa</p>
                </x-card>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Kuota per jurusan ── --}}
<section class="zona bg-mint-50">
    <x-blob warna="hijau" ukuran="360px" posisi="left:-110px;bottom:-70px" />

    <div class="section">
        <x-section-head tag="Kuota">
            <x-slot:title>Kuota <x-coret>Per Jurusan</x-coret></x-slot:title>
        </x-section-head>

        <div class="mt-10 divide-y divide-line rounded-card border border-line bg-white">
            @forelse($programs as $program)
                @php
                    $terisi = min($program->registrants_count, $program->quota);
                    $persen = $program->quota > 0 ? round($terisi / $program->quota * 100) : 0;
                @endphp
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="rounded-lg bg-mint-100 px-2.5 py-1 text-xs font-bold text-hutan-600">{{ $program->code }}</span>
                        <p class="font-medium text-ink">{{ $program->name }}</p>
                    </div>
                    <div class="flex items-center gap-3 sm:w-64">
                        <div class="h-2 flex-1 overflow-hidden rounded-pill bg-mint-200">
                            <div class="h-full rounded-pill bg-hijau-500" style="width: {{ $persen }}%"></div>
                        </div>
                        <span class="angka w-20 shrink-0 text-right text-[13px] text-muted">{{ $terisi }}/{{ $program->quota }}</span>
                    </div>
                </div>
            @empty
                <div class="p-8"><p class="text-center text-sm text-muted">Belum ada jurusan aktif.</p></div>
            @endforelse
        </div>
    </div>
</section>

{{-- ── Alur 4 langkah ── --}}
<section class="zona">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />

    <div class="section">
        <x-section-head tag="Alur pendaftaran">
            <x-slot:title>Daftar dalam <x-coret>4 Langkah</x-coret></x-slot:title>
        </x-section-head>

        <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['Pilih jurusan', 'Tentukan kompetensi keahlian yang ingin diambil.'],
                ['Isi data diri', 'Lengkapi data diri dan data orang tua atau wali.'],
                ['Unggah berkas', 'Kartu keluarga, akta, foto, dan surat keterangan lulus.'],
                ['Terima kartu peserta', 'Kartu terbit otomatis, siap dicetak untuk verifikasi.'],
            ] as $i => [$judul, $isi])
                <x-card class="{{ $i === 0 ? '!bg-mint-100 !border-mint-300' : '' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-kuning-500 font-display text-sm font-extrabold text-ink">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-[15px]">{{ $judul }}</h3>
                    <p class="mt-2 text-[13.5px] leading-relaxed text-muted">{{ $isi }}</p>
                </x-card>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Syarat berkas ── --}}
<section class="zona bg-mint-50">
    <div class="section">
        <x-section-head tag="Syarat" description="Format PDF, JPG, atau PNG. Maksimal 1MB per berkas.">
            <x-slot:title>Berkas yang <x-coret>Disiapkan</x-coret></x-slot:title>
        </x-section-head>

        {{-- Daftar ini harus sama dengan berkas yang benar-benar diminta formulir
             (lihat SpmbController::DOC_TYPES), termasuk KIP/PKH yang opsional. --}}
        <div class="mx-auto mt-10 grid max-w-2xl grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach([
                ['Kartu Keluarga', false],
                ['Akta Kelahiran', false],
                ['KTP Orang Tua / Wali', false],
                ['Pas Foto terbaru', false],
                ['Surat Keterangan Lulus', false],
                ['Scan KIP / PKH', true],
            ] as [$doc, $opsional])
                <div class="flex items-center gap-3 rounded-card border border-line bg-white px-5 py-4">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[11px] text-white {{ $opsional ? 'bg-muted/45' : 'bg-hijau-500' }}" aria-hidden="true">&check;</span>
                    <span class="text-sm text-ink">{{ $doc }}</span>
                    @if($opsional)
                        <span class="ml-auto shrink-0 text-[11.5px] font-medium text-muted">opsional</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<div class="mx-auto max-w-container px-5 pb-16 sm:px-8 lg:pb-24">
    <div class="zona rounded-card bg-gradient-to-br from-hutan-500 via-hutan-600 to-hutan-800 p-8 text-center text-white sm:p-14">
        <x-tag variant="terang">Siap mendaftar?</x-tag>
        <h2 class="mx-auto mt-4 max-w-xl text-2xl text-white sm:text-[2.25rem]">Mulai isi formulir sekarang</h2>
        {{-- Di ponsel tombol dibuat selebar kartu; flex-wrap + justify-center membuat
             tiap tombol dipusatkan dengan lebar berbeda dan terlihat berantakan. --}}
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row sm:flex-wrap">
            @if($activeYear?->spmb_open)
                <x-btn :href="route('spmb.create')" variant="kuning" class="w-full justify-center sm:w-auto">Daftar sekarang &nearr;</x-btn>
            @else
                <span class="btn-kuning pointer-events-none w-full justify-center opacity-45 sm:w-auto" aria-disabled="true">Daftar sekarang</span>
            @endif
            <x-btn :href="route('spmb.check')" variant="ghost" class="w-full justify-center sm:w-auto">Cek status pendaftaran</x-btn>
        </div>
    </div>
</div>

@endsection
