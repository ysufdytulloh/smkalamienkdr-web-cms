@extends('layouts.app')

@section('content')

<section class="zona bg-mint-50">
    <x-blob warna="kuning" ukuran="380px" posisi="left:-110px;top:20px" />
    <x-blob warna="hijau" ukuran="360px" posisi="right:-100px;bottom:-60px" />

    <div class="section flex flex-col items-center text-center">
        <x-tag class="print:hidden">Pendaftaran berhasil</x-tag>

        <h1 class="mt-5 max-w-lg text-3xl sm:text-[2.4rem]">
            Terima kasih, <x-coret>{{ $registrant->nama_lengkap }}</x-coret>
        </h1>
        <p class="mt-4 max-w-md text-[15px] leading-relaxed text-muted print:hidden">
            Simpan kode pendaftaran Anda. Kartu peserta di bawah ini juga bisa dicetak sebagai bukti.
        </p>

        <div class="mt-10">
            <x-peserta-card
                :kode="$registrant->registration_code"
                :nama="$registrant->nama_lengkap"
                :jurusan="$registrant->program?->name"
                :kodeJurusan="$registrant->program?->code"
                :tahunAjaran="$registrant->academicYear?->name"
                :status="$registrant->status"
            />
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-3 print:hidden">
            <button onclick="window.print()" type="button" class="btn-hijau">Cetak kartu</button>
            <x-btn :href="route('spmb.kartu.pdf', $registrant->registration_code)" variant="out">Unduh PDF</x-btn>
        </div>

        <div class="mt-14 grid w-full max-w-2xl grid-cols-1 gap-4 text-left sm:grid-cols-2 print:hidden">
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">Langkah berikutnya</p>
                <p class="mt-2.5 text-sm leading-relaxed text-muted">
                    Tim admin akan memverifikasi berkas Anda. Pantau status lewat halaman cek status kapan saja.
                </p>
                <a href="{{ route('spmb.check') }}" class="btn-teks mt-3.5">Cek status &rarr;</a>
            </x-card>

            @if($registrant->academicYear?->wa_group_link)
                <x-card>
                    <p class="text-[13px] font-bold text-hutan-600">Grup informasi</p>
                    <p class="mt-2.5 text-sm leading-relaxed text-muted">
                        Bergabung ke grup WhatsApp untuk info jadwal dan pengumuman terbaru.
                    </p>
                    <a href="{{ $registrant->academicYear->wa_group_link }}" target="_blank" rel="noopener" class="btn-teks mt-3.5">Gabung grup &rarr;</a>
                </x-card>
            @endif
        </div>
    </div>
</section>

@push('head')
<style>
    @media print {
        header, footer, .print\:hidden { display: none !important; }
        body { padding: 2rem; background: #fff; }
    }
</style>
@endpush

@endsection
