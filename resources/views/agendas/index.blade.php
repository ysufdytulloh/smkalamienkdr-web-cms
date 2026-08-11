@extends('layouts.app')

@section('content')

<x-page-header
    tag="Kalender kegiatan"
    description="Jadwal kegiatan sekolah yang akan datang dan yang sudah berlalu."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Agenda']]"
>
    <x-slot:title>Agenda dan <x-coret>Kegiatan</x-coret></x-slot:title>
</x-page-header>

<section class="zona">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:50px" />

    <div class="section space-y-14">
        <div>
            <x-tag>Akan datang</x-tag>
            @if($upcoming->isEmpty())
                <x-empty-state class="mt-6" title="Belum ada agenda mendatang" description="Kegiatan yang dijadwalkan akan tampil di sini." />
            @else
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach($upcoming as $agenda)
                        <div class="kartu flex items-start gap-4 p-5">
                            <div class="shrink-0 rounded-xl bg-mint-100 px-3.5 py-2.5 text-center">
                                <p class="angka font-display text-lg font-extrabold leading-none text-hutan-600">{{ $agenda->start_date->format('d') }}</p>
                                <p class="mt-1 text-[10.5px] uppercase text-muted">{{ $agenda->start_date->translatedFormat('M') }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="font-display text-[15px] font-bold text-ink">{{ $agenda->title }}</p>
                                @if($agenda->description)
                                    <p class="mt-1 text-[13.5px] leading-relaxed text-muted">{{ $agenda->description }}</p>
                                @endif
                                @if($agenda->location)
                                    <p class="mt-2 text-[13px] font-medium text-hijau-500">{{ $agenda->location }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if($past->isNotEmpty())
            <div>
                <x-tag>Sudah berlalu</x-tag>
                <div class="mt-6 divide-y divide-line rounded-card border border-line bg-white opacity-75">
                    @foreach($past as $agenda)
                        <div class="flex items-center gap-4 p-5">
                            <div class="w-16 shrink-0 text-center">
                                <p class="angka font-display text-base font-extrabold leading-none text-muted">{{ $agenda->start_date->format('d') }}</p>
                                <p class="mt-1 text-[10.5px] uppercase text-muted">{{ $agenda->start_date->translatedFormat('M Y') }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-ink">{{ $agenda->title }}</p>
                                @if($agenda->location)
                                    <p class="text-sm text-muted">{{ $agenda->location }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
