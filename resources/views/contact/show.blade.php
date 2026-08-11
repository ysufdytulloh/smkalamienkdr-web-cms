@extends('layouts.app')

@section('content')

@php
    $address   = \App\Models\SiteSetting::get('address');
    $phone     = \App\Models\SiteSetting::get('phone');
    $whatsapp  = \App\Models\SiteSetting::get('whatsapp');
    $email     = \App\Models\SiteSetting::get('email');
    $instagram = \App\Models\SiteSetting::get('instagram_url');
    // Peta dibuat otomatis dari alamat (tanpa API key) — tidak perlu setting terpisah.
    $mapUrl    = \App\Models\SiteSetting::get('map_embed_url', $address ? 'https://www.google.com/maps?q='.urlencode($address).'&output=embed' : null);
@endphp

<x-page-header
    tag="Kontak"
    description="Sampaikan pertanyaan seputar pendaftaran, jurusan, atau kegiatan sekolah."
    :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kontak']]"
>
    <x-slot:title>Hubungi <x-coret>Kami</x-coret></x-slot:title>
</x-page-header>

<div class="zona">
<x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />
<x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:60px" />

<div class="section grid grid-cols-1 gap-10 lg:grid-cols-5">

    <div class="lg:col-span-3">
        @if(session('success'))
            <div class="mb-6 rounded-card border border-hijau-500/30 bg-mint-100 px-5 py-4 text-sm font-medium text-hutan-600">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-card border border-pita-500/30 bg-pita-50 px-5 py-4 text-sm font-medium text-pita-700">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('kontak.store') }}" class="space-y-5">
            @csrf
            <x-honeypot />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="input-label">Nama lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="input-field" placeholder="Nama Anda">
                    @error('name') <p class="input-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="input-label">Nomor HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="input-field" placeholder="08xx-xxxx-xxxx">
                    @error('phone') <p class="input-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="email" class="input-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="input-field" placeholder="nama@email.com">
                @error('email') <p class="input-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="subject" class="input-label">Perihal</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="input-field" placeholder="Perihal pesan">
                @error('subject') <p class="input-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="message" class="input-label">Pesan</label>
                <textarea name="message" id="message" rows="5" required class="input-field" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                @error('message') <p class="input-error">{{ $message }}</p> @enderror
            </div>

            <x-btn type="submit">Kirim pesan</x-btn>
        </form>
    </div>

    <div class="space-y-5 lg:col-span-2">
        @if($address)
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">Alamat</p>
                <p class="mt-2.5 text-sm leading-relaxed text-muted">{{ $address }}</p>
            </x-card>
        @endif
        @if($phone)
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">Telepon</p>
                <a href="tel:{{ preg_replace('/\D/', '', $phone) }}" class="mt-2.5 block text-sm text-hijau-500 hover:underline">{{ $phone }}</a>
            </x-card>
        @endif
        @if($whatsapp)
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">WhatsApp</p>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" rel="noopener" class="mt-2.5 block text-sm text-hijau-500 hover:underline">+{{ $whatsapp }}</a>
            </x-card>
        @endif
        @if($email)
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">Email</p>
                <a href="mailto:{{ $email }}" class="mt-2.5 block break-all text-sm text-hijau-500 hover:underline">{{ $email }}</a>
            </x-card>
        @endif
        @if($instagram)
            <x-card>
                <p class="text-[13px] font-bold text-hutan-600">Instagram</p>
                <a href="{{ $instagram }}" target="_blank" rel="noopener" class="mt-2.5 block text-sm text-hijau-500 hover:underline">@smkalamienkediri</a>
            </x-card>
        @endif

        @if($mapUrl)
            <div class="overflow-hidden rounded-card border border-line">
                <iframe src="{{ $mapUrl }}" class="h-64 w-full" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi sekolah"></iframe>
            </div>
        @endif
    </div>
</div>
</div>

@endsection
