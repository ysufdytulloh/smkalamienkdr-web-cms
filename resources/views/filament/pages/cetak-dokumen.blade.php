<x-filament-panels::page>

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-white/10 dark:bg-gray-900">
        <label for="selectedYearId" class="text-sm font-medium text-gray-700 dark:text-gray-200">
            Tahun ajaran
        </label>

        <select wire:model.live="selectedYearId" id="selectedYearId"
                class="mt-2 block w-full max-w-xs rounded-lg border-gray-300 text-sm dark:border-white/10 dark:bg-gray-800 dark:text-white">
            @forelse ($this->getAcademicYears() as $year)
                <option value="{{ $year->id }}">
                    {{ $year->name }}{{ $year->is_active ? ' — Aktif' : '' }}
                </option>
            @empty
                <option value="">Belum ada tahun ajaran</option>
            @endforelse
        </select>

        <p class="mt-4 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
            Tiga tombol di atas mencetak dokumen untuk tahun ajaran yang dipilih.
            <strong>Daftar hadir</strong> perlu memilih gelombang, <strong>pengumuman
            kelulusan</strong> perlu nomor surat, dan <strong>kartu peserta massal</strong>
            perlu memilih jurusan. Formulir pendaftaran per siswa dicetak dari tabel
            Data Pendaftar (aksi pada tiap baris), bukan dari sini.
        </p>
    </div>

</x-filament-panels::page>
