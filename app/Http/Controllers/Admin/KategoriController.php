<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request) {
        $search = $request->query('search');

        $data = Kategori::query()
        ->when($search, function ($query, $search) {
            $query->where('kode_kategori', 'like', "%{$search}%")
                  ->orWhere('nama_kategori', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('admin.kategori.index', compact('data'));
    }

    public function store(Request $request) {
        $validate = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:3', 'unique:kategoris,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:30']
        ]);

        $validate['kode_kategori'] = strtoupper($validate['kode_kategori']);
        Kategori::create($validate);

        return back()->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, Kategori $kategori) {
        $validate = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:3', 'unique:kategoris,kode_kategori,' . $kategori->id],
            'nama_kategori' => ['required', 'string', 'max:30']
        ]);

        $validate['kode_kategori'] = strtoupper($validate['kode_kategori']);
        $kategori->update($validate);

        return back()->with('success', 'Data berhasil diupdate');
    }

        public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return back()->with('success', 'Kategori buku berhasil dihapus.');
    }
}
