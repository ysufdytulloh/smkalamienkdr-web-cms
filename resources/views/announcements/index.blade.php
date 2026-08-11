@extends('layouts.app')

@section('content')

@php
    $typeLabel = fn (string $type) => \App\Models\Announcement::typeOptions()[$type] ?? $type;
@endphp

<x-page-header
    tag="Pengumuman"
    description="Informasi resmi dari sekolah."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Pengumuman']]"
>
    <x-slot:title>Informasi <x-coret>Resmi</x-coret> Sekolah</x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />

    <div class="section">
        @if($announcements->isEmpty())
            <x-empty-state title="Belum ada pengumuman" description="Pengumuman resmi akan tampil di sini." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
        @else
            <div class="space-y-4">
                @foreach($announcements as $announcement)
                    <div x-data="{ open: false }" class="kartu overflow-hidden">
                        <button @click="open = !open" class="flex w-full items-start justify-between gap-4 p-5 text-left">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($announcement->is_pinned)
                                        <x-tag variant="kuning">Disematkan</x-tag>
                                    @endif
                                    <x-tag>{{ $typeLabel($announcement->type) }}</x-tag>
                                    <span class="text-[12.5px] text-muted">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
                                </div>
                                <p class="mt-2.5 font-display font-bold text-ink">{{ $announcement->title }}</p>
                            </div>
                            <svg class="mt-1 h-4 w-4 shrink-0 text-muted transition-transform duration-200" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="border-t border-line px-5 pb-5 pt-4">
                            <x-prose>{!! $announcement->content !!}</x-prose>
                            @if($announcement->file)
                                <a href="{{ asset('storage/'.$announcement->file) }}" target="_blank" rel="noopener" class="btn-teks mt-4">
                                    Unduh lampiran &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($announcements->hasPages())
                <x-pagination :paginator="$announcements" class="mt-12" />
            @endif
        @endif
    </div>
</section>

@endsection
