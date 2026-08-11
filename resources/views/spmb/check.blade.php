@extends('layouts.app')

@section('content')

@php
    $statusExplain = [
        'pending'  => 'Berkas Anda sedang menunggu diverifikasi oleh admin.',
        'verified' => 'Berkas Anda sudah diverifikasi dan menunggu proses seleksi.',
        'accepted' => 'Selamat, Anda dinyatakan diterima. Informasi daftar ulang akan dikirim lewat WhatsApp.',
        'rejected' => 'Mohon maaf, pendaftaran Anda belum bisa diterima pada gelombang ini.',
    ];
@endphp

<x-page-header
    tag="Cek status"
    description="Masukkan kode pendaftaran yang Anda terima setelah mengisi formulir."
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'SPMB', 'url' => route('spmb.index')],
        ['label' => 'Cek Status'],
    ]"
>
    <x-slot:title>Lacak <x-coret>Status</x-coret> Pendaftaran</x-slot:title>
</x-page-header>

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />

    <div class="section flex flex-col items-center">
        <form method="POST" action="{{ route('spmb.do-check') }}" class="flex w-full max-w-md flex-col gap-3 sm:flex-row">
            @csrf
            <input type="text" name="kode" value="{{ old('kode') }}" required
                   placeholder="Contoh: SMKA-26-0001"
                   class="input-field flex-1 uppercase">
            <x-btn type="submit">Cek status</x-btn>
        </form>
        @error('kode') <p class="input-error">{{ $message }}</p> @enderror

        @isset($searched)
            <div class="mt-12 w-full max-w-md">
                @if($registrant)
                    <x-peserta-card
                        :kode="$registrant->registration_code"
                        :nama="$registrant->nama_lengkap"
                        :jurusan="$registrant->program?->name"
                        :kodeJurusan="$registrant->program?->code"
                        :tahunAjaran="$registrant->academicYear?->name"
                        :status="$registrant->status"
                        class="mx-auto"
                    />
                    <p class="mt-6 text-center text-sm leading-relaxed text-muted">
                        {{ $statusExplain[$registrant->status] ?? '' }}
                    </p>

                    {{--
                        Alasan ditolak diisi admin lewat aksi Tolak Pendaftaran
                        (ViewRegistrant::getHeaderActions()) tapi sebelumnya tidak
                        pernah ditampilkan ke pendaftar di mana pun — padahal teks
                        konfirmasi aksi itu sendiri sudah janji "bisa dilihat kembali
                        oleh pendaftar". Ditutup di sini.
                    --}}
                    @if($registrant->status === 'rejected' && $registrant->alasan_ditolak)
                        <div class="mx-auto mt-4 max-w-md rounded-card border border-pita-500/30 bg-pita-50 px-5 py-4 text-sm text-pita-700">
                            <p class="font-semibold">Alasan:</p>
                            <p class="mt-1">{{ $registrant->alasan_ditolak }}</p>
                        </div>
                    @endif
                @else
                    <x-empty-state
                        title="Kode tidak ditemukan"
                        description="Periksa kembali kode pendaftaran Anda, atau hubungi admin jika masih bermasalah."
                        ctaText="Hubungi kami"
                        :ctaHref="route('kontak.show')"
                    />
                @endif
            </div>
        @endisset
    </div>
</section>

@endsection
