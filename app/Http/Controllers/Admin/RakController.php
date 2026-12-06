<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index(Request $request) {
        $search = $request->query('search');

        $data = Rak::query()
        ->when($search, function ($query, $search) {
            $query->where('nama_rak', 'like', "%{$search}%")
                  ->orWhere('posisi_baris', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('admin.rak.index', compact('data'));
    }

    public function store(Request $request) {
        $validate = $request->validate([
            'nama_rak'     => ['required', 'string', 'max:50'],
            'posisi_baris' => ['required', 'string', 'max:50'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        Rak::create($validate);

        return back()->with('success', 'Lokasi rak fisik berhasil ditambahkan.');
    }

    public function update(Request $request, Rak $rak) {
        $validate = $request->validate([
            'nama_rak'     => ['required', 'string', 'max:50'],
            'posisi_baris' => ['required', 'string', 'max:50'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        $rak->update($validate);

        return back()->with('success', 'Data berhasil diupdate');
    }

        public function destroy(Rak $rak)
    {
        $rak->delete();

        return back()->with('success', 'Rak buku berhasil dihapus.');
    }
}
