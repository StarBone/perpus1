<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <section class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-card block px-6 py-4 border border-border rounded-base shadow-xs">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Total Buku</h5>
                <p class="text-heading text-2xl font-semibold">{{ number_format($totalbuku) }}</p>
            </div>
            <div class="bg-card block px-6 py-4 border border-border rounded-base shadow-xs">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Eksemplar Buku</h5>
                <p class="text-heading text-2xl font-semibold">{{ number_format($eksampler) }}</p>
            </div>
            <div class="bg-card block px-6 py-4 border border-border rounded-base shadow-xs">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Total E-book</h5>
                <p class="text-heading text-2xl font-semibold">{{ number_format($totalebook) }}</p>
            </div>
            <div class="bg-card block px-6 py-4 border border-border rounded-base shadow-xs">
                <h5 class="mb-3 text-sm font-semibold tracking-tight text-body leading-8">Pengunjung Hari Ini</h5>
                <p class="text-heading text-2xl font-semibold">{{ number_format($pengunjung) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
            <div class="bg-card block p-6 border border-border rounded-base shadow-xs lg:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h5 class="text-xl font-semibold tracking-tight text-heading leading-8">Pengunjung Masuk</h5>
                    <form action="{{ route('admin.dashboard') }}" method="GET">
                        <select name="filter" onchange="this.form.submit()" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-1.5">
                            <option value="minggu" @selected($filter === 'minggu')>Seminggu Terakhir</option>
                            <option value="bulan" @selected($filter === 'bulan')>Sebulan Terakhir</option>
                            <option value="tahun" @selected($filter === 'tahun')>Setahun Terakhir</option>
                        </select>
                    </form>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="pengunjungChart"></canvas>
                </div>
            </div>

            <div class="bg-card block p-6 border border-border rounded-base shadow-xs">
                <h5 class="mb-4 text-xl font-semibold tracking-tight text-heading leading-8">Pengunjung Terakhir</h5>
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-body">
                        <thead class="text-xs uppercase text-body border-b border-border">
                            <tr>
                                <th scope="col" class="py-2.5 pe-3 font-medium">Nama</th>
                                <th scope="col" class="py-2.5 px-2 font-medium">Kategori</th>
                                <th scope="col" class="py-2.5 ps-2 font-medium text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengunjungTerakhir as $item)
                            <tr class="border-b border-border last:border-b-0">
                                <td class="py-2.5 pe-3 font-medium text-heading">
                                    {{ $item->nama_pengunjung }}
                                    @if ($item->kelas)
                                        <span class="block text-xs font-normal text-body">Kelas {{ $item->kelas }}</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-2">{{ $item->kategori_pengunjung }}</td>
                                <td class="py-2.5 ps-2 text-right text-xs">
                                    <span class="block text-heading">{{ $item->tanggal->format('d/m/Y') }}</span>
                                    <span class="text-body">{{ substr($item->jam_masuk, 0, 5) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-body">
                                    Belum ada data pengunjung.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('pengunjungChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @js($chartLabels),
                    datasets: [
                        {
                            label: 'Siswa',
                            data: @js($chartSiswaData),
                            backgroundColor: 'rgba(37, 99, 235, 0.8)',
                            borderColor: 'rgba(37, 99, 235, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                        },
                        {
                            label: 'Guru',
                            data: @js($chartGuruData),
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
