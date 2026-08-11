@extends('layouts.app')

@section('content')

@php
    // Menentukan langkah awal dari error validasi server (kalau ada), supaya
    // pengguna tidak terjebak di langkah 4 sementara error-nya ada di langkah 2.
    $stepFieldMap = [
        1 => ['program_id'],
        2 => ['nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'asal_sekolah', 'no_hp', 'alamat', 'nisn', 'nik', 'no_kk', 'tahun_lulus', 'email', 'anak_ke', 'no_akta', 'prestasi'],
        3 => ['nama_ibu', 'nama_ayah', 'no_hp_ortu', 'alamat_ortu', 'nik_ibu', 'nik_ayah', 'pendidikan_ibu', 'pendidikan_ayah', 'pekerjaan_ibu', 'pekerjaan_ayah', 'penghasilan_ortu'],
        4 => ['doc_akta', 'doc_kk', 'doc_ktp_ortu', 'doc_foto', 'doc_skl', 'doc_dtks'],
    ];
    $initialStep = 1;
    foreach ($stepFieldMap as $stepNum => $fields) {
        if (collect($fields)->contains(fn ($f) => $errors->has($f))) {
            $initialStep = $stepNum;
            break;
        }
    }
    // array_merge, bukan '+' — '+' pada array berindeks angka adalah union per-indeks,
    // bukan gabung; index 0 tiap array akan saling menimpa dan field terdepan tiap
    // langkah (nama_lengkap, nama_ibu) hilang diam-diam.
    $oldValues = collect(array_merge($stepFieldMap[1], $stepFieldMap[2], $stepFieldMap[3]))
        ->mapWithKeys(fn ($f) => [$f => old($f, '')]);
@endphp

<x-page-header
    tag="Formulir pendaftaran"
    :description="'Tahun ajaran '.$activeYear->name"
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'SPMB', 'url' => route('spmb.index')],
        ['label' => 'Formulir'],
    ]"
>
    <x-slot:title>Daftar <x-coret>SPMB</x-coret> Online</x-slot:title>
</x-page-header>

<div class="zona">
<x-blob warna="kuning" ukuran="340px" posisi="right:-100px;top:40px" />
<x-blob warna="hijau" ukuran="320px" posisi="left:-110px;bottom:60px" />

<div
    x-data='spmbForm({
        programs: @json($programs->map(fn ($p) => ["id" => $p->id, "name" => $p->name, "code" => $p->code])),
        initial: @json($oldValues),
        initialStep: {{ $initialStep }},
        serverErrors: @json($errors->messages()),
    })'
    class="section grid grid-cols-1 gap-10 lg:grid-cols-5"
>
    <div class="lg:col-span-3">

        {{-- Penunjuk langkah --}}
        <ol class="mb-9 flex items-center gap-2">
            @foreach(['Jurusan', 'Data Diri', 'Orang Tua', 'Berkas'] as $i => $label)
                <li class="flex flex-1 items-center gap-2">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-display text-[13px] font-extrabold transition-colors"
                          :class="step > {{ $i + 1 }} ? 'bg-hijau-500 text-white' : (step === {{ $i + 1 }} ? 'bg-kuning-500 text-ink' : 'bg-mint-200 text-muted')">
                        {{ $i + 1 }}
                    </span>
                    <span class="hidden text-[13px] font-medium sm:inline" :class="step === {{ $i + 1 }} ? 'text-ink' : 'text-muted'">{{ $label }}</span>
                    @if($i < 3)<span class="h-px flex-1 bg-line"></span>@endif
                </li>
            @endforeach
        </ol>

        @if(session('error'))
            <div class="mb-6 rounded-card border border-pita-500/30 bg-pita-50 px-5 py-4 text-sm font-medium text-pita-700">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('spmb.store') }}" enctype="multipart/form-data" @submit="onSubmit">
            @csrf
            <x-honeypot />

            {{-- ── Langkah 1: Jurusan ── --}}
            <div x-show="step === 1" x-cloak class="space-y-5">
                <div>
                    <x-tag>Langkah 1 dari 4</x-tag>
                    <h2 class="mt-3 text-xl">Pilih jurusan</h2>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <template x-for="program in programs" :key="program.id">
                        <label class="cursor-pointer rounded-card border p-5 transition-colors"
                               :class="program_id == program.id ? 'border-hijau-500 bg-mint-100' : 'border-line hover:border-hijau-400'">
                            <input type="radio" name="program_id" :value="program.id" x-model="program_id" class="sr-only">
                            <span class="text-xs font-bold text-hutan-600" x-text="program.code"></span>
                            <p class="mt-1.5 text-sm font-medium text-ink" x-text="program.name"></p>
                        </label>
                    </template>
                </div>
                <p class="input-error" x-show="errors.program_id" x-text="errors.program_id" x-cloak></p>
            </div>

            {{-- ── Langkah 2: Data Diri ── --}}
            <div x-show="step === 2" x-cloak class="space-y-5">
                <div>
                    <x-tag>Langkah 2 dari 4</x-tag>
                    <h2 class="mt-3 text-xl">Data diri</h2>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="input-label">Nama lengkap</label>
                        <input type="text" name="nama_lengkap" x-model="nama_lengkap" class="input-field" placeholder="Sesuai akta kelahiran">
                        <p class="input-error" x-show="errors.nama_lengkap" x-text="errors.nama_lengkap" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Tempat lahir</label>
                        <input type="text" name="tempat_lahir" x-model="tempat_lahir" class="input-field">
                        <p class="input-error" x-show="errors.tempat_lahir" x-text="errors.tempat_lahir" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Tanggal lahir</label>
                        <input type="date" name="tanggal_lahir" x-model="tanggal_lahir" class="input-field">
                        <p class="input-error" x-show="errors.tanggal_lahir" x-text="errors.tanggal_lahir" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Jenis kelamin</label>
                        <select name="jenis_kelamin" x-model="jenis_kelamin" class="input-field">
                            <option value="">Pilih</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <p class="input-error" x-show="errors.jenis_kelamin" x-text="errors.jenis_kelamin" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">NISN</label>
                        <input type="text" name="nisn" x-model="nisn" class="input-field" maxlength="10">
                    </div>
                    <div>
                        <label class="input-label">Asal sekolah</label>
                        <input type="text" name="asal_sekolah" x-model="asal_sekolah" class="input-field">
                        <p class="input-error" x-show="errors.asal_sekolah" x-text="errors.asal_sekolah" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Tahun lulus</label>
                        <input type="text" name="tahun_lulus" x-model="tahun_lulus" class="input-field" maxlength="4" placeholder="2026">
                    </div>
                    <div>
                        <label class="input-label">NIK</label>
                        <input type="text" name="nik" x-model="nik" class="input-field" maxlength="16">
                    </div>
                    <div>
                        <label class="input-label">No. Kartu Keluarga</label>
                        <input type="text" name="no_kk" x-model="no_kk" class="input-field" maxlength="16">
                    </div>
                    <div>
                        <label class="input-label">No. Akta Kelahiran</label>
                        <input type="text" name="no_akta" x-model="no_akta" class="input-field" maxlength="50">
                    </div>
                    <div>
                        <label class="input-label">Anak ke-</label>
                        <input type="number" name="anak_ke" x-model="anak_ke" class="input-field" min="1" placeholder="1">
                    </div>
                    <div>
                        <label class="input-label">Nomor HP aktif</label>
                        <input type="text" name="no_hp" x-model="no_hp" class="input-field" placeholder="08xx-xxxx-xxxx">
                        <p class="input-error" x-show="errors.no_hp" x-text="errors.no_hp" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Email</label>
                        <input type="email" name="email" x-model="email" class="input-field">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="input-label">Alamat</label>
                        <textarea name="alamat" x-model="alamat" rows="2" class="input-field"></textarea>
                        <p class="input-error" x-show="errors.alamat" x-text="errors.alamat" x-cloak></p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="input-label">Prestasi (opsional)</label>
                        <textarea name="prestasi" x-model="prestasi" rows="2" class="input-field" placeholder="Prestasi akademik atau non-akademik yang pernah diraih"></textarea>
                    </div>
                </div>
            </div>

            {{-- ── Langkah 3: Data Orang Tua ── --}}
            <div x-show="step === 3" x-cloak class="space-y-5">
                <div>
                    <x-tag>Langkah 3 dari 4</x-tag>
                    <h2 class="mt-3 text-xl">Data orang tua / wali</h2>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="input-label">Nama ibu</label>
                        <input type="text" name="nama_ibu" x-model="nama_ibu" class="input-field">
                        <p class="input-error" x-show="errors.nama_ibu" x-text="errors.nama_ibu" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Nama ayah</label>
                        <input type="text" name="nama_ayah" x-model="nama_ayah" class="input-field">
                        <p class="input-error" x-show="errors.nama_ayah" x-text="errors.nama_ayah" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">NIK ibu</label>
                        <input type="text" name="nik_ibu" x-model="nik_ibu" class="input-field" maxlength="16">
                    </div>
                    <div>
                        <label class="input-label">NIK ayah</label>
                        <input type="text" name="nik_ayah" x-model="nik_ayah" class="input-field" maxlength="16">
                    </div>
                    <div>
                        <label class="input-label">Pendidikan ibu</label>
                        <select name="pendidikan_ibu" x-model="pendidikan_ibu" class="input-field">
                            <option value="">Pilih</option>
                            @foreach(['SD','SMP','SMA','D3','S1','S2','S3'] as $jenjang)
                                <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="input-label">Pendidikan ayah</label>
                        <select name="pendidikan_ayah" x-model="pendidikan_ayah" class="input-field">
                            <option value="">Pilih</option>
                            @foreach(['SD','SMP','SMA','D3','S1','S2','S3'] as $jenjang)
                                <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="input-label">Pekerjaan ibu</label>
                        <input type="text" name="pekerjaan_ibu" x-model="pekerjaan_ibu" class="input-field">
                    </div>
                    <div>
                        <label class="input-label">Pekerjaan ayah</label>
                        <input type="text" name="pekerjaan_ayah" x-model="pekerjaan_ayah" class="input-field">
                    </div>
                    <div>
                        <label class="input-label">Nomor HP orang tua</label>
                        <input type="text" name="no_hp_ortu" x-model="no_hp_ortu" class="input-field" placeholder="08xx-xxxx-xxxx">
                        <p class="input-error" x-show="errors.no_hp_ortu" x-text="errors.no_hp_ortu" x-cloak></p>
                    </div>
                    <div>
                        <label class="input-label">Penghasilan orang tua</label>
                        <select name="penghasilan_ortu" x-model="penghasilan_ortu" class="input-field">
                            <option value="">Pilih</option>
                            <option value="<500rb">&lt; Rp500rb</option>
                            <option value="500rb-1jt">Rp500rb &ndash; Rp1jt</option>
                            <option value="1jt-3jt">Rp1jt &ndash; Rp3jt</option>
                            <option value=">3jt">&gt; Rp3jt</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="input-label">Alamat orang tua</label>
                        <textarea name="alamat_ortu" x-model="alamat_ortu" rows="2" class="input-field"></textarea>
                        <p class="input-error" x-show="errors.alamat_ortu" x-text="errors.alamat_ortu" x-cloak></p>
                    </div>
                </div>
            </div>

            {{-- ── Langkah 4: Berkas ── --}}
            <div x-show="step === 4" x-cloak class="space-y-5">
                <div>
                    <x-tag>Langkah 4 dari 4</x-tag>
                    <h2 class="mt-3 text-xl">Unggah berkas</h2>
                    <p class="mt-2 text-sm text-muted">Format PDF, JPG, atau PNG. Maksimal 1MB per berkas. Semua berkas bersifat opsional dan bisa disusulkan.</p>
                </div>

                <div class="space-y-3.5">
                    @foreach([
                        'doc_kk' => 'Kartu Keluarga',
                        'doc_akta' => 'Akta Kelahiran',
                        'doc_ktp_ortu' => 'KTP Orang Tua / Wali',
                        'doc_foto' => 'Pas Foto (JPG/PNG)',
                        'doc_skl' => 'Surat Keterangan Lulus',
                        'doc_dtks' => 'Scan KIP / PKH (jika ada)',
                    ] as $field => $label)
                        <div x-data="{ filename: '' }" class="flex items-center justify-between gap-4 rounded-card border border-line px-5 py-4">
                            <div class="min-w-0">
                                <label for="{{ $field }}" class="text-sm font-medium text-ink">{{ $label }}</label>
                                <p class="truncate text-xs text-muted" x-text="filename || 'Belum ada berkas dipilih'"></p>
                            </div>
                            <label class="shrink-0 cursor-pointer rounded-pill border border-line bg-white px-4 py-2 text-[13px] font-medium transition-colors hover:border-hijau-500 hover:text-hijau-500">
                                Pilih berkas
                                <input type="file" id="{{ $field }}" name="{{ $field }}" class="sr-only" @change="filename = $event.target.files[0]?.name || ''">
                            </label>
                        </div>
                        @error($field) <p class="input-error">{{ $message }}</p> @enderror
                    @endforeach
                </div>
            </div>

            {{-- Navigasi --}}
            <div class="mt-10 flex items-center justify-between border-t border-line pt-6">
                <x-btn type="button" variant="out" sm x-show="step > 1" x-cloak @click="back">&larr; Kembali</x-btn>
                <span x-show="step === 1"></span>

                <x-btn type="button" x-show="step < 4" x-cloak @click="next">Lanjut &rarr;</x-btn>
                <x-btn type="submit" variant="kuning" x-show="step === 4" x-cloak>Kirim pendaftaran</x-btn>
            </div>
        </form>
    </div>

    {{-- Kartu peserta hidup --}}
    <div class="lg:col-span-2">
        <div class="sticky top-24">
            <x-peserta-card live :tahunAjaran="$activeYear->name" />
            <p class="mt-4 text-center text-xs text-muted">
                Kartu terisi otomatis sesuai isian Anda. Kode pendaftaran terbit setelah formulir dikirim.
            </p>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
function spmbForm({ programs, initial, initialStep, serverErrors }) {
    const persistable = Object.keys(initial);
    const STORAGE_KEY = 'spmb-draft-v1';

    return {
        step: initialStep || 1,
        programs,
        errors: Object.fromEntries(Object.entries(serverErrors || {}).map(([k, v]) => [k, v[0]])),
        ...initial,

        get program_nama() {
            const p = this.programs.find(p => p.id == this.program_id);
            return p ? p.name : '';
        },
        get program_kode() {
            const p = this.programs.find(p => p.id == this.program_id);
            return p ? p.code : '';
        },
        kode_pendaftaran: '',

        init() {
            try {
                const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
                if (saved) {
                    persistable.forEach(key => {
                        if (saved[key] && !this[key]) this[key] = saved[key];
                    });
                }
            } catch (e) { /* draft rusak, abaikan */ }

            persistable.forEach(key => {
                this.$watch(key, () => this.saveDraft());
            });
        },

        saveDraft() {
            const snapshot = Object.fromEntries(persistable.map(k => [k, this[k]]));
            localStorage.setItem(STORAGE_KEY, JSON.stringify(snapshot));
        },

        requiredByStep: {
            1: ['program_id'],
            2: ['nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'asal_sekolah', 'no_hp', 'alamat'],
            3: ['nama_ibu', 'nama_ayah', 'no_hp_ortu', 'alamat_ortu'],
            4: [],
        },

        validateStep(step) {
            this.errors = {};
            const required = this.requiredByStep[step] || [];
            required.forEach(field => {
                if (!this[field]) this.errors[field] = 'Wajib diisi.';
            });
            return Object.keys(this.errors).length === 0;
        },

        next() {
            if (!this.validateStep(this.step)) return;
            if (this.step < 4) this.step++;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        back() {
            this.step = Math.max(1, this.step - 1);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        onSubmit() {
            localStorage.removeItem(STORAGE_KEY);
        },
    };
}
</script>
@endpush

@endsection
