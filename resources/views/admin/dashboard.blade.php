<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <section class="space-y-3">
        <div class="grid grid-cols-4 gap-3">
            <div class="bg-neutral-primary-soft block px-6 py-4 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Total Buku</h5>
                <p class="text-heading text-2xl">{{ $totalbuku }}</p>
            </div>
            <div class="bg-neutral-primary-soft block px-6 py-4 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Eksemplar Buku</h5>
                <p class="text-heading text-2xl">1</p>
            </div>
            <div class="bg-neutral-primary-soft block px-6 py-4 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Total E-book</h5>
                <p class="text-heading text-2xl">1</p>
            </div>
            <div class="bg-neutral-primary-soft block px-6 py-4 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Pengunjung Hari Ini</h5>
                <p class="text-heading text-2xl">1</p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div href="#" class="bg-neutral-primary-soft block p-6 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium col-span-2">
                <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">Charts Statistik</h5>
                <p class="text-body">Disini</p>
            </div>
            <div href="#" class="bg-neutral-primary-soft block p-6 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium">
                <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">Tabel Pengunjung Terakhir</h5>
                <p class="text-body">Disini</p>
            </div>
        </div>
    </section>
</x-app-layout>
