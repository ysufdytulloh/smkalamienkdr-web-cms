@extends('layouts.app')

@section('content')

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="360px" posisi="left:-100px;top:30px" />

    <div class="section flex flex-col items-center text-center">
        <x-tag>Kartu peserta</x-tag>
        <h1 class="mt-5 text-2xl sm:text-3xl">{{ $registrant->nama_lengkap }}</h1>

        <div class="mt-9">
            <x-peserta-card
                :kode="$registrant->registration_code"
                :nama="$registrant->nama_lengkap"
                :jurusan="$registrant->program?->name"
                :kodeJurusan="$registrant->program?->code"
                :tahunAjaran="$registrant->academicYear?->name"
                :status="$registrant->status"
            />
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-btn :href="route('spmb.kartu.pdf', $registrant->registration_code)">Unduh PDF</x-btn>
            <x-btn :href="route('spmb.check')" variant="out">Cek pendaftaran lain</x-btn>
        </div>
    </div>
</section>

@endsection
