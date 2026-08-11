@extends('layouts.app')

@section('content')

<x-page-header
    tag="Fasilitas"
    description="Sarana penunjang praktik dan kegiatan belajar."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Fasilitas']]"
>
    <x-slot:title>Sarana <x-coret>Penunjang</x-coret> Praktik</x-slot:title>
</x-page-header>

<section class="zona">
    <x-blob warna="hijau" ukuran="360px" posisi="left:-110px;top:80px" />

    <div class="section space-y-16">
        @forelse($facilities as $i => $facility)
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2 {{ $i % 2 === 1 ? 'lg:[&>*:first-child]:order-2' : '' }}">
                <x-figure :src="$facility->image" :alt="'Foto '.$facility->name" ratio="aspect-[4/3]" />
                <div>
                    <x-tag>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</x-tag>
                    <h2 class="mt-4 text-2xl">{{ $facility->name }}</h2>
                    @if($facility->description)
                        <p class="mt-3 leading-relaxed text-muted">{{ $facility->description }}</p>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada data fasilitas" description="Data fasilitas akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
        @endforelse
    </div>
</section>

@endsection
