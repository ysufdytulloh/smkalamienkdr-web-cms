@extends('layouts.app')

@section('content')

<x-page-header
    tag="Prestasi"
    description="Arsip pencapaian siswa dari tahun ke tahun."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Prestasi']]"
>
    <x-slot:title>Catatan <x-coret>Pencapaian</x-coret> Siswa</x-slot:title>
</x-page-header>

<section class="zona">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:60px" />

    <div class="section space-y-10">
        @forelse($achievements as $year => $items)
            <div>
                <p class="angka font-display text-lg font-extrabold text-hutan-600">{{ $year }}</p>
                <div class="divide-y divide-line rounded-card border border-line bg-white">
                    @foreach($items as $achievement)
                        <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-1 items-center gap-4">
                                <x-figure :src="$achievement->image" :alt="$achievement->title" ratio="aspect-square" class="w-20 shrink-0 sm:w-24" />
                                <div>
                                    <p class="font-medium text-ink">{{ $achievement->title }}</p>
                                    @if($achievement->student_name)
                                        <p class="text-sm text-muted">{{ $achievement->student_name }}</p>
                                    @endif
                                    @if($achievement->description)
                                        <p class="mt-1 text-sm text-muted">{{ $achievement->description }}</p>
                                    @endif
                                </div>
                            </div>
                            <x-tag class="self-start sm:self-auto">{{ ucfirst($achievement->level) }}</x-tag>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada catatan prestasi" description="Prestasi siswa akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
        @endforelse
    </div>
</section>

@endsection
