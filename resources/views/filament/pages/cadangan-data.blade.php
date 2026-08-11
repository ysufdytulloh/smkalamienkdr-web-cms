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
            Cadangan ini khusus data SPMB tahun ajaran yang dipilih — bukan cadangan seluruh
            situs. <strong>Cadangan ringkas</strong> berisi data pendaftar saja (xlsx + json),
            aman diunduh tiap minggu. <strong>Cadangan lengkap</strong> menyertakan seluruh
            berkas unggahan dan cocok dijalankan sekali di akhir tiap gelombang.
        </p>

        <p class="mt-3 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
            Untuk memulihkan cadangan, jalankan
            <code class="rounded bg-gray-100 px-1.5 py-0.5 text-xs dark:bg-white/10">php artisan spmb:pulihkan-cadangan &lt;berkas.zip&gt;</code>
            lewat Terminal atau SSH.
        </p>
    </div>

</x-filament-panels::page>
