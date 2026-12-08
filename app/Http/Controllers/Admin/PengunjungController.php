<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengunjungController extends Controller
{
    public function index(Request $request)
    {
        $searchSiswa = $request->query('search_siswa');
        $searchGuru = $request->query('search_guru');

        $siswas = Siswa::query()
            ->when($searchSiswa, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nisn', 'like', "%{$search}%")
                        ->orWhere('nama_siswa', 'like', "%{$search}%")
                        ->orWhere('kelas', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'siswa_page')
            ->withQueryString();

        $gurus = Guru::query()
            ->when($searchGuru, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nip', 'like', "%{$search}%")
                        ->orWhere('nama_guru', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'guru_page')
            ->withQueryString();

        return view('admin.pengunjung.index', compact('siswas', 'gurus'));
    }

    public function storeSiswa(Request $request)
    {
        $validated = $request->validate([
            'nisn' => ['nullable', 'string', 'max:20', 'unique:siswas,nisn'],
            'nama_siswa' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:10'],
            'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
        ]);

        Siswa::create($validated);

        return back()->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function updateSiswa(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('siswas', 'nisn')->ignore($siswa->id)],
            'nama_siswa' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:10'],
            'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
        ]);

        $siswa->update($validated);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroySiswa(Siswa $siswa)
    {
        $siswa->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    public function storeGuru(Request $request)
    {
        $validated = $request->validate([
            'nip' => ['nullable', 'string', 'max:30', 'unique:gurus,nip'],
            'nama_guru' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
        ]);

        Guru::create($validated);

        return back()->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function updateGuru(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('gurus', 'nip')->ignore($guru->id)],
            'nama_guru' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
        ]);

        $guru->update($validated);

        return back()->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroyGuru(Guru $guru)
    {
        $guru->delete();

        return back()->with('success', 'Data guru berhasil dihapus.');
    }
}
