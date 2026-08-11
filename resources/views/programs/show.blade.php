@extends('layouts.app')

@section('content')

<x-page-header
    :tag="$program->code"
    :description="$program->short_desc ?: 'Kompetensi keahlian di SMK Al-Amien Kediri dengan praktik langsung sejak kelas sepuluh.'"
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Jurusan', 'url' => route('program.index')],
        ['label' => $program->name],
    ]"
>
    <x-slot:title>{{ $program->name }}</x-slot:title>
</x-page-header>

<div class="zona">
<x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:50px" />
<x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:60px" />

<div class="section grid grid-cols-1 gap-10 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <x-figure :src="$program->cover_image" :alt="'Foto '.$program->name" ratio="aspect-[16/9]" />

        @if($program->description)
            <x-prose class="mt-8">{!! $program->description !!}</x-prose>
        @endif

        @if($program->prospek_kerja)
            <div class="mt-10 border-t border-line pt-8">
                <x-tag>Prospek kerja</x-tag>
                <x-prose class="mt-4">{!! $program->prospek_kerja !!}</x-prose>
            </div>
        @endif
    </div>

    <aside class="space-y-5">
        <div class="rounded-card bg-hutan-600 p-6 text-white">
            <p class="text-[13px] font-bold text-kuning-500">Daftar jurusan ini</p>
            <p class="mt-3 text-sm leading-relaxed text-white/70">
                Kuota <b class="font-display text-white">{{ $program->quota }}</b> siswa per tahun ajaran.
                Pilih jurusan ini saat mengisi formulir SPMB.
            </p>
            <x-btn :href="route('spmb.index')" variant="kuning" class="mt-5 w-full">Daftar SPMB</x-btn>
        </div>

        @if($otherPrograms->isNotEmpty())
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">Jurusan lain</p>
                <ul class="mt-4 space-y-1">
                    @foreach($otherPrograms as $other)
                        <li>
                            <a href="{{ route('program.show', $other->slug) }}"
                               class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm text-muted transition-colors hover:bg-mint-50 hover:text-hijau-500">
                                <span>{{ $other->name }}</span>
                                <span class="text-xs font-bold text-hutan-600">{{ $other->code }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-card>
        @endif
    </aside>
</div>
</div>

@endsection
