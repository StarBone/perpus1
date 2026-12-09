<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Presensi;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalbuku = Buku::whereNull('file_ebook')->count();
        $eksampler = Buku::whereNull('file_ebook')->sum('jumlah_stok');
        $totalebook = Buku::whereNotNull('file_ebook')->count();
        $pengunjung = Presensi::whereDate('tanggal', today())->count();

        $filter = $request->query('filter', 'minggu');
        if (!in_array($filter, ['minggu', 'bulan', 'tahun'], true)) {
            $filter = 'minggu';
        }

        $chartLabels = [];
        $chartSiswaData = [];
        $chartGuruData = [];

        if ($filter === 'tahun') {
            $start = today()->subMonths(11)->startOfMonth();
            $end = today()->endOfMonth();

            $rows = Presensi::query()
                ->whereBetween('tanggal', [$start, $end])
                ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as periode, kategori_pengunjung, COUNT(*) as total")
                ->groupBy('periode', 'kategori_pengunjung')
                ->get();

            $counts = [];
            foreach ($rows as $row) {
                $counts[$row->periode][$row->kategori_pengunjung] = (int) $row->total;
            }

            foreach (CarbonPeriod::create($start, '1 month', $end) as $date) {
                $key = $date->format('Y-m');
                $chartLabels[] = $date->translatedFormat('M Y');
                $chartSiswaData[] = $counts[$key]['Siswa'] ?? 0;
                $chartGuruData[] = $counts[$key]['Guru'] ?? 0;
            }
        } else {
            $days = $filter === 'bulan' ? 29 : 6;
            $start = today()->subDays($days);
            $end = today();

            $rows = Presensi::query()
                ->whereBetween('tanggal', [$start, $end])
                ->selectRaw('DATE(tanggal) as periode, kategori_pengunjung, COUNT(*) as total')
                ->groupBy('periode', 'kategori_pengunjung')
                ->get();

            $counts = [];
            foreach ($rows as $row) {
                $counts[$row->periode][$row->kategori_pengunjung] = (int) $row->total;
            }

            foreach (CarbonPeriod::create($start, '1 day', $end) as $date) {
                $key = $date->format('Y-m-d');
                $chartLabels[] = $date->translatedFormat('d M');
                $chartSiswaData[] = $counts[$key]['Siswa'] ?? 0;
                $chartGuruData[] = $counts[$key]['Guru'] ?? 0;
            }
        }

        $pengunjungTerakhir = Presensi::query()
            ->latest('tanggal')
            ->latest('jam_masuk')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalbuku',
            'eksampler',
            'totalebook',
            'pengunjung',
            'filter',
            'chartLabels',
            'chartSiswaData',
            'chartGuruData',
            'pengunjungTerakhir'
        ));
    }
}
