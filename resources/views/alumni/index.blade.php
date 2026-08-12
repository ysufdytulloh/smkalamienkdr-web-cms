@extends('layouts.app')

@section('content')

<x-page-header
    tag="Alumni"
    description="Jejak lulusan setelah menyelesaikan pendidikan."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Alumni']]"
>
    <x-slot:title>Ke Mana <x-coret>Lulusan</x-coret> Kami Melangkah</x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="hijau" ukuran="360px" posisi="left:-110px;bottom:-70px" />

    <div class="section">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($alumni as $person)
                <div class="kartu-angkat overflow-hidden">
                    <x-figure :src="$person->photo" :alt="'Foto '.$person->name" ratio="aspect-square" class="rounded-none" />
                    <div class="p-5">
                        <p class="font-display font-bold text-ink">{{ $person->name }}</p>
                        <p class="mt-1 text-sm text-muted">
                            Angkatan {{ $person->graduation_year }}
                            @if($person->program?->code) &middot; {{ $person->program->code }} @endif
                        </p>
                        @if($person->current_job)
                            <p class="mt-3.5 text-sm font-medium text-hijau-500">{{ $person->current_job }}</p>
                            @if($person->company)
                                <p class="text-sm text-muted">{{ $person->company }}</p>
                            @endif
                        @endif
                        @if($person->testimonial)
                            <p class="mt-3.5 line-clamp-4 text-sm italic leading-relaxed text-muted">&ldquo;{{ $person->testimonial }}&rdquo;</p>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-4" title="Belum ada data alumni" description="Data alumni akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
            @endforelse
        </div>

        @if($alumni->hasPages())
            <x-pagination :paginator="$alumni" class="mt-12" />
        @endif
    </div>
</section>

@endsection
