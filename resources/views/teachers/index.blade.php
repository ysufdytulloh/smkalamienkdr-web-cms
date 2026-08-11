@extends('layouts.app')

@section('content')

<x-page-header
    tag="Tenaga pendidik"
    description="Guru produktif, guru mata pelajaran, dan staf yang mendampingi siswa sehari-hari."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Guru']]"
>
    <x-slot:title>Guru dan <x-coret>Tenaga Kependidikan</x-coret></x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:50px" />

    <div class="section space-y-12">
        @forelse($teachers as $position => $group)
            <div>
                <x-tag>{{ $position }}</x-tag>
                <div class="mt-6 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($group as $teacher)
                        <div class="kartu-angkat overflow-hidden">
                            <x-figure :src="$teacher->photo" :alt="'Foto '.$teacher->name" ratio="aspect-square" class="rounded-none" />
                            <div class="p-4">
                                <p class="font-display text-sm font-bold text-ink">{{ $teacher->name }}</p>
                                @if($teacher->subject)
                                    <p class="mt-1 text-xs text-muted">{{ $teacher->subject }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada data guru" description="Data guru akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
        @endforelse
    </div>
</section>

@endsection
