@extends('layouts.app')

@section('content')

<x-page-header
    tag="Kompetensi keahlian"
    description="Kurikulum berbasis industri, praktik langsung sejak kelas sepuluh."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Jurusan']]"
>
    <x-slot:title>Program <x-coret>Keahlian</x-coret> Kami</x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="hijau" ukuran="380px" posisi="left:-110px;bottom:-80px" />

    <div class="section">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($programs as $program)
                <a href="{{ route('program.show', $program->slug) }}" class="kartu-angkat group flex flex-col overflow-hidden">
                    <x-figure :src="$program->cover_image" :alt="'Foto '.$program->name" :label="$program->code" class="rounded-none" />
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="text-[1.1rem] transition-colors group-hover:text-hijau-500">{{ $program->name }}</h2>
                        @if($program->short_desc)
                            <p class="mt-2 line-clamp-2 flex-1 text-[13.5px] leading-relaxed text-muted">{{ $program->short_desc }}</p>
                        @else
                            <div class="flex-1"></div>
                        @endif
                        <div class="mt-5 flex items-center justify-between border-t border-line pt-4">
                            <span class="text-[13.5px] text-muted">Kuota <b class="font-display font-extrabold text-hutan-600">{{ $program->quota }}</b> siswa</span>
                            <span class="btn-hijau btn-sm">Detail</span>
                        </div>
                    </div>
                </a>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-3" title="Belum ada jurusan aktif" description="Data jurusan akan tampil di sini setelah admin menambahkannya." ctaText="Kembali ke beranda" :ctaHref="route('home')" />
            @endforelse
        </div>
    </div>
</section>

@endsection
