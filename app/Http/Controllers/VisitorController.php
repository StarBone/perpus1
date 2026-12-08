<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Guru;
use App\Models\Kategori;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function login()
    {
        if (session()->has('pengunjung')) {
            return redirect()->route('visitor.buku');
        }

        return view('visitor.login');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if (mb_strlen($q) < 1) {
            return response()->json([]);
        }

        $siswas = Siswa::query()
            ->where('nama_siswa', 'like', "%{$q}%")
            ->orderBy('nama_siswa')
            ->limit(6)
            ->get()
            ->map(fn (Siswa $s) => [
                'id' => $s->id,
                'tipe' => 'siswa',
                'nama' => $s->nama_siswa,
                'label' => 'Siswa',
                'detail' => 'Kelas ' . $s->kelas,
            ]);

        $gurus = Guru::query()
            ->where('nama_guru', 'like', "%{$q}%")
            ->orderBy('nama_guru')
            ->limit(4)
            ->get()
            ->map(fn (Guru $g) => [
                'id' => $g->id,
                'tipe' => 'guru',
                'nama' => $g->nama_guru,
                'label' => 'Guru',
                'detail' => $g->jabatan,
            ]);

        return response()->json($siswas->concat($gurus)->values());
    }

    public function masuk(Request $request)
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:siswa,guru'],
            'id' => ['required', 'integer'],
        ]);

        if ($validated['tipe'] === 'siswa') {
            $siswa = Siswa::findOrFail($validated['id']);

            Presensi::create([
                'tanggal' => today(),
                'jam_masuk' => now()->format('H:i:s'),
                'nama_pengunjung' => $siswa->nama_siswa,
                'kategori_pengunjung' => 'Siswa',
                'kelas' => $siswa->kelas,
                'siswa_id' => $siswa->id,
            ]);

            session([
                'pengunjung' => [
                    'nama' => $siswa->nama_siswa,
                    'kategori' => 'Siswa',
                    'detail' => 'Kelas ' . $siswa->kelas,
                ],
            ]);
        } else {
            $guru = Guru::findOrFail($validated['id']);

            Presensi::create([
                'tanggal' => today(),
                'jam_masuk' => now()->format('H:i:s'),
                'nama_pengunjung' => $guru->nama_guru,
                'kategori_pengunjung' => 'Guru',
                'kelas' => null,
                'guru_id' => $guru->id,
            ]);

            session([
                'pengunjung' => [
                    'nama' => $guru->nama_guru,
                    'kategori' => 'Guru',
                    'detail' => $guru->jabatan,
                ],
            ]);
        }

        return redirect()->route('visitor.buku');
    }

    public function keluar()
    {
        session()->forget('pengunjung');

        return redirect()->route('visitor.login');
    }

    public function buku(Request $request)
    {
        if (!session()->has('pengunjung')) {
            return redirect()->route('visitor.login');
        }

        $search = $request->query('search');
        $kategoriId = $request->query('kategori');

        $bukus = Buku::query()
            ->with(['kategori', 'rak'])
            ->whereNull('file_ebook')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($query, $kategoriId) => $query->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();

        return view('visitor.buku', compact('bukus', 'kategoris'));
    }

    public function ebook(Request $request)
    {
        if (!session()->has('pengunjung')) {
            return redirect()->route('visitor.login');
        }

        $search = $request->query('search');
        $kategoriId = $request->query('kategori');

        $ebooks = Buku::query()
            ->with(['kategori'])
            ->whereNotNull('file_ebook')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($query, $kategoriId) => $query->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();

        return view('visitor.ebook', compact('ebooks', 'kategoris'));
    }
}
