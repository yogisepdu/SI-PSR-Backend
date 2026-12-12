<x-filament-panels::page>
    <div class="space-y-5">

        {{-- DESKRIPSI HALAMAN --}}
        <div
            class="flex flex-col gap-3 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 sm:flex-row sm:items-center dark:border-blue-900 dark:bg-blue-950/40">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 dark:bg-blue-900">
                <x-filament::icon class="h-6 w-6 text-blue-700 dark:text-blue-300" icon="heroicon-o-chart-bar-square" />
            </div>

            <div class="min-w-0">
                <h2 class="text-sm font-bold text-gray-900 dark:text-white">
                    Pemantauan Pelaksanaan Program PSR
                </h2>

                <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                    Pantau persentase realisasi kegiatan dan penggunaan anggaran
                    berdasarkan Kelompok Tani dan Tahapan Kegiatan.
                    Pilih tombol <strong>Lihat Progres</strong> untuk melihat rincian.
                </p>
            </div>
        </div>

        {{-- TABEL MONITORING --}}
        {{ $this->table }}

    </div>
</x-filament-panels::page>
