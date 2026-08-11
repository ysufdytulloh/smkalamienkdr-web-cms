@extends('layouts.app')

@section('content')

<x-page-header
    tag="Ekstrakurikuler"
    description="Kegiatan pengembangan minat dan bakat siswa."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Ekstrakurikuler']]"
>
    <x-slot:title>Pengembangan <x-coret>Minat</x-coret> Siswa</x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />

    <div class="section">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($extracurriculars as $ekskul)
                <div class="kartu-angkat overflow-hidden">
                    <x-figure :src="$ekskul->image" :alt="'Foto '.$ekskul->name" class="rounded-none" />
                    <div class="p-6">
                        <h2 class="text-[1.1rem]">{{ $ekskul->name }}</h2>
                        @if($ekskul->description)
                            <p class="mt-2 text-[13.5px] leading-relaxed text-muted">{{ $ekskul->description }}</p>
                        @endif
                        @if($ekskul->schedule)
                            <p class="mt-4 border-t border-line pt-3 text-[13px] font-medium text-hijau-500">{{ $ekskul->schedule }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-3" title="Belum ada data ekstrakurikuler" description="Data ekstrakurikuler akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
            @endforelse
        </div>
    </div>
</section>

@endsection
