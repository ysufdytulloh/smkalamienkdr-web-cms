@extends('layouts.app')

@section('content')

<x-page-header
    tag="Unduhan"
    description="Brosur, formulir, dan dokumen sekolah."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Unduhan']]"
>
    <x-slot:title>Dokumen dan <x-coret>Formulir</x-coret></x-slot:title>
</x-page-header>

<section class="zona">
    <x-blob warna="hijau" ukuran="340px" posisi="left:-100px;top:60px" />

    <div class="section space-y-10">
        @forelse($downloads as $category => $items)
            <div>
                <x-tag>{{ $category }}</x-tag>
                <div class="mt-5 divide-y divide-line rounded-card border border-line bg-white">
                    @foreach($items as $download)
                        <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-medium text-ink">{{ $download->title }}</p>
                                @if($download->description)
                                    <p class="mt-1 text-sm text-muted">{{ $download->description }}</p>
                                @endif
                                <p class="mt-1.5 text-[12.5px] text-muted">{{ $download->download_count }} kali diunduh</p>
                            </div>
                            <x-btn :href="route('downloads.download', $download)" variant="out" sm class="shrink-0 self-start sm:self-auto">Unduh</x-btn>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada berkas" description="Dokumen dan formulir akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
        @endforelse
    </div>
</section>

@endsection
