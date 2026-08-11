@props([
    'kode' => null,
    'nama' => null,
    'jurusan' => null,
    'kodeJurusan' => null,
    'tahunAjaran' => null,
    'status' => null,
    'live' => false,
    /*
     * Saat live=true, teks diikat ke Alpine lewat x-text dan mengharap induk punya
     * x-data dengan bentuk persis:
     *   { nama_lengkap: '', program_nama: '', program_kode: '', kode_pendaftaran: '' }
     * Dipakai form pendaftaran SPMB supaya kartu terisi sambil mengetik.
     */
])

@php
    $statusLabel = match ($status) {
        'pending'  => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
        default    => null,
    };

    // Warna disamakan urutannya dengan pemetaan status di panel admin
    // (RegistrantResource: pending=warning, verified=info, accepted=success,
    // rejected=danger). Situs publik sengaja tidak punya token biru, jadi
    // "verified" pakai hijau muda supaya tetap beda dari "accepted".
    $statusClass = match ($status) {
        'pending'  => 'bg-kuning-500/15 text-kuning-700',
        'verified' => 'bg-hijau-500/15 text-hijau-600',
        'accepted' => 'bg-mint-200 text-hutan-600',
        'rejected' => 'bg-pita-50 text-pita-700',
        default    => 'bg-mint-200 text-hutan-600',
    };
@endphp

<div {{ $attributes->class(['w-full max-w-sm overflow-hidden rounded-card bg-white shadow-float']) }}>
    <div class="flex items-center justify-between bg-hutan-800 px-5 py-3">
        <p class="text-[11px] font-semibold uppercase tracking-[0.07em] text-kuning-500">Kartu Peserta SPMB</p>
        <p class="text-[11px] font-medium text-white/60">{{ $tahunAjaran ?? '20XX/20XX' }}</p>
    </div>

    <div class="p-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.07em] text-muted">Nama lengkap</p>
        @if($live)
            <p class="mt-1 truncate font-display text-base font-bold text-ink" x-text="nama_lengkap || 'Nama Peserta'"></p>
        @else
            <p class="mt-1 truncate font-display text-base font-bold text-ink">{{ $nama ?? 'Nama Peserta' }}</p>
        @endif

        @if($live)
            <span class="mt-3 inline-flex items-center gap-1.5 rounded-pill bg-mint-200 px-3 py-1.5 text-xs font-semibold text-hutan-600">
                <span x-text="program_nama || 'Pilih jurusan'"></span>
                <template x-if="program_kode"><span>&middot; <span x-text="program_kode"></span></span></template>
            </span>
        @else
            <span class="mt-3 inline-flex items-center gap-1.5 rounded-pill bg-mint-200 px-3 py-1.5 text-xs font-semibold text-hutan-600">
                {{ $jurusan ?? 'Pilih jurusan' }}
                @if($kodeJurusan)<span class="text-hutan-600/60">&middot;</span>{{ $kodeJurusan }}@endif
            </span>
        @endif

        <div class="my-5 border-t border-dashed border-line"></div>

        <div class="flex items-end justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.07em] text-muted">Kode pendaftaran</p>
                @if($live)
                    <p class="angka mt-1 font-display text-lg font-extrabold text-hutan-600" x-text="kode_pendaftaran || 'SMKA-26-####'"></p>
                @else
                    <p class="angka mt-1 font-display text-lg font-extrabold text-hutan-600">{{ $kode ?? 'SMKA-26-####' }}</p>
                @endif
                @if($statusLabel)
                    <span class="mt-2 inline-block rounded-pill px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                @endif
            </div>

            <div class="shrink-0" aria-hidden="true">
                @isset($qr)
                    {{ $qr }}
                @else
                    {{-- Pola penanda, bukan QR asli. QR sungguhan hanya di PDF. --}}
                    <div class="grid h-14 w-14 grid-cols-4 gap-0.5 rounded-xl bg-mint-100 p-1.5">
                        @for($i = 0; $i < 16; $i++)
                            <span class="rounded-[1px] {{ in_array($i, [0,1,3,4,6,9,11,12,14,15]) ? 'bg-hutan-800/70' : '' }}"></span>
                        @endfor
                    </div>
                @endisset
            </div>
        </div>
    </div>
</div>
